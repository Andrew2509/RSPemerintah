<div class="payroll-manager space-y-8">
    <section class="panel-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400">Payroll</p>
                <h2 class="text-xl font-semibold text-slate-900">Manajemen Bonus & Gaji Medis</h2>
            </div>
            <div>
                <input type="month" wire:model="period" class="filter-input">
            </div>
        </div>

        <form wire:submit.prevent="store" class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="label">Staff</label>
                <select wire:model="selectedStaff" class="filter-select" required>
                    <option value="">Pilih tenaga medis</option>
                    @foreach ($staffList as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }} ({{ $staff->employee_number }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Kehadiran (hari)</label>
                <input wire:model="attendance_days" type="number" min="0" class="filter-input">
            </div>
            <div>
                <label class="label">Tindakan Langsung</label>
                <input wire:model="direct_actions" type="number" min="0" class="filter-input">
            </div>
            <div>
                <label class="label">Tindakan Asistensi</label>
                <input wire:model="assist_actions" type="number" min="0" class="filter-input">
            </div>
            <div>
                <label class="label">Shift IGD/ICU/Isolasi</label>
                <input wire:model="department_shifts" type="number" min="0" class="filter-input">
            </div>
            <div>
                <label class="label">Bonus Klaim BPJS</label>
                <input wire:model="bpjs_claims" type="number" min="0" class="filter-input">
            </div>
            <div class="md:col-span-2">
                <label class="label">Catatan</label>
                <textarea wire:model="notes" rows="2" class="filter-input"></textarea>
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="btn-primary">Hitung & Simpan</button>
            </div>
        </form>
    </section>

    <section class="panel-card">
        <p class="text-xs uppercase tracking-wide text-slate-400">Summary Periode {{ $period }}</p>
        <div class="grid gap-4 md:grid-cols-3">
            <div>
                <p class="text-sm text-slate-500">Total Entries</p>
                <p class="text-2xl font-semibold text-slate-900">{{ $summary['entries']->count() }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Total Payout</p>
                <p class="text-2xl font-semibold text-emerald-600">Rp {{ number_format($summary['total_payout'], 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Periode</p>
                <p class="text-lg font-medium text-slate-900">{{ $period }}</p>
            </div>
        </div>

        <div class="overflow-x-auto mt-6 payroll-table-wrapper">
            <table class="payroll-table">
                <thead class="text-xs uppercase text-slate-500 border-b">
                    <tr>
                        <th class="py-2 text-left">Staff</th>
                        <th class="py-2 text-right">Kehadiran</th>
                        <th class="py-2 text-right">Langsung</th>
                        <th class="py-2 text-right">Asistensi</th>
                        <th class="py-2 text-right">Bonus Dept</th>
                        <th class="py-2 text-right">BPJS</th>
                        <th class="py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summary['entries'] as $entry)
                        <tr class="border-b even:bg-slate-50">
                            <td class="py-2">{{ $entry['staff']['name'] ?? 'Unknown' }}</td>
                            <td class="py-2 text-right">{{ $entry['attendance_days'] }}</td>
                            <td class="py-2 text-right">{{ $entry['direct_actions'] }}</td>
                            <td class="py-2 text-right">{{ $entry['assist_actions'] }}</td>
                            <td class="py-2 text-right">Rp {{ number_format($entry['department_bonus'], 0, ',', '.') }}</td>
                            <td class="py-2 text-right">Rp {{ number_format($entry['bpjs_bonus'], 0, ',', '.') }}</td>
                            <td class="py-2 text-right font-semibold">Rp {{ number_format($entry['total_compensation'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-slate-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

@push('styles')
<style>
    .payroll-manager {
        width: 100%;
    }

    .panel-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        background: white;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .payroll-table-wrapper {
        background: #f8fafc;
        border-radius: 12px;
        padding: 12px;
        border: 1px solid #d1d5db;
        margin-top: 8px;
    }

    .payroll-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .payroll-table th,
    .payroll-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    .payroll-table thead th {
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.05em;
        color: #475569;
    }

    .payroll-table tbody tr:nth-child(even) {
        background: #ffffff;
    }

    .payroll-table tbody tr:hover {
        background: #eef2ff;
    }

    .payroll-table td:first-child {
        font-weight: 600;
        color: #0f172a;
    }

    .payroll-table .text-right {
        text-align: right;
    }

    .label {
        display: block;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        margin-bottom: 6px;
    }

    .filter-input {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 14px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
        padding: 10px 16px;
        border-radius: 10px;
        font-weight: 600;
    }
</style>
@endpush
