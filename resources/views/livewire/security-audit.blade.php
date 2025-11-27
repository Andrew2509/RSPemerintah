<div class="security-audit">
    <div class="audit-header">
        <div>
            <h2>Audit Keamanan</h2>
            <p>Log akses page, aksi sensitif, dan status response.</p>
        </div>
        <div class="audit-filters">
            <input wire:model.debounce.300ms="search" type="text" placeholder="Cari path atau method..." class="filter-input">
            <select wire:model="routeFilter" class="filter-select">
                <option value="">Semua Route</option>
                @foreach($routes as $route)
                    <option value="{{ $route }}">{{ $route }}</option>
                @endforeach
            </select>
            <select wire:model="logType" class="filter-select">
                <option value="access">Akses</option>
                <option value="sensitive">Sensitif</option>
            </select>
        </div>
    </div>

    <div class="audit-table">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Route</th>
                    <th>Method</th>
                    <th>Path</th>
                    <th>Status</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>{{ $log->user?->name ?? 'Guest' }}</td>
                        <td>{{ $log->route_name ?? '-' }}</td>
                        <td>{{ $log->method }}</td>
                        <td>{{ $log->path }}</td>
                        <td>{{ $log->status_code }}</td>
                        <td>{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada catatan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">
            {{ $logs->links() }}
        </div>
    </div>
</div>

@push('styles')
<style>
    .security-audit {
        background: white;
        padding: 24px;
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .audit-header {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        align-items: center;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .audit-filters {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
    }

    .audit-table table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .audit-table th,
    .audit-table td {
        padding: 8px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }

    .pagination {
        margin-top: 12px;
    }
</style>
@endpush
