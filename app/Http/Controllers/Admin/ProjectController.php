<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\User;
use App\Models\RagKnowledge;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['creator', 'consent'])->latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = Project::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.projects.show', $project->id)
            ->with('success', __('Project berhasil dibuat.'));
    }

    public function show(Project $project)
    {
        // Load tickets beserta data penggunaan untuk progress bar, konfigurasi AI-Consent, & audit RMAR
        $project->load(['tickets.stakeholders.sessions', 'consent.approver', 'rmarEvaluations']);

        $stakeholders = User::where('role', 'stakeholder')
            ->orderBy('name')
            ->get();

        return view(
            'admin.projects.show',
            compact('project', 'stakeholders')
        );
    }

    public function destroy(Project $project)
    {
        // 1. Amankan RagKnowledge (set project_id = null) agar tidak ikut terhapus (cascade)
        // RagPersona dan User tidak memiliki relasi cascade delete dari project, jadi aman.
        RagKnowledge::where('project_id', $project->id)->update(['project_id' => null]);

        // 2. Hapus Project 
        // (Cascade di database akan otomatis menghapus: tickets, stakeholders, interview_sessions, messages, personas ad-hoc, dll)
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', __('Project berhasil dihapus. Data RagKnowledge telah diamankan (unlink).'));
    }

    public function downloadProtoPersonaPdf(Project $project, Ticket $ticket)
    {
        if ((int) $ticket->project_id !== (int) $project->id) {
            abort(404);
        }

        $ticket->load([
            'project',
            'stakeholders.user',
            'stakeholders.personas' => function ($q) use ($project) {
                $q->where('project_id', $project->id)->latest();
            },
        ]);

        if ($ticket->stakeholders->isEmpty()) {
            return back()->with('error', __('Belum ada stakeholder pada tiket ini.'));
        }

        $stakeholderExports = $ticket->stakeholders
            ->sortBy(fn ($stakeholder) => strtolower($stakeholder->user->name ?? $stakeholder->user->email ?? ''))
            ->values()
            ->map(function ($stakeholder, $index) {
                $user = $stakeholder->user;
                $persona = $stakeholder->personas->first();

                $personaContent = $persona?->content ?? null;
                $personaPretty = null;
                if (is_string($personaContent) && trim($personaContent) !== '') {
                    $decoded = json_decode($personaContent, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $personaPretty = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                    } else {
                        $personaPretty = $personaContent;
                    }
                }

                $backgroundSnapshot = $persona?->background_snapshot;
                if (! is_string($backgroundSnapshot) || trim($backgroundSnapshot) === '') {
                    $backgroundSnapshot = $this->buildProtoPersonaFallbackSnapshot($stakeholder);
                }

                return [
                    'no' => $index + 1,
                    'name' => $user?->name ?? '-',
                    'email' => $user?->email ?? '-',
                    'institution' => $user?->institution ?? '-',
                    'position' => $user?->position ?? '-',
                    'role_label' => $stakeholder->role_label ?? '-',
                    'age' => $user?->age ?? '-',
                    'gender' => $user?->gender ?? '-',
                    'education' => $user?->education ?? '-',
                    'work_status' => $user?->work_status ?? '-',
                    'geographic_location' => $user?->geographic_location ?? '-',
                    'family_environment' => $user?->family_environment ?? '-',
                    'daily_routine' => $stakeholder->daily_routine ?? '-',
                    'current_constraints' => $stakeholder->current_constraints ?? '-',
                    'future_expectations' => $stakeholder->future_expectations ?? '-',
                    'tech_literacy' => $stakeholder->tech_literacy ?? '-',
                    'personal_story' => $stakeholder->personal_story ?? '-',
                    'motivation' => $stakeholder->motivation ?? '-',
                    'communication_style' => $stakeholder->communication_style ?? '-',
                    'persona_exists' => (bool) $persona,
                    'persona_updated_at' => optional($persona?->updated_at)->format('d M Y H:i') ?? '-',
                    'persona_content' => $personaPretty,
                    'background_snapshot' => $backgroundSnapshot,
                ];
            })
            ->all();

        $pdf = Pdf::loadView('admin.projects.proto_persona_pdf', [
            'project' => $project,
            'ticket' => $ticket,
            'exportedAt' => now(),
            'logoDataUri' => $this->getPdfLogoDataUri(),
            'stakeholderExports' => $stakeholderExports,
        ])->setPaper('a4', 'portrait');

        $fileName = 'proto-persona-' . Str::slug($project->name ?: 'project') . '-' . Str::slug($ticket->code ?: 'ticket') . '.pdf';

        return $pdf->download($fileName);
    }

    protected function getPdfLogoDataUri(): ?string
    {
        $logoPath = public_path('assets/cora.png');

        if (! is_file($logoPath)) {
            return null;
        }

        $contents = @file_get_contents($logoPath);
        if ($contents === false) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode($contents);
    }

    protected function buildProtoPersonaFallbackSnapshot($stakeholder): string
    {
        $user = $stakeholder->user;

        $parts = [];
        if (! empty($user?->name)) {
            $parts[] = "Nama: {$user->name}";
        }
        if (! empty($user?->email)) {
            $parts[] = "Email: {$user->email}";
        }
        if (! empty($user?->institution)) {
            $parts[] = "Instansi: {$user->institution}";
        }
        if (! empty($user?->position)) {
            $parts[] = "Posisi: {$user->position}";
        }
        if (! empty($stakeholder?->role_label)) {
            $parts[] = "Role (label tiket): {$stakeholder->role_label}";
        }

        $demographics = array_filter([
            $user?->age ? "Usia: {$user->age} tahun" : null,
            $user?->gender ? "Jenis Kelamin: {$user->gender}" : null,
            $user?->education ? "Pendidikan: {$user->education}" : null,
            $user?->work_status ? "Status Pekerjaan: {$user->work_status}" : null,
            $user?->geographic_location ? "Lokasi: {$user->geographic_location}" : null,
            $user?->family_environment ? "Lingkungan Keluarga: {$user->family_environment}" : null,
        ]);
        if (! empty($demographics)) {
            $parts[] = "Demografi:\n" . implode("\n", $demographics);
        }

        $bg = array_filter([
            ! empty($stakeholder?->daily_routine) ? "Rutinitas Harian:\n{$stakeholder->daily_routine}" : null,
            ! empty($stakeholder?->current_constraints) ? "Kendala Saat Ini:\n{$stakeholder->current_constraints}" : null,
            ! empty($stakeholder?->future_expectations) ? "Harapan ke Depan:\n{$stakeholder->future_expectations}" : null,
            ! empty($stakeholder?->tech_literacy) ? "Penguasaan Teknologi:\n{$stakeholder->tech_literacy}" : null,
            ! empty($stakeholder?->personal_story) ? "Cerita Personal:\n{$stakeholder->personal_story}" : null,
            ! empty($stakeholder?->motivation) ? "Motivasi:\n{$stakeholder->motivation}" : null,
            ! empty($stakeholder?->communication_style) ? "Gaya Komunikasi:\n{$stakeholder->communication_style}" : null,
        ]);
        if (! empty($bg)) {
            $parts[] = "Latar Belakang:\n" . implode("\n\n", $bg);
        }

        $content = trim(implode("\n\n", $parts));
        return $content !== '' ? $content : '-';
    }
}
