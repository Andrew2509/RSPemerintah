<div class="prescription-container">
    <div class="prescription-header">
        <div>
            <h1>Manajemen Resep Elektronik</h1>
            <p>Kelola resep pasien, validasi farmasi, dan cek interaksi obat</p>
        </div>
        <button wire:click="openModal" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
            Resep Baru
        </button>
    </div>

    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <!-- Filters -->
    <div class="filter-section">
        <h3>Cari & Filter Resep</h3>
        <div class="filter-group filter-search">
            <label class="filter-label">Cari Resep</label>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari nomor resep, pasien, atau MR..." class="filter-input">
        </div>
        <div class="filter-row">
            <div class="filter-group">
                <label class="filter-label">Status</label>
                <select wire:model.live="statusFilter" class="filter-select">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">Pasien</label>
                <select wire:model.live="patientFilter" class="filter-select">
                    <option value="">Semua Pasien</option>
                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->medical_record_number }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Prescriptions Table -->
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nomor Resep</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Item</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prescriptions as $prescription)
                    <tr>
                        <td>
                            <strong>{{ $prescription->prescription_number }}</strong>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $prescription->patient->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $prescription->patient->medical_record_number }}</small>
                            </div>
                        </td>
                        <td>{{ $prescription->doctor->name ?? '-' }}</td>
                        <td>{{ $prescription->prescription_date->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge">{{ $prescription->items->count() }} item</span>
                        </td>
                        <td>
                            <span class="badge"
                                style="background: {{ $prescription->status->color() }}; color: white;">
                                {{ $prescription->status->label() }}
                            </span>
                            @if ($prescription->has_interactions)
                                <span class="badge badge-warning" title="Ada interaksi obat">⚠</span>
                            @endif
                            @if ($prescription->has_allergy_risk)
                                <span class="badge badge-danger" title="Ada risiko alergi">⚠</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                @if ($prescription->status->value === 'draft')
                                    <button wire:click="submitForValidation({{ $prescription->id }})"
                                        class="btn-icon btn-primary" title="Kirim untuk Validasi">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path d="M2 8L6 12L14 4" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                @endif
                                @if ($prescription->status->value === 'pending')
                                    <a href="{{ route('prescriptions.validate', $prescription->id) }}"
                                        class="btn-icon btn-info" title="Validasi">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                            <path d="M8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z" stroke="currentColor"
                                                stroke-width="2" />
                                            <path d="M6 8l2 2 4-4" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada resep</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $prescriptions->links() }}
    </div>

    <!-- Create/Edit Modal -->
    @if ($showModal)
        <div class="modal-overlay" wire:click="closeModal">
            <div class="modal-content" wire:click.stop>
                <div class="modal-header">
                    <h2>{{ $editingId ? 'Edit Resep' : 'Resep Baru' }}</h2>
                    <button wire:click="closeModal" class="modal-close">&times;</button>
                </div>

                <form wire:submit.prevent="save">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Pasien <span class="required">*</span></label>
                            <select wire:model="patient_id" class="form-control" required>
                                <option value="">Pilih Pasien</option>
                                @foreach ($patients as $patient)
                                    <option value="{{ $patient->id }}">{{ $patient->name }}
                                        ({{ $patient->medical_record_number }})</option>
                                @endforeach
                            </select>
                            @error('patient_id')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Dokter <span class="required">*</span></label>
                            <select wire:model="doctor_id" class="form-control" required>
                                <option value="">Pilih Dokter</option>
                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                                @endforeach
                            </select>
                            @error('doctor_id')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Tanggal Resep <span class="required">*</span></label>
                            <input type="date" wire:model="prescription_date" class="form-control" required>
                            @error('prescription_date')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Diagnosis</label>
                            <textarea wire:model="diagnosis" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea wire:model="notes" class="form-control" rows="2"></textarea>
                        </div>

                        <!-- Items -->
                        <div class="form-group">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                                <label>Item Obat <span class="required">*</span></label>
                                <button type="button" wire:click="addItem" class="btn-secondary btn-sm">
                                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                                        <path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" />
                                    </svg>
                                    Tambah Obat
                                </button>
                            </div>

                            @foreach ($items as $index => $item)
                                <div class="item-row"
                                    style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 12px; margin-bottom: 12px; align-items: end;">
                                    <div>
                                        <select wire:model="items.{{ $index }}.drug_id" class="form-control"
                                            required>
                                            <option value="">Pilih Obat</option>
                                            @foreach ($drugs as $drug)
                                                <option value="{{ $drug->id }}">{{ $drug->name }}
                                                    ({{ $drug->drug_code }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <input type="number" wire:model="items.{{ $index }}.quantity"
                                            class="form-control" placeholder="Jumlah" min="1" required>
                                    </div>
                                    <div>
                                        <input type="text" wire:model="items.{{ $index }}.dosage"
                                            class="form-control" placeholder="Dosis (1x2)">
                                    </div>
                                    <div>
                                        <textarea wire:model="items.{{ $index }}.instructions" class="form-control" placeholder="Instruksi"
                                            rows="1"></textarea>
                                    </div>
                                    <div>
                                        <button type="button" wire:click="removeItem({{ $index }})"
                                            class="btn-icon btn-danger">
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                                <path d="M4 4L12 12M12 4L4 12" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach

                            @error('items')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" wire:click="closeModal" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
