<div class="bridge-shell space-y-6">
    <section class="banner-card">
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-400">Integrasi Pemerintah</p>
            <h1 class="text-2xl font-semibold text-slate-900">Government Bridge</h1>
            <p class="mt-1 text-sm text-slate-500">
                Jalur resmi untuk berinteraksi dengan BPJS VClaim, SISRUTE, maupun SATUSEHAT
                dengan retry otomatis, monitoring lengkap, dan audit trail di satu tempat.
            </p>
            <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold text-slate-500">
                <span class="badge-pill bg-emerald-50 text-emerald-600">Vision: Integrasi Terpercaya</span>
                <span class="badge-pill bg-slate-50 text-slate-600">Target &lt;2 detik</span>
                <span class="badge-pill bg-slate-50 text-slate-600">Audit 100%</span>
            </div>
        </div>
        <div class="text-sm text-slate-400">
            <p>
                Monitoring & Dispatch tersedia di <code class="meta-code">/government-bridge</code>
                untuk mengirim payload manual dan melihat log terbaru.
            </p>
        </div>
    </section>

    <section class="grid gap-4 lg:grid-cols-[1fr_1.4fr]">
        <div class="space-y-4">
            @livewire('bridge-dispatch-form')
            <div class="rounded border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 shadow-inner">
                <p class="font-semibold text-slate-800">Best Practice</p>
                <ul class="mt-2 space-y-1 pl-4 text-xs text-slate-500">
                    <li>✅ Retry & exponential backoff untuk setiap panggilan.</li>
                    <li>💾 Token SATUSEHAT dicache sesuai <code>government-bridge.cache_ttl</code>.</li>
                    <li>📜 Semua transaksi dicatat di tabel <code>bridge_logs</code>.</li>
                    <li>🔐 Credential tersimpan lewat environment (lihat <code>config/government-bridge.php</code>).</li>
                </ul>
            </div>
        </div>
        <div>
            @livewire('bridge-monitor')
        </div>
    </section>

    <section class="grid gap-4 lg:grid-cols-[1.8fr_1fr]">
        <div class="space-y-4">
            <div class="panel-card">
                <div class="panel-header">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Status Layanan</p>
                        <h2 class="text-lg font-semibold text-slate-900">Credential & Base URL</h2>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">Auto refresh saat env berubah</span>
                </div>
                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                    @foreach ($serviceStatus as $service)
                        <article class="status-card">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-slate-800">{{ $service['label'] }}</p>
                                <span class="status-badge {{ $service['status_badge_classes'] }}">
                                    {{ $service['status'] }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">{{ $service['description'] }}</p>
                            <p class="mt-2 text-xs text-slate-400">
                                Base URL:
                                <span class="text-slate-600">{{ $service['base_url'] ?? 'Belum diset' }}</span>
                            </p>
                            @if (! empty($service['missing']))
                                <p class="mt-2 text-xs font-medium text-amber-600">
                                    Missing: {{ implode(', ', $service['missing']) }}
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="panel-card">
                <p class="text-xs uppercase tracking-wide text-slate-400">Observability</p>
                <h2 class="text-lg font-semibold text-slate-900">Monitoring & Analytics</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li>- Response time, success rate, dan retry tercatat di tabel <code>bridge_logs</code>.</li>
                    <li>- Pantau token usage & error frequency per layanan.</li>
                    <li>- Peak usage terekam sehingga siap dipicu alert.</li>
                    <li>- Siapkan rate limiting, webhook, dan notifikasi untuk fase selanjutnya.</li>
                </ul>
            </div>
        </div>
        <div class="space-y-4">
            <div class="panel-card bg-slate-50">
                <p class="text-xs uppercase tracking-wide text-slate-400">API Endpoints</p>
                <h3 class="mt-2 text-sm font-semibold text-slate-900">Dokumentasi singkat</h3>
                <div class="mt-3 grid gap-3 text-xs text-slate-600">
                    <div>
                        <p class="font-semibold text-slate-800">BPJS VClaim</p>
                        <p>GET /api/bridge/bpjs/peserta</p>
                        <p>POST /api/bridge/bpjs/klaim</p>
                        <p>GET /api/bridge/bpjs/monitoring-klaim</p>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800">SISRUTE</p>
                        <p>GET /api/bridge/sisrute/referral-masuk</p>
                        <p>POST /api/bridge/sisrute/referral-keluar</p>
                        <p>PUT /api/bridge/sisrute/referral/{id}/status</p>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800">SATUSEHAT</p>
                        <p>GET /api/bridge/satusehat/patient</p>
                        <p>POST /api/bridge/satusehat/{encounter, condition, observation, medication}</p>
                    </div>
                </div>
            </div>

            <div class="panel-card">
                <p class="text-xs uppercase tracking-wide text-slate-400">Runtime Config</p>
                <h3 class="mt-2 text-sm font-semibold text-slate-900">config/government-bridge.php</h3>
                <p class="mt-2 text-xs text-slate-500">
                    Timeout, retry attempts, retry delay, dan token cache TTL bisa disesuaikan tanpa deploy ulang.
                </p>
                <p class="mt-2 text-xs text-slate-500">
                    Update env:
                    <code class="meta-code">BPJS_BASE_URL</code>,
                    <code class="meta-code">SISRUTE_API_KEY</code>,
                    <code class="meta-code">SATUSEHAT_CLIENT_ID</code>, dll.
                </p>
            </div>
        </div>
    </section>
</div>

@push('styles')
<style>
    .bridge-shell {
        width: 100%;
    }

    .banner-card, .panel-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .banner-card {
        display: flex;
        flex-direction: column;
        gap: 16px;
        justify-content: space-between;
    }

    .badge-pill {
        border-radius: 999px;
        padding: 0.25rem 0.75rem;
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .status-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px;
        background: #f8fafc;
    }

    .status-badge {
        border-radius: 999px;
        padding: 0.15rem 0.65rem;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge.text-emerald-700 {
        background: #ecfdf5;
        color: #0f766e;
    }

    .status-badge.text-amber-700 {
        background: #fef3c7;
        color: #b45309;
    }

    .meta-code {
        font-size: 11px;
        padding: 0.15rem 0.5rem;
        background: #f1f5f9;
        border-radius: 6px;
    }
</style>
@endpush

