<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminManagementController; // ⬅️ penting untuk Auth::check()
use App\Http\Controllers\Admin\AnalysisController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DataWithdrawalController;
use App\Http\Controllers\Admin\LlmMonitoringController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\ManualBookController;
use App\Http\Controllers\Admin\ProjectConsentController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectResumeController;
use App\Http\Controllers\Admin\RmarEvaluationController;
// use App\Http\Controllers\Admin\RagController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StakeholderController;
use App\Http\Controllers\Admin\SupportController as AdminSupportController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Stakeholder\AuthTicketController;
use App\Http\Controllers\Stakeholder\ConsentController as StakeholderConsentController;
use App\Http\Controllers\Stakeholder\DashboardController as StakeholderDashboardController;
use App\Http\Controllers\Stakeholder\InterviewController;
use App\Http\Controllers\Stakeholder\StakeholderAuthController;
use App\Http\Controllers\Stakeholder\SupportController as StakeholderSupportController;
// STAKEHOLDER CONTROLLERS
use App\Http\Controllers\UniversalProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =======================
// HALAMAN UTAMA
// =======================
Route::get('/lang/{locale}', function (string $locale) {
    $supportedLocales = ['id', 'en'];
    if (! in_array($locale, $supportedLocales, true)) {
        abort(404);
    }

    session(['locale' => $locale]);
    Cookie::queue('locale', $locale, 525600);

    $previous = url()->previous();
    if (! $previous || $previous === url()->current()) {
        return redirect()->route('home');
    }

    return redirect()->to($previous);
})->name('locale.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');

// =======================
// HALAMAN ABOUT & CONTACT (GUEST)
// =======================
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// =======================
// PANDUAN PENGGUNAAN CORA & FAQ
// =======================
Route::get('/panduan/stakeholder', function () {
    return view('guides.stakeholder');
})->name('guide.stakeholder');

Route::get('/panduan/elicitor', function () {
    return view('guides.elicitor');
})->name('guide.elicitor');

Route::get('/panduan/faq', function () {
    return view('guides.faq');
})->name('guide.faq');

// =======================
// DASHBOARD BAWAAN BREEZE
// =======================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// =======================
// PROFILE BAWAAN BREEZE
// =======================
Route::middleware('auth')->group(function () {
    Route::middleware('auth')->get('/profile', [UniversalProfileController::class, 'show'])->name('profile.show');
    Route::middleware('auth')->post('/profile', [UniversalProfileController::class, 'update'])->name('profile.update');
    Route::middleware('auth')->patch('/profile', [UniversalProfileController::class, 'update']);
    Route::middleware('auth')->delete('/profile', [UniversalProfileController::class, 'destroy']);
});

// =======================
// ADMIN LOGIN
// =======================
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->name('admin.login.form');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login');

// =======================
// ADMIN LOGOUT
// =======================
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        // =======================
        // DASHBOARD
        // =======================
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // =======================
        // PROJECTS
        // =======================
        Route::resource('projects', ProjectController::class);
        Route::resource('projects.tickets', TicketController::class)->shallow();
        // Route::resource('projects.rag', RagController::class)->shallow();

        // AI-CONSENT CONFIGURATION PER PROJECT (TAHAP 1 + ME4 HUMAN REVIEW)
        Route::get('projects/{project}/consent', [ProjectConsentController::class, 'edit'])
            ->name('projects.consent.edit');
        Route::put('projects/{project}/consent', [ProjectConsentController::class, 'update'])
            ->name('projects.consent.update');
        Route::match(['post', 'put'], 'projects/{project}/consent/extract', [ProjectConsentController::class, 'extractFromDocuments'])
            ->name('projects.consent.extract');
        Route::get('projects/{project}/consent/preview', [ProjectConsentController::class, 'preview'])
            ->name('projects.consent.preview');
        Route::post('projects/{project}/consent/review-passages', [ProjectConsentController::class, 'reviewPassages'])
            ->name('projects.consent.review_passages');
        Route::post('projects/{project}/consent/approve', [ProjectConsentController::class, 'approve'])
            ->name('projects.consent.approve');
        Route::post('projects/{project}/consent/draft', [ProjectConsentController::class, 'revertToDraft'])
            ->name('projects.consent.draft');
        Route::get('projects/{project}/consent/document/{type}', [ProjectConsentController::class, 'downloadDocument'])
            ->name('projects.consent.document');
        Route::delete('projects/{project}/consent/document/{type}', [ProjectConsentController::class, 'deleteDocument'])
            ->name('projects.consent.document.delete');
        Route::post('projects/{project}/consent/reset', [ProjectConsentController::class, 'reset'])
            ->name('projects.consent.reset');

        // RMAR WALKTHROUGH AUDIT PER PROJECT (TAHAP 2)
        Route::get('projects/{project}/rmar', [RmarEvaluationController::class, 'edit'])
            ->name('projects.rmar.edit');
        Route::put('projects/{project}/rmar', [RmarEvaluationController::class, 'update'])
            ->name('projects.rmar.update');

        // ANALYSIS EXPORT TERFILTER (JSON)
        Route::get('projects/{project}/analysis-export', [ProjectResumeController::class, 'analysisExport'])
            ->name('projects.analysis_export');

        // DATA WITHDRAWAL & MULTI-LOCATION DELETION MANAGEMENT (TAHAP 2)
        Route::get('withdrawals', [DataWithdrawalController::class, 'index'])
            ->name('withdrawals.index');
        Route::post('withdrawals', [DataWithdrawalController::class, 'store'])
            ->name('withdrawals.store');
        Route::post('withdrawals/{withdrawal}/block', [DataWithdrawalController::class, 'verifyAndBlock'])
            ->name('withdrawals.block');
        Route::post('withdrawals/{withdrawal}/execute', [DataWithdrawalController::class, 'executeDeletion'])
            ->name('withdrawals.execute');
        Route::post('withdrawals/{withdrawal}/reject', [DataWithdrawalController::class, 'reject'])
            ->name('withdrawals.reject');

        Route::get('projects/{project}/summaries', [ProjectResumeController::class, 'show'])
            ->name('projects.summaries.summary');

        //        Route::post('projects/{project}/summaries/generate', [SummaryController::class, 'generate'])
        //            ->name('projects.summaries.generate');
        //
        //        Route::post('projects/{project}/summaries/validate', [SummaryController::class, 'validateSummary'])
        //            ->name('projects.summaries.validate');

        Route::get('projects/{project}/resume', [ProjectResumeController::class, 'show'])
            ->name('projects.resume.show');

        Route::get('projects/{project}/resume/download-pdf', [ProjectResumeController::class, 'downloadPdf'])
            ->name('projects.resume.download_pdf');

        Route::get('projects/{project}/tickets/{ticket}/proto-persona/download-pdf', [ProjectController::class, 'downloadProtoPersonaPdf'])
            ->name('projects.tickets.proto_persona.download_pdf');

        Route::post('projects/{project}/resume/generate', [ProjectResumeController::class, 'generate'])
            ->name('projects.resume.generate');

        Route::post('tickets/{ticket}/resend', [TicketController::class, 'resend'])
            ->name('tickets.resend');

        // =======================
        // STAKEHOLDERS
        // =======================
        Route::resource('stakeholders', StakeholderController::class);

        // =======================
        // SUPPORT CHAT
        // =======================
        Route::get('support/check-unread', [AdminSupportController::class, 'checkUnread'])->name('support.checkUnread');
        Route::get('support', [AdminSupportController::class, 'index'])->name('support.index');
        Route::get('support/{id}', [AdminSupportController::class, 'show'])->name('support.show');
        Route::post('support/{id}/reply', [AdminSupportController::class, 'reply'])->name('support.reply');
        Route::post('support/{id}/close', [AdminSupportController::class, 'close'])->name('support.close');

        // =======================
        // MONITORING & ANALYSIS
        // =======================
        Route::get('monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');
        Route::get('monitoring/{session}/export-questions', [MonitoringController::class, 'exportSessionQuestions'])->name('monitoring.export_session_questions');
        Route::get('monitoring/{session}/export-transcript', [MonitoringController::class, 'exportSessionTranscript'])->name('monitoring.export_session_transcript');
        Route::get('monitoring/falsevalid', [MonitoringController::class, 'falseValid'])->name('monitoring.falsevalid');
        Route::get('monitoring/rag-knowledge', [MonitoringController::class, 'ragKnowledge'])->name('monitoring.rag_knowledge');
        Route::get('monitoring/rag-personas', [MonitoringController::class, 'ragPersonas'])->name('monitoring.rag_personas');
        Route::get('monitoring/rag-personas/{id}/download-pdf', [MonitoringController::class, 'downloadRagPersonaPdf'])->name('monitoring.rag_personas.download_pdf');
        Route::get('monitoring/rag-personas/{id}', [MonitoringController::class, 'showRagPersona'])->name('monitoring.rag_personas.show');
        Route::get('monitoring/llm-usage', [LlmMonitoringController::class, 'index'])->name('monitoring.llm_usage');
        Route::get('monitoring/llm-usage/export-pdf', [LlmMonitoringController::class, 'exportExecutivePdf'])->name('monitoring.llm_usage.export_pdf');
        Route::post('monitoring/llm-usage/test', [LlmMonitoringController::class, 'testConnection'])->name('monitoring.llm_usage.test');
        Route::post('monitoring/llm-usage/budget', [LlmMonitoringController::class, 'updateBudget'])->name('monitoring.llm_usage.budget');
        Route::get('monitoring/{session}', [MonitoringController::class, 'show'])->name('monitoring.show');
        Route::post('monitoring/{session}/questions/{question}/answer', [MonitoringController::class, 'answerConsentQuestion'])->name('monitoring.answer_question');
        Route::get('analysis', [AnalysisController::class, 'index'])->name('analysis.index');

        // =======================
        // ADMIN MANAGEMENT
        // =======================
        Route::resource('admins', AdminManagementController::class);

        // =======================
        // MANUAL BOOKS (CRUD & ON/OFF)
        // =======================
        Route::patch('manual-books/{manualBook}/toggle', [ManualBookController::class, 'toggleStatus'])->name('manual-books.toggle');
        Route::resource('manual-books', ManualBookController::class);

        // =======================
        // SETTINGS
        // =======================
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

        // =======================
        // LOGOUT ADMIN
        // =======================
        Route::post('logout', function () {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect('/admin/login');
        })->name('logout');
    });

// =======================
// STAKEHOLDER LOGIN & LOGOUT
// =======================
// FORM REGISTER (GET)
Route::get('/stakeholder/register', [StakeholderAuthController::class, 'showRegisterForm'])
    ->middleware('guest')
    ->name('stakeholder.register.form');

// HANDLE REGISTER (POST)
Route::post('/stakeholder/register', [StakeholderAuthController::class, 'register'])
    ->middleware('guest')
    ->name('stakeholder.register');

// FORM LOGIN (GET)
Route::get('/stakeholder/login', [StakeholderAuthController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('stakeholder.login.form');

// HANDLE LOGIN (POST)
Route::post('/stakeholder/login', [StakeholderAuthController::class, 'login'])
    ->middleware('guest')
    ->name('stakeholder.login');

// LOGOUT (POST)
Route::post('/stakeholder/logout', [StakeholderAuthController::class, 'logout'])
    ->middleware(['auth', 'isStakeholder'])
    ->name('stakeholder.logout');
// =======================
// STAKEHOLDER - TICKET & INTERVIEW
// =======================
Route::middleware(['auth', 'isStakeholder'])->group(function () {
    // Dashboard
    Route::get('/stakeholder/dashboard', [StakeholderDashboardController::class, 'index'])
        ->name('stakeholder.dashboard');

    // Tiket akses project
    Route::get('/ticket', [AuthTicketController::class, 'showTicketForm'])
        ->name('ticket.form');
    Route::post('/ticket', [AuthTicketController::class, 'handleTicket'])
        ->name('ticket.handle');

    // Pre-Interview AI-Consent Gateway (TAHAP 3)
    Route::get('/interview/{session}/consent', [StakeholderConsentController::class, 'show'])
        ->name('interview.consent.show');
    Route::post('/interview/{session}/consent/accept', [StakeholderConsentController::class, 'accept'])
        ->name('interview.consent.accept');
    Route::post('/interview/{session}/consent/question', [StakeholderConsentController::class, 'askQuestion'])
        ->name('interview.consent.question');
    Route::post('/interview/{session}/consent/decline', [StakeholderConsentController::class, 'decline'])
        ->name('interview.consent.decline');
    Route::get('/interview/{session}/consent/document/{type}', [StakeholderConsentController::class, 'downloadDocument'])
        ->name('interview.consent.document');

    // Room wawancara & Kontrol Persisten (Skip, Pause, Resume, Stop, Preferences, Abandon)
    Route::get('/interview/{session}', [InterviewController::class, 'show'])
        ->name('interview.show');
    Route::post('/interview/{session}/skip', [InterviewController::class, 'skipQuestion'])
        ->name('interview.skip');
    Route::post('/interview/{session}/pause', [InterviewController::class, 'pauseSession'])
        ->name('interview.pause');
    Route::post('/interview/{session}/resume', [InterviewController::class, 'resumeSession'])
        ->name('interview.resume');
    Route::post('/interview/{session}/stop', [InterviewController::class, 'stopSession'])
        ->name('interview.stop');
    Route::post('/interview/{session}/timeout', [InterviewController::class, 'timeoutSession'])
        ->name('interview.timeout');
    Route::post('/interview/{session}/abandon', [InterviewController::class, 'markAbandoned'])
        ->name('interview.abandon');
    Route::post('/interview/{session}/preferences', [InterviewController::class, 'updatePreferences'])
        ->name('interview.preferences');

    // Post-Interview Granular Transcript Review & Participant Receipt (TAHAP 3 + REVISI EMAIL)
    Route::get('/interview/{session}/review', [StakeholderConsentController::class, 'review'])
        ->name('interview.review');
    Route::post('/interview/{session}/review/messages/{message}/correct', [StakeholderConsentController::class, 'correctMessage'])
        ->name('interview.review.correct');
    Route::post('/interview/{session}/review/messages/{message}/redact', [StakeholderConsentController::class, 'redactMessage'])
        ->name('interview.review.redact');
    Route::post('/interview/{session}/review/confirm', [StakeholderConsentController::class, 'confirmReview'])
        ->name('interview.review.confirm');
    Route::post('/interview/{session}/review/later', [StakeholderConsentController::class, 'reviewLater'])
        ->name('interview.review.later');
    Route::post('/interview/{session}/review/withdraw', [StakeholderConsentController::class, 'requestWithdrawal'])
        ->name('interview.review.withdraw');
    Route::get('/interview/{session}/receipt', [StakeholderConsentController::class, 'receipt'])
        ->name('interview.receipt');
    Route::get('/interview/{session}/receipt/pdf', [StakeholderConsentController::class, 'downloadReceiptPdf'])
        ->name('interview.receipt.pdf');
    Route::get('/interview/{session}/message', function (\Illuminate\Http\Request $request, \App\Models\InterviewSession $session) {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Method not allowed. Use POST.'], 405);
        }

        return redirect()->route('interview.show', $session);
    });
    Route::post('/interview/{session}/message', [InterviewController::class, 'sendMessage'])
        ->name('interview.message');
    Route::get('/interview/{session}/poll', [InterviewController::class, 'poll'])
        ->name('interview.poll');

    // Tombol "Akhiri wawancara" → generate summary + konfirmasi
    Route::post('/interview/{session}/end', [InterviewController::class, 'requestEnd'])
        ->name('interview.end');

    // Kirim pesan (route yang diminta Blade: interview.send)
    Route::get('/interview/{session}/send', function (\Illuminate\Http\Request $request, \App\Models\InterviewSession $session) {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Method not allowed. Use POST.'], 405);
        }

        return redirect()->route('interview.show', $session);
    });
    Route::post('/interview/{session}/send', [InterviewController::class, 'sendMessage'])
        ->name('interview.send');

    // Halaman summary (opsional, kalau dipakai)
    Route::get('/interview/{session}/summary', [InterviewController::class, 'summary'])
        ->name('interview.summary');

    // Riwayat semua sesi stakeholder
    Route::get('/my-interviews', [InterviewController::class, 'index'])
        ->name('interview.index');

    // =======================
    // SUPPORT CHAT (AJAX)
    // =======================
    Route::get('/support-chat', [StakeholderSupportController::class, 'index'])
        ->name('stakeholder.support.index');
    Route::post('/support-chat', [StakeholderSupportController::class, 'store'])
        ->name('stakeholder.support.store');
});

// Tautan aman Review Nanti (berbasis token terbatas waktu)
Route::get('/interview/review-token/{token}', [StakeholderConsentController::class, 'reviewByToken'])
    ->name('interview.review.token');

// =======================
// ROUTE AUTH BAWAAN BREEZE
// =======================
require __DIR__.'/auth.php';
