<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: var(--gradient-primary);">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold" style="color: var(--text-primary);">Meu Ponto</h1>
                    <p class="text-xs" style="color: var(--text-muted);">Controle sua jornada de trabalho</p>
                </div>
            </div>
            <span class="badge badge-info">{{ Auth::user()->position ?? 'Funcionário' }}</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Alerts -->
            <div id="alert-container">
                @if(session('success'))
                    <div class="alert alert-success">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('error') }}
                    </div>
                @endif
            </div>

            <!-- Clock + Punch Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in-up">
                <!-- Live Clock Card -->
                <div class="glass-card-static p-8 flex flex-col items-center justify-center text-center">
                    <div id="live-clock" class="live-clock">--:--:--</div>
                    <div id="live-date" class="live-date mt-2"></div>
                    <div class="mt-4">
                        @if(Auth::user()->position)
                            <span class="text-xs font-semibold px-3 py-1 rounded-full" style="background: rgba(99,102,241,0.1); color: var(--primary-light);">
                                {{ Auth::user()->position }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Punch Button + Status -->
                <div class="lg:col-span-2 glass-card-static p-8">
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <!-- Button Side -->
                        <div class="flex flex-col items-center gap-4 flex-shrink-0">
                            <h2 class="text-lg font-bold" style="color: var(--text-primary);">Registrar Ponto</h2>
                            
                            @php
                                $btnText = "Entrada";
                                $disabled = false;
                                $stepNum = 1;
                                
                                if (isset($todayRecord) && $todayRecord) {
                                    if (!$todayRecord->lunch_out) { $btnText = "Saída para Almoço"; $stepNum = 2; }
                                    elseif (!$todayRecord->lunch_in) { $btnText = "Retorno do Almoço"; $stepNum = 3; }
                                    elseif (!$todayRecord->clock_out) { $btnText = "Saída Final"; $stepNum = 4; }
                                    else {
                                        $btnText = "Jornada Encerrada";
                                        $disabled = true;
                                        $stepNum = 5;
                                    }
                                }
                            @endphp

                            <form id="punch-form" method="POST" action="{{ route('time-records.store') }}">
                                @csrf
                                <button type="submit" id="punch-btn" class="btn-punch" {{ $disabled ? 'disabled' : '' }}>
                                    <span id="punch-btn-text">{{ $btnText }}</span>
                                </button>
                            </form>
                            <p class="text-xs" style="color: var(--text-muted);">Clique para registrar automaticamente</p>
                        </div>

                        <!-- Today Summary -->
                        <div class="flex-1 w-full">
                            <h3 class="text-sm font-semibold mb-4" style="color: var(--text-secondary);">
                                RESUMO DE HOJE — {{ \Carbon\Carbon::now()->format('d/m/Y') }}
                            </h3>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="p-3 rounded-lg" style="background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.15);">
                                    <div class="text-xs font-semibold mb-1" style="color: var(--text-muted);">Entrada</div>
                                    <div id="time-clock-in" class="text-lg font-bold" style="color: var(--success-light);">
                                        {{ isset($todayRecord) && $todayRecord && $todayRecord->clock_in ? \Carbon\Carbon::parse($todayRecord->clock_in)->format('H:i') : '--:--' }}
                                    </div>
                                </div>
                                <div class="p-3 rounded-lg" style="background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.15);">
                                    <div class="text-xs font-semibold mb-1" style="color: var(--text-muted);">Saída Almoço</div>
                                    <div id="time-lunch-out" class="text-lg font-bold" style="color: #fbbf24;">
                                        {{ isset($todayRecord) && $todayRecord && $todayRecord->lunch_out ? \Carbon\Carbon::parse($todayRecord->lunch_out)->format('H:i') : '--:--' }}
                                    </div>
                                </div>
                                <div class="p-3 rounded-lg" style="background: rgba(6,182,212,0.08); border: 1px solid rgba(6,182,212,0.15);">
                                    <div class="text-xs font-semibold mb-1" style="color: var(--text-muted);">Retorno Almoço</div>
                                    <div id="time-lunch-in" class="text-lg font-bold" style="color: var(--accent-light);">
                                        {{ isset($todayRecord) && $todayRecord && $todayRecord->lunch_in ? \Carbon\Carbon::parse($todayRecord->lunch_in)->format('H:i') : '--:--' }}
                                    </div>
                                </div>
                                <div class="p-3 rounded-lg" style="background: rgba(99,102,241,0.08); border: 1px solid rgba(99,102,241,0.15);">
                                    <div class="text-xs font-semibold mb-1" style="color: var(--text-muted);">Saída Final</div>
                                    <div id="time-clock-out" class="text-lg font-bold" style="color: var(--primary-light);">
                                        {{ isset($todayRecord) && $todayRecord && $todayRecord->clock_out ? \Carbon\Carbon::parse($todayRecord->clock_out)->format('H:i') : '--:--' }}
                                    </div>
                                </div>
                            </div>

                            @if(isset($todayRecord) && $todayRecord && $todayRecord->clock_out)
                                <div id="total-hours-box" class="mt-4 p-3 rounded-lg text-center" style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25);">
                                    <span class="text-sm font-semibold" style="color: var(--text-secondary);">Total trabalhado:</span>
                                    <span id="total-hours-value" class="text-xl font-extrabold ml-2" style="color: var(--success-light);">{{ $todayRecord->total_hours }}h</span>
                                </div>
                            @else
                                <div id="total-hours-box" class="mt-4 p-3 rounded-lg text-center hidden" style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25);">
                                    <span class="text-sm font-semibold" style="color: var(--text-secondary);">Total trabalhado:</span>
                                    <span id="total-hours-value" class="text-xl font-extrabold ml-2" style="color: var(--success-light);"></span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Progress Steps -->
                    <div class="mt-8 pt-6" style="border-top: 1px solid var(--surface-light);">
                        <div class="progress-steps">
                            @php
                                $steps = [
                                    ['label' => 'Entrada', 'num' => 1],
                                    ['label' => 'Saída Almoço', 'num' => 2],
                                    ['label' => 'Retorno', 'num' => 3],
                                    ['label' => 'Saída Final', 'num' => 4],
                                ];
                            @endphp
                            @foreach($steps as $step)
                                <div class="progress-step {{ $step['num'] < $stepNum ? 'completed' : ($step['num'] == $stepNum ? 'active' : '') }}" data-step="{{ $step['num'] }}">
                                    <div class="step-dot">
                                        @if($step['num'] < $stepNum)
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        @else
                                            {{ $step['num'] }}
                                        @endif
                                    </div>
                                    <span class="step-label">{{ $step['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Table -->
            <div class="glass-card-static p-6 animate-fade-in-up delay-200">
                <div class="flex items-center gap-3 mb-6">
                    <svg class="w-5 h-5" style="color: var(--primary-light);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <h2 class="text-lg font-bold" style="color: var(--text-primary);">Histórico Recente</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="table-dark">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Entrada</th>
                                <th>Saída Almoço</th>
                                <th>Retorno</th>
                                <th>Saída Final</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $record)
                            <tr>
                                <td class="font-semibold">{{ \Carbon\Carbon::parse($record->date)->format('d/m/Y') }}</td>
                                <td>{{ $record->clock_in ? \Carbon\Carbon::parse($record->clock_in)->format('H:i') : '--' }}</td>
                                <td>{{ $record->lunch_out ? \Carbon\Carbon::parse($record->lunch_out)->format('H:i') : '--' }}</td>
                                <td>{{ $record->lunch_in ? \Carbon\Carbon::parse($record->lunch_in)->format('H:i') : '--' }}</td>
                                <td>{{ $record->clock_out ? \Carbon\Carbon::parse($record->clock_out)->format('H:i') : '--' }}</td>
                                <td>
                                    <span class="font-bold" style="color: var(--primary-light);">{{ $record->total_hours ? $record->total_hours . 'h' : '--' }}</span>
                                </td>
                                <td>
                                    @if($record->clock_out)
                                        <span class="badge badge-success">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="4"/></svg>
                                            Completo
                                        </span>
                                    @elseif($record->clock_in)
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
                                <td colspan="7" class="text-center py-8" style="color: var(--text-muted);">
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

    <!-- JavaScript: Live Clock + AJAX Punch -->
    <script>
        // Live Clock
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('live-clock').textContent = `${hours}:${minutes}:${seconds}`;
            
            const days = ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];
            const months = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
            document.getElementById('live-date').textContent = `${days[now.getDay()]}, ${now.getDate()} de ${months[now.getMonth()]} de ${now.getFullYear()}`;
        }
        updateClock();
        setInterval(updateClock, 1000);

        // AJAX Punch
        document.getElementById('punch-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('punch-btn');
            const btnText = document.getElementById('punch-btn-text');
            const originalText = btnText.textContent;
            
            btn.disabled = true;
            btnText.textContent = 'Registrando...';
            
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update time displays
                    if (data.record.clock_in) document.getElementById('time-clock-in').textContent = data.record.clock_in;
                    if (data.record.lunch_out) document.getElementById('time-lunch-out').textContent = data.record.lunch_out;
                    if (data.record.lunch_in) document.getElementById('time-lunch-in').textContent = data.record.lunch_in;
                    if (data.record.clock_out) document.getElementById('time-clock-out').textContent = data.record.clock_out;
                    
                    // Update total hours
                    if (data.record.total_hours) {
                        const box = document.getElementById('total-hours-box');
                        document.getElementById('total-hours-value').textContent = data.record.total_hours + 'h';
                        box.classList.remove('hidden');
                    }
                    
                    // Update button text
                    btnText.textContent = data.next_step;
                    btn.disabled = data.completed;
                    
                    if (data.completed) {
                        btn.classList.add('completed');
                        btn.style.animation = 'none';
                    }
                    
                    // Update progress steps
                    updateProgressSteps(data);
                    
                    // Show success alert
                    showAlert('success', data.message);
                } else {
                    btnText.textContent = originalText;
                    btn.disabled = false;
                    showAlert('error', data.message || 'Erro ao registrar ponto.');
                }
            })
            .catch(err => {
                btnText.textContent = originalText;
                btn.disabled = false;
                showAlert('error', 'Erro de conexão. Tente novamente.');
            });
        });
        
        function updateProgressSteps(data) {
            const steps = document.querySelectorAll('.progress-step');
            let completedCount = 0;
            if (data.record.clock_in) completedCount++;
            if (data.record.lunch_out) completedCount++;
            if (data.record.lunch_in) completedCount++;
            if (data.record.clock_out) completedCount++;
            
            steps.forEach((step, i) => {
                step.classList.remove('completed', 'active');
                if (i < completedCount) {
                    step.classList.add('completed');
                    step.querySelector('.step-dot').innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>';
                } else if (i === completedCount && completedCount < 4) {
                    step.classList.add('active');
                    step.querySelector('.step-dot').textContent = i + 1;
                } else {
                    step.querySelector('.step-dot').textContent = i + 1;
                }
            });
        }
        
        function showAlert(type, message) {
            const container = document.getElementById('alert-container');
            const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
            const icon = type === 'success' 
                ? '<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
                : '<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
            
            container.innerHTML = `<div class="alert ${alertClass}">${icon} ${message}</div>`;
            
            setTimeout(() => {
                container.innerHTML = '';
            }, 4000);
        }
    </script>
</x-app-layout>
