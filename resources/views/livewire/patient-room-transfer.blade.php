<div>
    @if (session()->has('message'))
        <div class="alert {{ session('message_type') === 'error' ? 'alert-error' : 'alert-success' }}">
            {{ session('message') }}
        </div>
    @endif

    <button wire:click="openModal" class="btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
        </svg>
        Transfer Ruangan
    </button>

    @if($showModal)
    <div class="modal-overlay" wire:click="closeModal">
        <div class="modal-content" wire:click.stop style="max-width: 700px;">
            <div class="modal-header">
                <h2>Transfer Pasien ke Ruangan Lain</h2>
                <button wire:click="closeModal" class="btn-close">&times;</button>
            </div>
            <form wire:submit="transfer" class="modal-body">
                <!-- Current Location -->
                @if($patient->currentRoom)
                <div class="info-box" style="background: #eff6ff; padding: 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #2563eb;">
                    <h4 style="margin: 0 0 8px 0; color: #1e40af;">Lokasi Saat Ini</h4>
                    <p style="margin: 0; color: #1e3a8a;">
                        <strong>{{ $patient->currentRoom->room_name }}</strong> ({{ $patient->currentRoom->room_number }})<br>
                        @if($patient->currentBed)
                            Tempat Tidur: {{ $patient->currentBed->bed_number }}<br>
                        @endif
                        @if($patient->currentRoom->isolation_type->value !== 'none')
                            Isolasi: {{ $patient->currentRoom->isolation_type->label() }}
                        @endif
                    </p>
                </div>
                @endif

                <!-- Transfer Form -->
                <div class="form-grid">
                    <div class="form-group">
                        <label>Ruangan Tujuan <span class="required">*</span></label>
                        <select wire:model.live="to_room_id" wire:change="calculateRisk" class="form-select">
                            <option value="">Pilih Ruangan</option>
                            @foreach($availableRooms as $room)
                                <option value="{{ $room->id }}">
                                    {{ $room->room_name }} ({{ $room->room_number }}) - 
                                    {{ $room->room_type->label() }}
                                    @if($room->isolation_type->value !== 'none')
                                        - {{ $room->isolation_type->label() }}
                                    @endif
                                    (Tersedia: {{ $room->available_beds }})
                                </option>
                            @endforeach
                        </select>
                        @error('to_room_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Tempat Tidur Tujuan <span class="required">*</span></label>
                        <select wire:model="to_bed_id" class="form-select" {{ !$to_room_id ? 'disabled' : '' }}>
                            <option value="">Pilih Tempat Tidur</option>
                            @foreach($availableBeds as $bed)
                                <option value="{{ $bed->id }}">{{ $bed->bed_number }}</option>
                            @endforeach
                        </select>
                        @error('to_bed_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group full-width">
                        <label>Alasan Transfer</label>
                        <textarea wire:model="transfer_reason" class="form-textarea" rows="3" placeholder="Alasan perpindahan ruangan..."></textarea>
                        @error('transfer_reason') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Risk Assessment -->
                @if($to_room_id && $calculatedRiskLevel)
                <div class="risk-assessment-box" style="margin-top: 20px; padding: 16px; border-radius: 8px; border: 2px solid {{ $calculatedRiskLevel === 'critical' ? '#dc2626' : ($calculatedRiskLevel === 'high' ? '#f59e0b' : ($calculatedRiskLevel === 'medium' ? '#eab308' : '#10b981')) }}; background: {{ $calculatedRiskLevel === 'critical' ? '#fef2f2' : ($calculatedRiskLevel === 'high' ? '#fffbeb' : ($calculatedRiskLevel === 'medium' ? '#fefce8' : '#f0fdf4')) }};">
                    <h4 style="margin: 0 0 12px 0; color: {{ $calculatedRiskLevel === 'critical' ? '#dc2626' : ($calculatedRiskLevel === 'high' ? '#f59e0b' : ($calculatedRiskLevel === 'medium' ? '#eab308' : '#059669')) }};">
                        ⚠ Penilaian Risiko Infeksi Silang
                    </h4>
                    <div style="margin-bottom: 12px;">
                        <strong>Tingkat Risiko:</strong> 
                        <span style="color: {{ $calculatedRiskLevel === 'critical' ? '#dc2626' : ($calculatedRiskLevel === 'high' ? '#f59e0b' : ($calculatedRiskLevel === 'medium' ? '#eab308' : '#059669')) }}; font-weight: 700; text-transform: uppercase;">
                            {{ $calculatedRiskLevel }}
                        </span>
                    </div>
                    @if($requiresIsolation)
                    <div style="margin-bottom: 12px;">
                        <strong>Memerlukan Isolasi:</strong> Ya
                        @if($isolationType)
                            <br><small>Jenis: {{ \App\Enums\IsolationType::from($isolationType)->label() }}</small>
                        @endif
                    </div>
                    @endif
                    @if($risk_notes)
                    <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(0,0,0,0.1);">
                        <strong>Catatan Risiko:</strong>
                        <pre style="white-space: pre-wrap; font-family: inherit; margin: 8px 0 0 0; font-size: 13px;">{{ $risk_notes }}</pre>
                    </div>
                    @endif
                </div>
                @endif

                <div class="modal-footer">
                    <button type="button" wire:click="closeModal" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary" {{ !$to_room_id || !$to_bed_id ? 'disabled' : '' }}>
                        Transfer Pasien
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
