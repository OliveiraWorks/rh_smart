<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold" style="color: var(--text-primary);">Registros de Ponto</h1>
                <p class="text-xs" style="color: var(--text-muted);">Auditoria e acompanhamento da jornada</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Filters -->
            <div class="glass-card-static p-4 animate-fade-in">
                <form method="GET" action="{{ route('hr.records') }}" class="flex flex-wrap gap-3 items-end">
                    <div class="flex-1 min-w-[180px]">
                        <label class="label-dark text-xs">Data</label>
                        <input type="date" name="date" value="{{ request('date') }}" class="input-dark">
                    </div>
                    <div class="flex-1 min-w-[180px]">
                        <label class="label-dark text-xs">Funcionário</label>
                        <select name="employee" class="input-dark">
                            <option value="">Todos</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ request('employee') == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-primary text-sm px-5">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filtrar
                    </button>
                    @if(request('date') || request('employee'))
                        <a href="{{ route('hr.records') }}" class="btn-outline text-sm px-4">Limpar</a>
                    @endif
                </form>
            </div>

            <!-- Records Table -->
            <div class="glass-card-static p-6 animate-fade-in-up delay-100">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" style="color: var(--primary-light);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <h2 class="text-lg font-bold" style="color: var(--text-primary);">{{ $records->count() }} registro(s)</h2>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="table-dark">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Funcionário</th>
                                <th>Entrada</th>
                                <th>Saída Almoço</th>
                                <th>Retorno</th>
                                <th>Saída Final</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($records as $rec)
                            <tr>
                                <td class="font-semibold">{{ \Carbon\Carbon::parse($rec->date)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="avatar" style="width: 1.75rem; height: 1.75rem; font-size: 0.65rem;">{{ strtoupper(substr($rec->user->name, 0, 2)) }}</div>
                                        <span class="font-semibold">{{ $rec->user->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $rec->clock_in ? \Carbon\Carbon::parse($rec->clock_in)->format('H:i') : '--' }}</td>
                                <td>{{ $rec->lunch_out ? \Carbon\Carbon::parse($rec->lunch_out)->format('H:i') : '--' }}</td>
                                <td>{{ $rec->lunch_in ? \Carbon\Carbon::parse($rec->lunch_in)->format('H:i') : '--' }}</td>
                                <td>{{ $rec->clock_out ? \Carbon\Carbon::parse($rec->clock_out)->format('H:i') : '--' }}</td>
                                <td>
                                    <span class="font-bold" style="color: var(--primary-light);">{{ $rec->total_hours ? $rec->total_hours . 'h' : '--' }}</span>
                                </td>
                                <td>
                                    @if($rec->clock_out)
                                        <span class="badge badge-success">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                            Completo
                                        </span>
                                    @elseif($rec->clock_in)
                                        <span class="badge badge-warning">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                            Em andamento
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                            Pendente
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-8" style="color: var(--text-muted);">
                                    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Nenhum registro encontrado.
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
