<div class="lab-tracking-container">
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="tracking-header">
        <h1>Tracking Sampel Lab</h1>
        <p>Scan atau masukkan barcode tube sampel untuk tracking</p>
    </div>

    <!-- Barcode Input -->
    <div class="tracking-input-section">
        <div class="barcode-input-wrapper">
            <input
                type="text"
                wire:model="barcode"
                wire:keydown.enter="scanBarcode"
                class="barcode-input"
                placeholder="Scan atau masukkan barcode sampel..."
                autofocus
            >
            <button wire:click="scanBarcode" class="btn-primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Cari
            </button>
        </div>
        @if($errorMessage)
        <div class="alert alert-error" style="margin-top: 16px;">
            {{ $errorMessage }}
        </div>
        @endif
    </div>

    <!-- Sample Information -->
    @if($sample)
    <div class="sample-info-card">
        <div class="sample-info-header">
            <div>
                <h2>Informasi Sampel</h2>
                <p class="sample-barcode">{{ $sample->sample_barcode }}</p>
            </div>
            <span class="badge" style="background: {{ $sample->status->color() }}; color: white;">
                {{ $sample->status->label() }}
            </span>
        </div>

        <div class="sample-info-grid">
            <div class="info-item">
                <label>Pasien</label>
                <p class="info-value">{{ $sample->labOrder->patient->full_name }}</p>
                <p class="info-sub">{{ $sample->labOrder->patient->medical_record_number }}</p>
            </div>
            <div class="info-item">
                <label>Pemeriksaan</label>
                <p class="info-value">{{ $sample->labTest->test_name }}</p>
                <p class="info-sub">{{ $sample->labTest->test_code }}</p>
            </div>
            <div class="info-item">
                <label>Order Number</label>
                <p class="info-value">{{ $sample->labOrder->order_number }}</p>
            </div>
            <div class="info-item">
                <label>Laboratorium</label>
                <p class="info-value">{{ $sample->labOrder->lab->lab_name }}</p>
                <p class="info-sub">{{ $sample->labOrder->lab->lab_type->label() }}</p>
            </div>
            <div class="info-item">
                <label>Dokter</label>
                <p class="info-value">{{ $sample->labOrder->doctor?->name ?? '-' }}</p>
            </div>
            <div class="info-item">
                <label>Jenis Tabung</label>
                <p class="info-value">{{ $sample->tube_type ?? '-' }}</p>
            </div>
        </div>

        <!-- Timeline -->
        <div class="sample-timeline">
            <h3>Timeline Sampel</h3>
            <div class="timeline">
                <div class="timeline-item {{ $sample->collected_at ? 'completed' : '' }}">
                    <div class="timeline-marker"></div>
                    <div class="timeline-content">
                        <strong>Pengambilan Sampel</strong>
                        @if($sample->collected_at)
                            <p>{{ $sample->collected_at->format('d/m/Y H:i') }}</p>
                            <p class="text-muted">{{ $sample->collectedByStaff?->name ?? '-' }}</p>
                        @else
                            <p class="text-muted">Belum dilakukan</p>
                        @endif
                    </div>
                </div>
                <div class="timeline-item {{ $sample->sent_at ? 'completed' : '' }}">
                    <div class="timeline-marker"></div>
                    <div class="timeline-content">
                        <strong>Dikirim ke Lab</strong>
                        @if($sample->sent_at)
                            <p>{{ $sample->sent_at->format('d/m/Y H:i') }}</p>
                        @else
                            <p class="text-muted">Belum dikirim</p>
                        @endif
                    </div>
                </div>
                <div class="timeline-item {{ $sample->received_at ? 'completed' : '' }}">
                    <div class="timeline-marker"></div>
                    <div class="timeline-content">
                        <strong>Diterima Lab</strong>
                        @if($sample->received_at)
                            <p>{{ $sample->received_at->format('d/m/Y H:i') }}</p>
                        @else
                            <p class="text-muted">Belum diterima</p>
                        @endif
                    </div>
                </div>
                <div class="timeline-item {{ $sample->processed_at ? 'completed' : '' }}">
                    <div class="timeline-marker"></div>
                    <div class="timeline-content">
                        <strong>Diproses</strong>
                        @if($sample->processed_at)
                            <p>{{ $sample->processed_at->format('d/m/Y H:i') }}</p>
                        @else
                            <p class="text-muted">Belum diproses</p>
                        @endif
                    </div>
                </div>
                @if($sample->labResults->count() > 0)
                <div class="timeline-item completed">
                    <div class="timeline-marker"></div>
                    <div class="timeline-content">
                        <strong>Hasil Tersedia</strong>
                        <p>{{ $sample->labResults->first()->result_date->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Status Actions -->
        <div class="sample-actions">
            <h3>Update Status</h3>
            <div class="action-buttons-grid">
                @if($sample->status === LabStatus::PENDING)
                <button wire:click="updateStatus('collected')" class="btn-action">
                    Tandai sebagai Terkumpul
                </button>
                @endif
                @if($sample->status === LabStatus::COLLECTED)
                <button wire:click="updateStatus('in_transit')" class="btn-action">
                    Kirim ke Lab
                </button>
                @endif
                @if($sample->status === LabStatus::IN_TRANSIT)
                <button wire:click="updateStatus('received')" class="btn-action">
                    Terima di Lab
                </button>
                @endif
                @if($sample->status === LabStatus::RECEIVED)
                <button wire:click="updateStatus('processing')" class="btn-action">
                    Mulai Proses
                </button>
                @endif
            </div>
        </div>

        <!-- Results -->
        @if($sample->labResults->count() > 0)
        <div class="sample-results">
            <h3>Hasil Pemeriksaan</h3>
            @foreach($sample->labResults as $result)
            <div class="result-card">
                <div class="result-header">
                    <div>
                        <strong>{{ $result->labTest->test_name }}</strong>
                        <p class="text-muted">{{ $result->result_date->format('d/m/Y H:i') }}</p>
                    </div>
                    <span class="badge {{ $result->result_status === 'normal' ? 'badge-success' : ($result->result_status === 'abnormal' ? 'badge-warning' : 'badge-danger') }}">
                        {{ ucfirst($result->result_status ?? 'N/A') }}
                    </span>
                </div>
                <div class="result-body">
                    <div class="result-value">
                        <span class="result-number">{{ $result->result_value }}</span>
                        <span class="result-unit">{{ $result->result_unit }}</span>
                    </div>
                    @if($result->reference_range)
                    <p class="result-range">Nilai Normal: {{ $result->reference_range }}</p>
                    @endif
                    @if($result->interpretation)
                    <p class="result-interpretation">{{ $result->interpretation }}</p>
                    @endif
                    @if($result->is_verified)
                    <p class="result-verified">
                        ✓ Terverifikasi oleh {{ $result->verifiedByStaff?->name ?? '-' }}
                        pada {{ $result->verified_at->format('d/m/Y H:i') }}
                    </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @endif
</div>
