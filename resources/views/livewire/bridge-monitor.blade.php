<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Government Bridge Log</h2>
            <p class="text-sm text-gray-500">Monitor transaksi terbaru ke layanan BPJS, SISRUTE, dan SatuSehat.</p>
        </div>
        <button wire:click="refreshLogs"
            class="rounded border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
            Segarkan
        </button>
    </div>

    <div class="overflow-x-auto rounded border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-3 py-2 text-left">Layanan</th>
                    <th class="px-3 py-2 text-left">Method</th>
                    <th class="px-3 py-2 text-left">Status</th>
                    <th class="px-3 py-2 text-left">Endpoint</th>
                    <th class="px-3 py-2 text-left">Request</th>
                    <th class="px-3 py-2 text-left">Response</th>
                    <th class="px-3 py-2 text-left">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="px-3 py-2 font-medium text-slate-800">{{ $log['service_name'] }}</td>
                        <td class="px-3 py-2 text-slate-600">{{ $log['method'] }}</td>
                        <td class="px-3 py-2 text-slate-600">{{ $log['status_code'] }}</td>
                        <td class="px-3 py-2 text-slate-500">{{ $log['url'] }}</td>
                        <td class="px-3 py-2 text-slate-500">
                            <pre class="text-xs text-slate-400">{{ \Illuminate\Support\Str::limit($log['request_data'] ?? '', 80) }}</pre>
                        </td>
                        <td class="px-3 py-2 text-slate-500">
                            <pre class="text-xs text-slate-400">{{ \Illuminate\Support\Str::limit($log['response'] ?? '', 80) }}</pre>
                        </td>
                        <td class="px-3 py-2 text-slate-500">{{ \Illuminate\Support\Carbon::parse($log['created_at'])->format('H:i:s') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-3 py-6 text-center text-sm text-slate-500">Belum ada aktivitas bridge.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
