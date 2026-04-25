<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #10b981, #06b6d4);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold" style="color: var(--text-primary);">Cadastrar Funcionário</h1>
                <p class="text-xs" style="color: var(--text-muted);">Preencha os dados do novo colaborador</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-card-static p-8 animate-fade-in-up">
                <form method="POST" action="{{ route('hr.employees.store') }}" class="space-y-8">
                    @csrf
                    
                    <!-- Personal Info Section -->
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider mb-4 flex items-center gap-2" style="color: var(--primary-light);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Dados Pessoais
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="label-dark">Nome Completo</label>
                                <input id="name" name="name" type="text" class="input-dark" value="{{ old('name') }}" required placeholder="João da Silva">
                                @error('name') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="label-dark">E-mail</label>
                                <input id="email" name="email" type="email" class="input-dark" value="{{ old('email') }}" required placeholder="joao@empresa.com">
                                @error('email') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="cpf" class="label-dark">CPF</label>
                                <input id="cpf" name="cpf" type="text" class="input-dark" value="{{ old('cpf') }}" required placeholder="000.000.000-00" maxlength="14">
                                @error('cpf') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="address" class="label-dark">Endereço</label>
                                <input id="address" name="address" type="text" class="input-dark" value="{{ old('address') }}" required placeholder="Rua Exemplo, 123 - Centro">
                                @error('address') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Job Info Section -->
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider mb-4 flex items-center gap-2" style="color: var(--accent-light);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.193 23.193 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Dados Profissionais
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="position" class="label-dark">Cargo</label>
                                <input id="position" name="position" type="text" class="input-dark" value="{{ old('position') }}" required placeholder="Desenvolvedor, Analista...">
                                @error('position') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="hire_date" class="label-dark">Data de Admissão</label>
                                <input id="hire_date" name="hire_date" type="date" class="input-dark" value="{{ old('hire_date') }}" required>
                                @error('hire_date') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Password Section -->
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider mb-4 flex items-center gap-2" style="color: #fbbf24;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Credenciais de Acesso
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="password" class="label-dark">Senha</label>
                                <input id="password" name="password" type="password" class="input-dark" required placeholder="Mínimo 8 caracteres">
                                @error('password') <p class="mt-1 text-xs" style="color: #f87171;">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="label-dark">Confirmar Senha</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" class="input-dark" required placeholder="Repita a senha">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-6" style="border-top: 1px solid var(--surface-light);">
                        <a href="{{ route('hr.employees') }}" class="text-sm font-medium transition" style="color: var(--text-muted);" onmouseover="this.style.color='var(--text-primary)'" onmouseout="this.style.color='var(--text-muted)'">
                            ← Cancelar
                        </a>
                        <button type="submit" class="btn-success inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Cadastrar Funcionário
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- CPF Mask Script -->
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
</x-app-layout>
