<div class="health-report">
    <div class="report-header">
        <h2>Laporan Kesehatan Klinik</h2>
        <div class="report-filters">
            <label>
                Dari
                <input type="date" wire:model="from">
            </label>
            <label>
                Sampai
                <input type="date" wire:model="to">
            </label>
        </div>
    </div>

    <div class="report-grid">
        <div class="report-card">
            <h3>Mortalitas</h3>
            <p class="report-value">{{ $mortality['total'] ?? 0 }}</p>
            <div class="report-list">
                @forelse($mortality['daily'] ?? [] as $row)
                    <div class="report-row">
                        <span>{{ $row['date'] }}</span>
                        <span class="text-right">{{ $row['count'] }}</span>
                    </div>
                @empty
                    <p class="text-muted">Belum ada data</p>
                @endforelse
            </div>
        </div>
        <div class="report-card">
            <h3>BOR</h3>
            <p class="report-value">{{ $bor['overall'] ?? 0 }}%</p>
            <div class="report-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Ruang</th>
                            <th>BOR (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bor['rooms'] ?? [] as $row)
                            <tr>
                                <td>{{ $row['room_name'] }}</td>
                                <td>{{ $row['bor'] }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="report-card">
            <h3>ICU</h3>
            <p class="report-value">{{ $icu['total_icu_rooms'] ?? 0 }} Ruangan</p>
            <div class="report-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Ruang</th>
                            <th>Occupancy (%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($icu['records'] ?? [] as $record)
                            <tr>
                                <td>{{ $record['room_name'] }}</td>
                                <td>{{ $record['occupancy_rate'] }}%</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">Tidak ada data ICU</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .health-report {
        background: white;
        padding: 24px;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .report-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 24px;
    }

    .report-filters label {
        display: inline-flex;
        flex-direction: column;
        font-size: 13px;
        color: #475569;
        margin-right: 12px;
        gap: 4px;
    }

    .report-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
    }

    .report-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        background: #f8fafc;
        min-height: 320px;
    }

    .report-value {
        font-size: 32px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 12px;
    }

    .report-list {
        max-height: 220px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .report-row {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        color: #0f172a;
    }

    .report-table-wrapper {
        max-height: 220px;
        overflow-y: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    th {
        text-align: left;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        padding-bottom: 6px;
    }

    td {
        padding: 4px 0;
    }

    .text-center {
        text-align: center;
    }
</style>
@endpush
