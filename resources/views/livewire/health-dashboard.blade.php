<div class="health-dashboard">
    <div class="health-dashboard-header">
        <div>
            <h2>HIS Dashboard</h2>
            <p>Ringkasan metrik penting: triase, mortalitas, BOR, dan ICU.</p>
        </div>
        <button wire:click="$refresh" class="btn-secondary">Refresh</button>
    </div>

    <div class="health-summary-grid">
        <div class="metric-card">
            <p class="metric-label">Triase Hari Ini</p>
            <p class="metric-value">{{ $summary['triage_today'] ?? 0 }}</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Mortalitas Bulan Ini</p>
            <p class="metric-value">{{ $summary['mortalitas_month'] ?? 0 }}</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">BOR (%)</p>
            <p class="metric-value">{{ $summary['bor_rate'] ?? 0 }}%</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Okupansi ICU (%)</p>
            <p class="metric-value">{{ $summary['icu_occupancy'] ?? 0 }}%</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Pasien ICU</p>
            <p class="metric-value">{{ $summary['icu_patients'] ?? 0 }}</p>
        </div>
        <div class="metric-card">
            <p class="metric-label">Pasien Aktif</p>
            <p class="metric-value">{{ $summary['active_patients'] ?? 0 }}</p>
        </div>
    </div>

    <div class="health-trend-section">
        <div class="health-trend-chart">
            <h3>Trend Triase 7 Hari</h3>
            <canvas id="triageTrendChart" height="200"></canvas>
        </div>
        <div class="health-trend-table">
            <h3>Rincian Harian</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Triase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($triageTrend as $point)
                        <tr>
                            <td>{{ $point['label'] }}</td>
                            <td>{{ $point['count'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
<style>
    .health-dashboard {
        background: white;
        padding: 24px;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .health-dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        gap: 12px;
    }

    .health-summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 16px;
        margin-bottom: 32px;
    }

    .metric-card {
        padding: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .metric-label {
        font-size: 13px;
        color: #475569;
        margin-bottom: 6px;
    }

    .metric-value {
        font-size: 26px;
        font-weight: 700;
        color: #0f172a;
    }

    .health-trend-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
    }

    .health-trend-chart,
    .health-trend-table {
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
    }

    .health-trend-table table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .health-trend-table th,
    .health-trend-table td {
        padding: 6px 4px;
        text-align: left;
    }

    .health-trend-table tbody tr:nth-child(odd) {
        background: #f8fafc;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('livewire:load', function () {
        const ctx = document.getElementById('triageTrendChart');
        if (!ctx) {
            return;
        }

        const labels = @json(array_column($triageTrend, 'label'));
        const data = @json(array_column($triageTrend, 'count'));

        new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    label: 'Triase',
                    data,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.15)',
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#2563eb',
                }],
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                },
            },
        });
    });
</script>
@endpush
