<div class="min-h-screen flex items-center justify-center px-4 py-12 relative">

    {{-- Floating orbs background --}}
    <div class="hero__orb hero__orb-1"
        style="width:350px;height:350px;top:-80px;right:-80px;position:fixed;pointer-events:none;"></div>
    <div class="hero__orb hero__orb-2"
        style="width:300px;height:300px;bottom:-60px;left:-60px;position:fixed;pointer-events:none;"></div>
    <div class="hero__orb hero__orb-3"
        style="width:200px;height:200px;top:40%;left:5%;position:fixed;pointer-events:none;"></div>

    <div class="w-full  animate-fade-in-up">

        {{-- Logo / Brand --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl mb-4"
                style="background: linear-gradient(135deg, #d926eb 0%, #36caff 100%); box-shadow: 0 8px 28px rgba(217,38,235,0.35);">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                    stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                </svg>
            </div>
            <h1 class="page-header__title" style="font-size:1.875rem;margin-bottom:0.25rem;">Selamat Datang</h1>
            <p style="color:var(--text-secondary);font-size:0.9rem;">Masuk ke portal manajemen perbaikan alat</p>
        </div>

        {{-- Card --}}
        <div class="card-glass" style="padding:2rem;">

            {{-- Flash Messages --}}
            @if (session()->has('error'))
                <div class="alert alert-danger mb-6" role="alert">
                    <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session()->has('message'))
                <div class="alert alert-success mb-6" role="alert">
                    <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    <span>{{ session('message') }}</span>
                </div>
            @endif

            <form wire:submit.prevent="login" novalidate>

                {{-- Email --}}
                <div class="form-group mb-5">
                    <label for="email" class="form-label">
                        Email
                    </label>
                    <div class="input-wrapper has-left-icon">
                        <span class="input-icon-left">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </span>
                        <input type="email" id="email" wire:model="email"
                            class="input @error('email') error @enderror" placeholder="nama@email.com"
                            autocomplete="email" autofocus>
                    </div>
                    @error('email')
                        <span class="form-error">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group mb-6">
                    <label for="password" class="form-label">
                        Password
                    </label>
                    <div class="input-wrapper has-left-icon" x-data="{ show: false }">
                        <span class="input-icon-left">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </span>
                        <input :type="show ? 'text' : 'password'" id="password" wire:model="password"
                            class="input @error('password') error @enderror" placeholder="Masukkan password"
                            autocomplete="current-password" style="padding-right:2.75rem;">
                        {{-- Toggle show/hide --}}
                        <button type="button" @click="show = !show" class="btn-ghost btn-icon btn-sm"
                            style="position:absolute;right:0.375rem;top:50%;transform:translateY(-50%);color:var(--text-muted);"
                            :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                            <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg x-show="show" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                <line x1="1" y1="1" x2="23" y2="23" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="form-error">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn btn-primary btn-lg w-full"
                    style="width:100%;justify-content:center;" wire:loading.class="loading"
                    wire:loading.attr="disabled">
                    <span wire:loading.remove>
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round" style="display:inline;vertical-align:-3px;margin-right:0.25rem;">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                            <polyline points="10 17 15 12 10 7" />
                            <line x1="15" y1="12" x2="3" y2="12" />
                        </svg>
                        Masuk
                    </span>
                    <span wire:loading>Memproses...</span>
                </button>

            </form>

        </div>

        {{-- Footer hint --}}
        <p class="text-center mt-6" style="font-size:0.8rem;color:var(--text-muted);">
            &copy; {{ date('Y') }} {{ config('app.name') }} &mdash; Sistem Manajemen Perbaikan Alat
        </p>

    </div>
</div>
