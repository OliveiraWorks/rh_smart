<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #6366f1, #06b6d4);">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold" style="color: var(--text-primary);">Quadro de Funcionários</h1>
                    <p class="text-xs" style="color: var(--text-muted);">Gerencie sua equipe</p>
                </div>
            </div>
            <a href="{{ route('hr.employees.create') }}" class="btn-success inline-flex items-center gap-2 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Novo Funcionário
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="alert alert-success">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Search -->
            <div class="glass-card-static p-4 animate-fade-in">
                <form method="GET" action="{{ route('hr.employees') }}" class="flex gap-3">
                    <div class="flex-1 relative">
                        <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2" style="color: var(--text-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nome, e-mail, CPF ou cargo..." class="input-dark" style="padding-left: 2.5rem;">
                    </div>
                    <button type="submit" class="btn-primary text-sm px-5">Buscar</button>
                    @if(request('search'))
                        <a href="{{ route('hr.employees') }}" class="btn-outline text-sm px-4 flex items-center">Limpar</a>
                    @endif
                </form>
            </div>

            <!-- Employees Table -->
            <div class="glass-card-static p-6 animate-fade-in-up delay-100">
                <div class="overflow-x-auto">
                    <table class="table-dark">
                        <thead>
                            <tr>
                                <th>Funcionário</th>
                                <th>CPF</th>
                                <th>Cargo</th>
                                <th>Admissão</th>
                                <th>Endereço</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="avatar">{{ strtoupper(substr($employee->name, 0, 2)) }}</div>
                                        <div>
                                            <p class="font-semibold" style="color: var(--text-primary);">{{ $employee->name }}</p>
                                            <p class="text-xs" style="color: var(--text-muted);">{{ $employee->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="font-mono text-xs px-2 py-1 rounded" style="background: rgba(99,102,241,0.1); color: var(--primary-light);">
                                        {{ $employee->cpf }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $employee->position }}</span>
                                </td>
                                <td style="color: var(--text-secondary);">
                                    {{ \Carbon\Carbon::parse($employee->hire_date)->format('d/m/Y') }}
                                </td>
                                <td class="text-xs" style="color: var(--text-muted); max-width: 200px;" title="{{ $employee->address }}">
                                    <span class="truncate block">{{ $employee->address }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-8" style="color: var(--text-muted);">
                                    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Nenhum funcionário cadastrado ainda.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
