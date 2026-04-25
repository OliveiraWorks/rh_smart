<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold" style="color: var(--text-primary);">Criar Conta</h2>
        <p class="text-sm mt-1" style="color: var(--text-muted);">Preencha seus dados para iniciar</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Name -->
            <div class="sm:col-span-2">
                <label for="name" class="label-dark">Nome Completo</label>
                <input id="name" name="name" type="text" class="input-dark" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Seu nome completo">
                @error('name') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="label-dark">E-mail</label>
                <input id="email" name="email" type="email" class="input-dark" value="{{ old('email') }}" required autocomplete="username" placeholder="seu@email.com">
                @error('email') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
            </div>

            <!-- CPF -->
            <div>
                <label for="cpf" class="label-dark">CPF</label>
                <input id="cpf" name="cpf" type="text" class="input-dark" value="{{ old('cpf') }}" required placeholder="000.000.000-00" maxlength="14">
                @error('cpf') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
            </div>

            <!-- Address -->
            <div class="sm:col-span-2">
                <label for="address" class="label-dark">Endereço</label>
                <input id="address" name="address" type="text" class="input-dark" value="{{ old('address') }}" required placeholder="Rua, número, bairro, cidade">
                @error('address') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
            </div>

            <!-- Position -->
            <div>
                <label for="position" class="label-dark">Cargo</label>
                <input id="position" name="position" type="text" class="input-dark" value="{{ old('position') }}" required placeholder="Desenvolvedor, Analista...">
                @error('position') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
            </div>

            <!-- Hire Date -->
            <div>
                <label for="hire_date" class="label-dark">Data de Admissão</label>
                <input id="hire_date" name="hire_date" type="date" class="input-dark" value="{{ old('hire_date') }}" required>
                @error('hire_date') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="label-dark">Senha</label>
                <input id="password" name="password" type="password" class="input-dark" required autocomplete="new-password" placeholder="Mínimo 8 caracteres">
                @error('password') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="label-dark">Confirmar Senha</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="input-dark" required autocomplete="new-password" placeholder="Repita a senha">
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="btn-primary w-full text-center justify-center">
                Criar Conta
            </button>
        </div>

        <div class="mt-5 text-center" style="border-top: 1px solid var(--surface-light); padding-top: 1.25rem;">
            <p class="text-sm" style="color: var(--text-muted);">
                Já possui uma conta?
                <a href="{{ route('login') }}" class="font-semibold transition" style="color: var(--primary-light);" onmouseover="this.style.color='var(--accent-light)'" onmouseout="this.style.color='var(--primary-light)'">
                    Faça login
                </a>
            </p>
        </div>
    </form>

    <!-- CPF Mask -->
    <script>
        document.getElementById('cpf')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            if (value.length > 9) {
                value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
            } else if (value.length > 6) {
                value = value.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            } else if (value.length > 3) {
                value = value.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            }
            e.target.value = value;
        });
    </script>
</x-guest-layout>
