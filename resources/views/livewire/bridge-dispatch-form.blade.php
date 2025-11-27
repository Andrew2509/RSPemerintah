<div class="space-y-3 rounded border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">Bridge Dispatch</h2>
            <p class="text-sm text-slate-500">Kirim payload ke layanan BPJS, SISRUTE, dan SATUSEHAT dengan monitoring realtime.</p>
        </div>
        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold uppercase text-emerald-700">Siap dipakai</span>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded border border-slate-200 p-3 text-sm text-slate-600">
            <div class="font-semibold text-slate-800">BPJS VClaim</div>
            <p class="text-xs text-slate-500">GET /bpjs/peserta</p>
            <p class="text-xs text-slate-500">POST /bpjs/klaim</p>
            <p class="text-xs text-slate-500">GET /bpjs/monitoring-klaim</p>
        </div>
        <div class="rounded border border-slate-200 p-3 text-sm text-slate-600">
            <div class="font-semibold text-slate-800">SISRUTE</div>
            <p class="text-xs text-slate-500">GET /sisrute/referral-masuk</p>
            <p class="text-xs text-slate-500">POST /sisrute/referral-keluar</p>
            <p class="text-xs text-slate-500">PUT /sisrute/referral/{id}/status</p>
        </div>
        <div class="rounded border border-slate-200 p-3 text-sm text-slate-600">
            <div class="font-semibold text-slate-800">SATUSEHAT</div>
            <p class="text-xs text-slate-500">GET /satusehat/patient</p>
            <p class="text-xs text-slate-500">POST /satusehat/encounter</p>
            <p class="text-xs text-slate-500">POST /satusehat/{condition,observation,medication}</p>
        </div>
    </div>
    <p class="text-xs text-slate-500">
        Semua panggilan otomatis dicatat ke sistem audit dengan retry/exponential backoff. Gunakan
        <code class="rounded bg-slate-100 px-1 py-0.5 text-xs font-mono">routes/api/bridge/...</code> untuk integrasi.
    </p>
</div>
