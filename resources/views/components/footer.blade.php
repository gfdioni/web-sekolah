<footer class="bg-slate-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 lg:gap-12">

            {{-- Column 1: School info --}}
            <div>
                <div class="flex items-center gap-2 mb-4">
                    @if ($homeSettings->school_logo)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($homeSettings->school_logo) }}" alt="Logo" class="h-8 w-auto">
                    @else
                        <svg class="w-6 h-6 text-indigo-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20" />
                            <path d="M2 12h20" />
                            <line x1="12" y1="6" x2="12" y2="18" stroke-width="3" />
                            <line x1="6" y1="12" x2="18" y2="12" stroke-width="3" />
                        </svg>
                        <span class="text-lg font-bold text-white">{{ $contactSettings->school_name ?? 'SMAK Santa Maria' }}</span>
                    @endif
                </div>
                @if ($contactSettings->address)
                    <p class="text-slate-300 text-sm leading-relaxed">
                        {{ $contactSettings->address }}
                    </p>
                @endif
            </div>

            {{-- Column 2: Quick Links --}}
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Tautan Cepat</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-150">Beranda</a></li>
                    <li><a href="{{ route('profile.vision-mission') }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-150">Visi & Misi</a></li>
                    <li><a href="{{ route('profile.extracurricular') }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-150">Ekstrakurikuler</a></li>
                    <li><a href="{{ route('profile.boarding-house') }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-150">Asrama</a></li>
                    <li><a href="{{ route('news') }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-150">Berita</a></li>
                    <li><a href="{{ route('gallery') }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-150">Galeri</a></li>
                    <li><a href="{{ route('contact') }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-150">Kontak</a></li>
                </ul>
            </div>

            {{-- Column 3: Contact info --}}
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Kontak</h3>
                <ul class="space-y-3">
                    @if ($contactSettings->phone)
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-indigo-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                            <span class="text-slate-300 text-sm">{{ $contactSettings->phone }}</span>
                        </li>
                    @endif
                    @if ($contactSettings->email)
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-indigo-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                            <a href="mailto:{{ $contactSettings->email }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-150">
                                {{ $contactSettings->email }}
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    {{-- Copyright bar --}}
    <div class="border-t border-slate-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <p class="text-center text-slate-400 text-sm">
                &copy; {{ now()->year }} {{ $contactSettings->school_name ?? 'SMAK Santa Maria Malang' }}. All rights reserved.
            </p>
        </div>
    </div>
</footer>
