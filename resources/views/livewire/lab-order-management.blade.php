<div class="lab-order-container">
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header -->
    <div class="lab-order-header">
        <div>
            <h1>Manajemen Order Laboratorium</h1>
            <p>Kelola order lab internal dan eksternal dengan tracking sampel barcode</p>
        </div>
        <button wire:click="openOrderModal()" class="btn-primary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Order Baru
        </button>
    </div>

    <!-- Filters -->
    <div class="filter-section">
        <h3>Cari & Filter Order Lab</h3>
        <div class="filter-group filter-search">
            <label class="filter-label">Cari</label>
            <input type="text" wire:model.live="search" class="filter-input"
                placeholder="Order number, pasien, MRN...">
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
                <label class="filter-label">Laboratorium</label>
                <select wire:model.live="labFilter" class="filter-select">
                    <option value="">Semua Lab</option>
                    @foreach ($labs as $lab)
                        <option value="{{ $lab->id }}">{{ $lab->lab_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Pasien</th>
                    <th>Lab</th>
                    <th>Pemeriksaan</th>
                    <th>Status</th>
                    <th>Tanggal Order</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->order_number }}</strong>
                            <br>
                            <small class="text-muted">{{ $order->order_type }}</small>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $order->patient->full_name }}</strong>
                                <br>
                                <small class="text-muted">{{ $order->patient->medical_record_number }}</small>
                            </div>
                        </td>
                        <td>
                            <div>
                                {{ $order->lab->lab_name }}
                                <br>
                                <span
                                    class="badge {{ $order->lab->lab_type->value === 'internal' ? 'badge-blue' : 'badge-orange' }}">
                                    {{ $order->lab->lab_type->label() }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 4px;">
                                @foreach ($order->labSamples->take(3) as $sample)
                                    <span class="tag">{{ $sample->labTest->test_code }}</span>
                                @endforeach
                                @if ($order->labSamples->count() > 3)
                                    <span class="tag">+{{ $order->labSamples->count() - 3 }}</span>
                                @endif
                            </div>
                            <small class="text-muted">{{ $order->labSamples->count() }} pemeriksaan</small>
                            @if ($order->labSamples->where('status', 'collected')->count() > 0)
                                <br>
                                <small style="color: #3b82f6;">
                                    {{ $order->labSamples->where('status', 'collected')->count() }} sampel terkumpul
                                </small>
                            @endif
                        </td>
                        <td>
                            <span class="badge" style="background: {{ $order->status->color() }}; color: white;">
                                {{ $order->status->label() }}
                            </span>
                        </td>
                        <td>
                            {{ $order->ordered_at->format('d/m/Y H:i') }}
                            @if ($order->expected_result_at)
                                <br>
                                <small class="text-muted">Expected:
                                    {{ $order->expected_result_at->format('d/m/Y H:i') }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button wire:click="openResultModal({{ $order->id }})" class="btn-icon btn-info"
                                    title="Lihat Hasil">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        style="width: 16px; height: 16px;">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </button>
                                @if ($order->lab->isExternal() && $order->status->value !== 'completed')
                                    <button wire:click="fetchResults({{ $order->id }})" class="btn-icon btn-success"
                                        title="Ambil Hasil dari Lab Eksternal">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            style="width: 16px; height: 16px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                            </path>
                                        </svg>
                                    </button>
                                @endif
                                @if ($order->status->value === 'pending' || $order->status->value === 'collected')
                                    <button wire:click="sendToLab({{ $order->id }})" class="btn-icon btn-primary"
                                        title="Kirim ke Lab">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            style="width: 16px; height: 16px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada order lab</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">
        {{ $orders->links() }}
    </div>

    <!-- Order Modal -->
    @if ($showOrderModal)
        <div class="modal-overlay" wire:click="closeOrderModal">
            <div class="modal-content" wire:click.stop style="max-width: 800px;">
                <div class="modal-header">
                    <h2>{{ $editingOrderId ? 'Edit Order Lab' : 'Order Lab Baru' }}</h2>
                    <button wire:click="closeOrderModal" class="btn-close">&times;</button>
                </div>
                <form wire:submit="saveOrder" class="modal-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Pasien <span class="required">*</span></label>
                            <select wire:model="patient_id" class="form-select">
                                <option value="">Pilih Pasien</option>
                                @foreach ($patients as $patient)
                                    <option value="{{ $patient->id }}">
                                        {{ $patient->full_name }} ({{ $patient->medical_record_number }})
                                    </option>
                                @endforeach
                            </select>
                            @error('patient_id')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Dokter</label>
                            <select wire:model="doctor_id" class="form-select">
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
                            <label>Laboratorium <span class="required">*</span></label>
                            <select wire:model="lab_id" class="form-select">
                                <option value="">Pilih Lab</option>
                                @foreach ($labs as $lab)
                                    <option value="{{ $lab->id }}">
                                        {{ $lab->lab_name }} ({{ $lab->lab_type->label() }})
                                    </option>
                                @endforeach
                            </select>
                            @error('lab_id')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Jenis Order <span class="required">*</span></label>
                            <select wire:model="order_type" class="form-select">
                                <option value="routine">Routine</option>
                                <option value="urgent">Urgent</option>
                                <option value="stat">Stat</option>
                            </select>
                            @error('order_type')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group full-width">
                            <label>Pemeriksaan <span class="required">*</span></label>
                            <div class="checkbox-group"
                                style="max-height: 300px; overflow-y: auto; border: 1px solid #d1d5db; padding: 12px; border-radius: 6px;">
                                @foreach ($tests as $test)
                                    <label class="checkbox-label">
                                        <input type="checkbox" wire:model="selected_tests"
                                            value="{{ $test->id }}">
                                        <span>
                                            <strong>{{ $test->test_name }}</strong> ({{ $test->test_code }})
                                            <br>
                                            <small class="text-muted">{{ $test->category }} -
                                                {{ $test->specimen_type }}</small>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('selected_tests')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group full-width">
                            <label>Catatan Klinis</label>
                            <textarea wire:model="clinical_notes" class="form-textarea" rows="3"
                                placeholder="Catatan klinis untuk pemeriksaan..."></textarea>
                            @error('clinical_notes')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" wire:click="closeOrderModal" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary">Buat Order</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Results Modal -->
    @if ($showResultModal && $selectedOrderId)
        @php
            $order = \App\Models\LabOrder::with(['labSamples.labTest', 'labResults.labTest'])->find($selectedOrderId);
        @endphp
        <div class="modal-overlay" wire:click="closeResultModal">
            <div class="modal-content" wire:click.stop style="max-width: 900px; max-height: 90vh; overflow-y: auto;">
                <div class="modal-header">
                    <h2>Hasil Pemeriksaan - {{ $order->order_number }}</h2>
                    <button wire:click="closeResultModal" class="btn-close">&times;</button>
                </div>
                <div class="modal-body">
                    <div style="margin-bottom: 24px; padding: 16px; background: #f9fafb; border-radius: 8px;">
                        <div class="patient-detail-grid">
                            <div class="patient-detail-info-item">
                                <label class="patient-detail-label">Pasien</label>
                                <p class="patient-detail-value">{{ $order->patient->full_name }}</p>
                            </div>
                            <div class="patient-detail-info-item">
                                <label class="patient-detail-label">Status</label>
                                <span class="badge"
                                    style="background: {{ $order->status->color() }}; color: white;">
                                    {{ $order->status->label() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Samples -->
                    <div style="margin-bottom: 24px;">
                        <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 12px;">Sampel</h3>
                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Barcode</th>
                                        <th>Pemeriksaan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->labSamples as $sample)
                                        <tr>
                                            <td><code>{{ $sample->sample_barcode }}</code></td>
                                            <td>{{ $sample->labTest->test_name }}</td>
                                            <td>
                                                <span class="badge"
                                                    style="background: {{ $sample->status->color() }}; color: white;">
                                                    {{ $sample->status->label() }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Results -->
                    @if ($order->labResults->count() > 0)
                        <div>
                            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 12px;">Hasil Pemeriksaan</h3>
                            @foreach ($order->labResults as $result)
                                <div class="result-card" style="margin-bottom: 16px;">
                                    <div class="result-header">
                                        <div>
                                            <strong>{{ $result->labTest->test_name }}</strong>
                                            <p class="text-muted">{{ $result->result_date->format('d/m/Y H:i') }}</p>
                                        </div>
                                        <span
                                            class="badge {{ $result->result_status === 'normal' ? 'badge-success' : ($result->result_status === 'abnormal' ? 'badge-warning' : 'badge-danger') }}">
                                            {{ ucfirst($result->result_status ?? 'N/A') }}
                                        </span>
                                    </div>
                                    <div class="result-body">
                                        <div class="result-value">
                                            <span class="result-number">{{ $result->result_value }}</span>
                                            <span class="result-unit">{{ $result->result_unit }}</span>
                                        </div>
                                        @if ($result->reference_range)
                                            <p class="result-range">Nilai Normal: {{ $result->reference_range }}</p>
                                        @endif
                                        @if ($result->interpretation)
                                            <p class="result-interpretation">{{ $result->interpretation }}</p>
                                        @endif
                                        @if ($result->is_verified)
                                            <p class="result-verified">
                                                ✓ Terverifikasi oleh {{ $result->verifiedByStaff?->name ?? '-' }}
                                                pada {{ $result->verified_at->format('d/m/Y H:i') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="padding: 40px; text-align: center; background: #f9fafb; border-radius: 8px;">
                            <p style="color: #6b7280; margin: 0;">Hasil pemeriksaan belum tersedia</p>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" wire:click="closeResultModal" class="btn-secondary">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
