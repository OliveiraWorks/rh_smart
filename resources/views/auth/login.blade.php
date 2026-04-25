<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold" style="color: var(--text-primary);">Bem-vindo de volta</h2>
        <p class="text-sm mt-1" style="color: var(--text-muted);">Acesse o sistema Smart HR</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="label-dark">E-mail</label>
            <input id="email" name="email" type="email" class="input-dark" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="seu@email.com">
            @error('email') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="label-dark">Senha</label>
            <input id="password" name="password" type="password" class="input-dark" required autocomplete="current-password" placeholder="••••••••">
            @error('password') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-600 text-indigo-500 shadow-sm focus:ring-indigo-500 bg-slate-700" name="remember">
                <span class="ms-2 text-sm" style="color: var(--text-secondary);">Lembrar-me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium transition" style="color: var(--primary-light);" href="{{ route('password.request') }}" onmouseover="this.style.color='var(--accent-light)'" onmouseout="this.style.color='var(--primary-light)'">
                    Esqueceu a senha?
                </a>
            @endif
        </div>

        <div class="mt-6">
            <button type="submit" class="btn-primary w-full text-center justify-center">
                Entrar
            </button>
        </div>

        <div class="mt-6 text-center" style="border-top: 1px solid var(--surface-light); padding-top: 1.25rem;">
            <p class="text-sm" style="color: var(--text-muted);">
                Não possui uma conta?
                <a href="{{ route('register') }}" class="font-semibold transition" style="color: var(--primary-light);" onmouseover="this.style.color='var(--accent-light)'" onmouseout="this.style.color='var(--primary-light)'">
                    Cadastre-se
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
