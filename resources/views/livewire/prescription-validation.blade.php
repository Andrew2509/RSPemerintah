<div class="prescription-validation-container">
    <div class="validation-header">
        <div>
            <h1>Validasi Resep Farmasi</h1>
            <p>Nomor Resep: <strong>{{ $prescription->prescription_number ?? '' }}</strong></p>
        </div>
        <a href="{{ route('prescriptions.index') }}" class="btn-secondary">Kembali</a>
    </div>

    @if($prescription)
    <div class="prescription-info-card">
        <h2>Informasi Resep</h2>
        <div class="info-grid">
            <div>
                <label>Pasien</label>
                <p><strong>{{ $prescription->patient->name }}</strong> ({{ $prescription->patient->medical_record_number }})</p>
            </div>
            <div>
                <label>Dokter</label>
                <p><strong>{{ $prescription->doctor->name ?? '-' }}</strong></p>
            </div>
            <div>
                <label>Tanggal</label>
                <p>{{ $prescription->prescription_date->format('d/m/Y') }}</p>
            </div>
            <div>
                <label>Status</label>
                <p>
                    <span class="badge" style="background: {{ $prescription->status->color() }}; color: white;">
                        {{ $prescription->status->label() }}
                    </span>
                </p>
            </div>
        </div>
        @if($prescription->diagnosis)
        <div style="margin-top: 16px;">
            <label>Diagnosis</label>
            <p>{{ $prescription->diagnosis }}</p>
        </div>
        @endif
    </div>

    <!-- Validation Button -->
    <div style="margin: 24px 0;">
        <button wire:click="validatePrescription" class="btn-primary btn-lg">
            <svg width="20" height="20" viewBox="0 0 16 16" fill="none">
                <path d="M8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z" stroke="currentColor" stroke-width="2"/>
                <path d="M6 8l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Jalankan Validasi
        </button>
    </div>

    <!-- Validation Results -->
    @if($validationResult)
    <div class="validation-results">
        @if(!$validationResult['valid'])
        <div class="alert alert-error">
            <strong>Resep tidak valid!</strong> Terdapat kesalahan yang harus diperbaiki.
        </div>
        @endif

        @if(!empty($validationResult['errors']))
        <div class="validation-section">
            <h3 class="section-title error">❌ Kesalahan</h3>
            @foreach($validationResult['errors'] as $error)
            <div class="validation-item error">
                <strong>{{ $error['message'] }}</strong>
            </div>
            @endforeach
        </div>
        @endif

        @if(!empty($validationResult['warnings']))
        <div class="validation-section">
            <h3 class="section-title warning">⚠ Peringatan</h3>
            @foreach($validationResult['warnings'] as $warning)
            <div class="validation-item warning">
                <strong>{{ $warning['message'] }}</strong>
                @if(isset($warning['details']) && is_array($warning['details']))
                <ul style="margin: 8px 0 0 20px;">
                    @foreach($warning['details'] as $detail)
                    <li>
                        @if(isset($detail['drug1']))
                        <strong>{{ $detail['drug1'] }}</strong> + <strong>{{ $detail['drug2'] }}</strong>
                        <br>
                        <span style="color: {{ $detail['severity']->color() ?? '#f59e0b' }};">
                            Severity: {{ $detail['severity']->label() ?? 'Moderate' }}
                        </span>
                        @if(isset($detail['description']))
                        <br><small>{{ $detail['description'] }}</small>
                        @endif
                        @elseif(isset($detail['drug_name']))
                        <strong>{{ $detail['drug_name'] }}</strong>
                        @if(isset($detail['allergy_details']))
                        <br><small>{{ $detail['allergy_details'] }}</small>
                        @endif
                        @else
                        {{ is_string($detail) ? $detail : json_encode($detail) }}
                        @endif
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
    @endif

    <!-- Prescription Items -->
    <div class="items-section">
        <h2>Item Resep</h2>
        <div class="items-table">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Obat</th>
                        <th>Jumlah</th>
                        <th>Dosis</th>
                        <th>Instruksi</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prescription->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->drug->name }}</strong>
                            <br>
                            <small class="text-muted">{{ $item->drug->drug_code }}</small>
                        </td>
                        <td>{{ $item->quantity }} {{ $item->unit }}</td>
                        <td>{{ $item->dosage ?? '-' }}</td>
                        <td>{{ $item->instructions ?? '-' }}</td>
                        <td>
                            @php
                                $availableStock = $item->drug->available_stock;
                                $status = $item->checkStock();
                            @endphp
                            @if($status === 'available')
                            <span class="badge badge-success">Tersedia ({{ $availableStock }})</span>
                            @elseif($status === 'partial')
                            <span class="badge badge-warning">Terbatas ({{ $availableStock }})</span>
                            @else
                            <span class="badge badge-danger">Habis</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Action Buttons -->
    @if($validationResult && $validationResult['valid'])
    <div class="action-section">
        <h2>Aksi</h2>
        <div class="action-buttons-grid">
            <div>
                <label>Catatan Farmasi</label>
                <textarea wire:model="pharmacyNotes" class="form-control" rows="3" placeholder="Catatan validasi..."></textarea>
            </div>
            <div style="display: flex; gap: 12px; align-items: flex-end;">
                <button wire:click="approve" class="btn-primary btn-lg">
                    ✓ Setujui Resep
                </button>
                <button wire:click="reject" class="btn-danger btn-lg" style="display: none;" id="rejectBtn">
                    ✗ Tolak Resep
                </button>
            </div>
        </div>
        <div style="margin-top: 12px;">
            <button onclick="document.getElementById('rejectReasonDiv').style.display='block'; document.getElementById('rejectBtn').style.display='block';" class="btn-secondary">
                Tampilkan Opsi Penolakan
            </button>
        </div>
        <div id="rejectReasonDiv" style="display: none; margin-top: 12px;">
            <label>Alasan Penolakan <span class="required">*</span></label>
            <textarea wire:model="rejectionReason" class="form-control" rows="3" placeholder="Alasan penolakan resep..."></textarea>
            @error('rejectionReason') <span class="error-text">{{ $message }}</span> @enderror
        </div>
    </div>
    @endif
    @endif
</div>
