<div class="patient-lab-history-section">
    <h3 class="patient-detail-section-title">Histori Laboratorium & Grafik Kesehatan</h3>

    @if($allResults->count() > 0)
    <!-- Test Filter -->
    <div style="margin-bottom: 20px;">
        <label style="display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px;">
            Filter Pemeriksaan:
        </label>
        <select wire:model.live="selectedTestId" class="form-select" style="max-width: 400px;">
            <option value="">Semua Pemeriksaan</option>
            @foreach($availableTests as $test)
                <option value="{{ $test->id }}">{{ $test->test_name }} ({{ $test->test_code }})</option>
            @endforeach
        </select>
    </div>

    <!-- Charts -->
    @if(count($chartData) > 0)
    <div class="lab-charts-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px; margin-bottom: 32px;">
        @foreach($chartData as $chart)
        <div class="lab-chart-card" style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);">
            <h4 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 600; color: #111827;">
                {{ $chart['test']->test_name }}
            </h4>
            <div class="chart-wrapper" style="position: relative; height: 250px;">
                <canvas id="chart-{{ $chart['test']->id }}"></canvas>
            </div>
            <div class="chart-legend" style="display: flex; gap: 16px; margin-top: 12px; flex-wrap: wrap;">
                <span class="legend-item" style="display: flex; align-items: center; gap: 6px; font-size: 12px;">
                    <span class="legend-color" style="width: 12px; height: 12px; border-radius: 2px; background: #10b981;"></span>
                    Nilai Normal
                </span>
                @if($chart['test']->normal_range)
                <span class="legend-item" style="display: flex; align-items: center; gap: 6px; font-size: 12px; color: #6b7280;">
                    <span class="legend-color" style="width: 12px; height: 12px; border-radius: 2px; background: #f59e0b;"></span>
                    Range: {{ $chart['test']->normal_range }}
                </span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Results Table -->
    <div class="lab-results-table" style="margin-top: 32px;">
        <h4 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 600; color: #111827;">
            Daftar Hasil Pemeriksaan
        </h4>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pemeriksaan</th>
                        <th>Hasil</th>
                        <th>Status</th>
                        <th>Lab</th>
                        <th>Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allResults as $result)
                    <tr>
                        <td>{{ $result->result_date->format('d/m/Y H:i') }}</td>
                        <td>
                            <strong>{{ $result->labTest->test_name }}</strong>
                            <br>
                            <small class="text-muted">{{ $result->labTest->test_code }}</small>
                        </td>
                        <td>
                            <div style="display: flex; align-items: baseline; gap: 4px;">
                                <span style="font-size: 18px; font-weight: 700;">{{ $result->result_value }}</span>
                                <span class="text-muted">{{ $result->result_unit }}</span>
                            </div>
                            @if($result->reference_range)
                            <small class="text-muted">Normal: {{ $result->reference_range }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $result->result_status === 'normal' ? 'badge-success' : ($result->result_status === 'abnormal' ? 'badge-warning' : 'badge-danger') }}">
                                {{ ucfirst($result->result_status ?? 'N/A') }}
                            </span>
                        </td>
                        <td>
                            {{ $result->labOrder->lab->lab_name }}
                            <br>
                            <small class="text-muted">{{ $result->labOrder->lab->lab_type->label() }}</small>
                        </td>
                        <td>
                            @if($result->is_verified)
                            <span class="badge badge-success">
                                ✓ {{ $result->verified_at->format('d/m/Y') }}
                            </span>
                            @else
                            <span class="badge badge-warning">Belum</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div style="padding: 40px; text-align: center; background: #f9fafb; border-radius: 8px;">
        <p style="color: #6b7280; margin: 0;">Belum ada data laboratorium untuk pasien ini</p>
    </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('chart-updated', () => {
            initializeCharts();
        });

        initializeCharts();
    });

    function initializeCharts() {
        @if(count($chartData) > 0)
        @foreach($chartData as $chart)
        const ctx{{ $chart['test']->id }} = document.getElementById('chart-{{ $chart['test']->id }}');
        if (ctx{{ $chart['test']->id }}) {
            const existingChart = Chart.getChart(ctx{{ $chart['test']->id }});
            if (existingChart) {
                existingChart.destroy();
            }

            const data{{ $chart['test']->id }} = @json($chart['data']);
            const dates{{ $chart['test']->id }} = data{{ $chart['test']->id }}.map(d => d.date);
            const values{{ $chart['test']->id }} = data{{ $chart['test']->id }}.map(d => d.value);
            const statuses{{ $chart['test']->id }} = data{{ $chart['test']->id }}.map(d => d.status);

            new Chart(ctx{{ $chart['test']->id }}, {
                type: 'line',
                data: {
                    labels: dates{{ $chart['test']->id }},
                    datasets: [{
                        label: '{{ $chart['test']->test_name }}',
                        data: values{{ $chart['test']->id }},
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        tension: 0.4,
                        pointRadius: 6,
                        pointBackgroundColor: function(context) {
                            const status = statuses{{ $chart['test']->id }}[context.dataIndex];
                            return status === 'normal' ? '#10b981' : (status === 'abnormal' ? '#f59e0b' : '#dc2626');
                        },
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                afterLabel: function(context) {
                                    const index = context.dataIndex;
                                    const status = statuses{{ $chart['test']->id }}[index];
                                    return 'Status: ' + status.toUpperCase();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: false,
                            title: {
                                display: true,
                                text: '{{ $chart['test']->unit ?? 'Nilai' }}'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Tanggal'
                            }
                        }
                    }
                }
            });
        }
        @endforeach
        @endif
    }
</script>
@endpush
