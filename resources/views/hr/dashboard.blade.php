<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold" style="color: var(--text-primary);">Painel do RH</h1>
                <p class="text-xs" style="color: var(--text-muted);">Visão geral da equipe</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Metrics Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 animate-fade-in-up">
                <!-- Total Employees -->
                <div class="metric-card">
                    <div class="flex items-center gap-4">
                        <div class="metric-icon" style="background: rgba(99,102,241,0.15);">
                            <svg class="w-6 h-6" style="color: var(--primary-light);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="metric-value">{{ $totalEmployees }}</div>
                            <div class="metric-label">Funcionários</div>
                        </div>
                    </div>
                </div>

                <!-- Present Today -->
                <div class="metric-card">
                    <div class="flex items-center gap-4">
                        <div class="metric-icon" style="background: rgba(16,185,129,0.15);">
                            <svg class="w-6 h-6" style="color: var(--success-light);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="metric-value">{{ $presentToday }}</div>
                            <div class="metric-label">Presentes Hoje</div>
                        </div>
                    </div>
                </div>

                <!-- Today Records -->
                <div class="metric-card">
                    <div class="flex items-center gap-4">
                        <div class="metric-icon" style="background: rgba(6,182,212,0.15);">
                            <svg class="w-6 h-6" style="color: var(--accent-light);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <div class="metric-value">{{ $todayRecords }}</div>
                            <div class="metric-label">Registros Hoje</div>
                        </div>
                    </div>
                </div>

                <!-- Total Hours Today -->
                <div class="metric-card">
                    <div class="flex items-center gap-4">
                        <div class="metric-icon" style="background: rgba(245,158,11,0.15);">
                            <svg class="w-6 h-6" style="color: #fbbf24;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="metric-value">{{ number_format($totalHoursToday, 1) }}</div>
                            <div class="metric-label">Horas Hoje</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-3 animate-fade-in-up delay-100">
                <a href="{{ route('hr.employees') }}" class="btn-primary inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Quadro de Funcionários
                </a>
                <a href="{{ route('hr.employees.create') }}" class="btn-success inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Novo Funcionário
                </a>
                <a href="{{ route('hr.records') }}" class="btn-outline inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Auditar Registros
                </a>
            </div>

            <!-- Recent Activity -->
            @if($recentRecords->count() > 0)
            <div class="glass-card-static p-6 animate-fade-in-up delay-200">
                <div class="flex items-center gap-3 mb-5">
                    <svg class="w-5 h-5" style="color: var(--accent-light);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <h2 class="text-lg font-bold" style="color: var(--text-primary);">Atividade de Hoje</h2>
                </div>
                
                <div class="space-y-3">
                    @foreach($recentRecords as $rec)
                    <div class="flex items-center gap-4 p-3 rounded-lg transition" style="background: rgba(30,41,59,0.5);" onmouseover="this.style.background='rgba(99,102,241,0.05)'" onmouseout="this.style.background='rgba(30,41,59,0.5)'">
                        <div class="avatar">{{ strtoupper(substr($rec->user->name, 0, 2)) }}</div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold truncate" style="color: var(--text-primary);">{{ $rec->user->name }}</p>
                            <p class="text-xs" style="color: var(--text-muted);">
                                Entrada: {{ $rec->clock_in ? \Carbon\Carbon::parse($rec->clock_in)->format('H:i') : '--' }}
                                @if($rec->clock_out)
                                    · Saída: {{ \Carbon\Carbon::parse($rec->clock_out)->format('H:i') }}
                                @endif
                            </p>
                        </div>
                        <div>
                            @if($rec->clock_out)
                                <span class="badge badge-success">Completo</span>
                            @elseif($rec->clock_in)
                                <span class="badge badge-warning">Em andamento</span>
                            @endif
                        </div>
                        @if($rec->total_hours)
                            <span class="text-sm font-bold" style="color: var(--primary-light);">{{ $rec->total_hours }}h</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
