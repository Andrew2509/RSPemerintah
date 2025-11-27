<div class="shift-management-container">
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

    <!-- Header Section -->
    <div class="shift-header">
        <div>
            <h1>Manajemen Jadwal Shift</h1>
            <p>Kelola jadwal jaga dokter dan perawat dengan pola rotasi</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <button wire:click="generateAutoSchedule" class="btn-secondary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Generate Otomatis
            </button>
            <button wire:click="openModal()" class="btn-primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Jadwal
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="filter-section">
        <h3>Cari & Filter Jadwal</h3>
        <div class="filter-grid">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">Tanggal</label>
                    <input type="date" wire:model.live="selectedDate" class="filter-input">
                </div>
                <div class="filter-group">
                    <label class="filter-label">Departemen</label>
                    <select wire:model.live="selectedDepartment" class="filter-select">
                        <option value="">Semua Departemen</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->value }}">{{ $dept->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Shift</label>
                    <select wire:model.live="selectedShiftType" class="filter-select">
                        <option value="">Semua Shift</option>
                        @foreach($shiftTypes as $shift)
                            <option value="{{ $shift->value }}">{{ $shift->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Shift Table -->
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Staff</th>
                    <th>Shift</th>
                    <th>Departemen</th>
                    <th>Waktu</th>
                    <th>Rotasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shifts as $shift)
                <tr>
                    <td>{{ $shift->shift_date->format('d/m/Y') }}</td>
                    <td>
<div>
                            <strong>{{ $shift->staff->name }}</strong>
                            <br>
                            <small class="text-muted">{{ $shift->staff->employee_number }}</small>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-blue">{{ $shift->shift_type->label() }}</span>
                    </td>
                    <td>
                        <span class="badge badge-gray">{{ $shift->department->label() }}</span>
                    </td>
                    <td>
                        {{ $shift->start_time->format('H:i') }} - {{ $shift->end_time->format('H:i') }}
                    </td>
                    <td>
                        @if($shift->is_rotated)
                            <span class="badge badge-info">Rotasi</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $shift->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $shift->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button wire:click="openModal({{ $shift->id }})" class="btn-icon btn-edit" title="Edit">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button wire:click="delete({{ $shift->id }})"
                                    wire:confirm="Apakah Anda yakin ingin menghapus jadwal ini?"
                                    class="btn-icon btn-danger" title="Hapus">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Tidak ada jadwal shift</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">
        {{ $shifts->links() }}
    </div>

    <!-- Modal Form -->
    @if($showModal)
    <div class="modal-overlay" wire:click="closeModal">
        <div class="modal-content" wire:click.stop>
            <div class="modal-header">
                <h2>{{ $editingId ? 'Edit Jadwal Shift' : 'Tambah Jadwal Shift Baru' }}</h2>
                <button wire:click="closeModal" class="btn-close">&times;</button>
            </div>
            <form wire:submit="save" class="modal-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Staff <span class="required">*</span></label>
                        <select wire:model="staff_id" class="form-select">
                            <option value="">Pilih Staff</option>
                            @foreach($availableStaff as $staff)
                                <option value="{{ $staff->id }}">
                                    {{ $staff->name }} ({{ $staff->type->label() }}) - {{ $staff->employee_number }}
                                </option>
                            @endforeach
                        </select>
                        @error('staff_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Tanggal <span class="required">*</span></label>
                        <input type="date" wire:model="shift_date" class="form-input">
                        @error('shift_date') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Shift <span class="required">*</span></label>
                        <select wire:model="shift_type" wire:change="updatedShiftType" class="form-select">
                            <option value="">Pilih Shift</option>
                            @foreach($shiftTypes as $shift)
                                <option value="{{ $shift->value }}">{{ $shift->label() }} ({{ $shift->startTime() }} - {{ $shift->endTime() }})</option>
                            @endforeach
                        </select>
                        @error('shift_type') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Departemen <span class="required">*</span></label>
                        <select wire:model="department" class="form-select">
                            <option value="">Pilih Departemen</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->value }}">{{ $dept->label() }}</option>
                            @endforeach
                        </select>
                        @error('department') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Waktu Mulai <span class="required">*</span></label>
                        <input type="time" wire:model="start_time" class="form-input">
                        @error('start_time') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Waktu Selesai <span class="required">*</span></label>
                        <input type="time" wire:model="end_time" class="form-input">
                        @error('end_time') <span class="error-text">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" wire:model="is_rotated">
                            <span>Pola Rotasi</span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" wire:model="is_active">
                            <span>Aktif</span>
                        </label>
                    </div>
                    <div class="form-group full-width">
                        <label>Catatan</label>
                        <textarea wire:model="notes" class="form-textarea" rows="3" placeholder="Catatan tambahan..."></textarea>
                        @error('notes') <span class="error-text">{{ $message }}</span> @enderror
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
