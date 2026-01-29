<footer class="bg-base-200 text-base-content border-t border-base-300 font-sans mt-auto">
    <div class="site-container py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
            <!-- Brand Column -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-lg flex items-center justify-center bg-primary text-primary-content font-bold shadow-sm">
                        <!-- Heroicon: Sparkles -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3v4m0 0V3m0 4h4m-4 0H1m18 0v4m0 0V7m0 4h4m-4 0h-4m-4 8v4m0 0v-4m0 4h4m-4 0H7" />
                        </svg>
                    </div>
                    <span
                        class="text-lg font-bold tracking-tight">{{ config('app.name', 'Agen Wawancara') }}</span>
                </div>
                <p class="text-sm opacity-70 leading-relaxed">
                    Platform cerdas untuk mengotomatisasi dan meningkatkan kualitas wawancara kebutuhan perangkat lunak
                    menggunakan teknologi LLM terkini.
                </p>
                <div class="flex gap-4">
                    <!-- Social Placeholders -->
                    <a href="#" class="opacity-60 hover:opacity-100 transition-opacity">
                        <span class="sr-only">Twitter</span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                        </svg>
                    </a>
                    <a href="#" class="opacity-60 hover:opacity-100 transition-opacity">
                        <span class="sr-only">GitHub</span>
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Navigation Column -->
            <div>
                <h3 class="font-bold text-sm uppercase tracking-wider mb-4 opacity-50">Navigasi</h3>
                <ul class="space-y-3 text-sm font-medium">
                    <li><a href="/" class="hover:text-primary transition-colors">Beranda</a></li>
                    <li><a href="{{ route('stakeholder.login.form') }}" class="hover:text-primary transition-colors">Login
                            Stakeholder</a></li>
                    <li><a href="{{ route('admin.login.form') }}" class="hover:text-primary transition-colors">Login
                            Admin</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Panduan Pengguna</a></li>
                </ul>
            </div>

            <!-- Contact Column -->
            <div>
                <h3 class="font-bold text-sm uppercase tracking-wider mb-4 opacity-50">Hubungi Kami</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="opacity-80">Kampus UPR Tunjung Nyaho,<br>Jalan Yos Sudarso, Palangka Raya</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <a href="mailto:info@upr.ac.id"
                            class="opacity-80 hover:text-primary transition-colors">info@upr.ac.id</a>
                    </li>
                </ul>
            </div>

            <!-- Map Column -->
            <div class="lg:col-span-1">
                <h3 class="font-bold text-sm uppercase tracking-wider mb-4 opacity-50">Lokasi</h3>
                <div class="w-full h-40 bg-base-300 rounded-xl overflow-hidden shadow-sm relative group">
                    <iframe
                        src="https://maps.google.com/maps?q=Universitas+Palangka+Raya&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        class="grayscale hover:grayscale-0 transition-all duration-500">
                    </iframe>
                    <!-- Overlay for interaction hint -->
                    <div class="absolute inset-0 bg-black/5 pointer-events-none border border-black/10 rounded-xl">
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div
            class="border-t border-base-300 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs opacity-60">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Skripsi Project') }}. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-primary transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-primary transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-primary transition-colors">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>
