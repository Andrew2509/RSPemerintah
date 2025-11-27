<div class="staff-management-container">
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <!-- Header Section -->
    <div class="staff-header">
        <div>
            <h1>Manajemen Staff</h1>
            <p>Kelola data dokter dan perawat dengan kualifikasi SIP/STR</p>
        </div>
        <button wire:click="openModal()" class="btn-primary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Staff
        </button>
    </div>

    <!-- Search and Filters -->
    <div class="filter-section">
        <h3>Cari & Filter Staff</h3>
        <div class="filter-group filter-search">
            <label class="filter-label">Cari Staff</label>
            <input type="text" wire:model.live="search" class="filter-input"
                placeholder="Nama, NIP, atau No. License...">
        </div>
        <div class="filter-row">
            <div class="filter-group">
                <label class="filter-label">Jenis</label>
                <select wire:model.live="typeFilter" class="filter-select">
                    <option value="">Semua</option>
                    @foreach ($staffTypes as $type)
                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">Status</label>
                <select wire:model.live="statusFilter" class="filter-select">
                    <option value="">Semua</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Staff Table -->
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Level</th>
                    <th>Spesialisasi</th>
                    <th>No. License</th>
                    <th>Expires</th>
                    <th>Departemen</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffs as $staff)
                    <tr>
                        <td>{{ $staff->employee_number }}</td>
                        <td>
                            <div class="staff-name-cell">
                                <strong>{{ $staff->name }}</strong>
                                @if ($staff->is_on_call)
                                    <span class="badge badge-info">On-Call</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $staff->type->value === 'doctor' ? 'badge-blue' : 'badge-green' }}">
                                {{ $staff->type->label() }}
                            </span>
                        </td>
                        <td>
                            @if ($staff->level)
                                <span class="badge badge-gray">{{ $staff->level->label() }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($staff->specialization)
                                {{ $staff->specialization }}
                                @if ($staff->sub_specialization)
                                    <br><small class="text-muted">{{ $staff->sub_specialization }}</small>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $staff->license_number ?: '-' }}</td>
                        <td>
                            @if ($staff->license_expires_at)
                                <span class="{{ $staff->isLicenseValid() ? 'text-success' : 'text-danger' }}">
                                    {{ $staff->license_expires_at->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($staff->departments)
                                <div class="department-tags">
                                    @foreach ($staff->departments as $dept)
                                        <span class="tag">{{ \App\Enums\Department::from($dept)->label() }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $staff->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $staff->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button wire:click="openModal({{ $staff->id }})" class="btn-icon btn-edit"
                                    title="Edit">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </button>
                                <button wire:click="toggleStatus({{ $staff->id }})"
                                    class="btn-icon {{ $staff->is_active ? 'btn-warning' : 'btn-success' }}"
                                    title="{{ $staff->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M{{ $staff->is_active ? '18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636' : '9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' }}">
                                        </path>
                                    </svg>
                                </button>
                                <button wire:click="delete({{ $staff->id }})"
                                    wire:confirm="Apakah Anda yakin ingin menghapus staff ini?"
                                    class="btn-icon btn-danger" title="Hapus">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Tidak ada data staff</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">
        {{ $staffs->links() }}
    </div>

    <!-- Modal Form -->
    @if ($showModal)
        <div class="modal-overlay" wire:click="closeModal">
            <div class="modal-content" wire:click.stop>
                <div class="modal-header">
                    <h2>{{ $editingId ? 'Edit Staff' : 'Tambah Staff Baru' }}</h2>
                    <button wire:click="closeModal" class="btn-close">&times;</button>
                </div>
                <form wire:submit="save" class="modal-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>NIP / NIDN <span class="required">*</span></label>
                            <input type="text" wire:model="employee_number" class="form-input">
                            @error('employee_number')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Nama <span class="required">*</span></label>
                            <input type="text" wire:model="name" class="form-input">
                            @error('name')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Jenis <span class="required">*</span></label>
                            <select wire:model="type" class="form-select">
                                <option value="">Pilih Jenis</option>
                                @foreach ($staffTypes as $type)
                                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                @endforeach
                            </select>
                            @error('type')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Level</label>
                            <select wire:model="level" class="form-select">
                                <option value="">Pilih Level</option>
                                @foreach ($staffLevels as $level)
                                    <option value="{{ $level->value }}">{{ $level->label() }}</option>
                                @endforeach
                            </select>
                            @error('level')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Spesialisasi</label>
                            <input type="text" wire:model="specialization" class="form-input"
                                placeholder="Contoh: Spesialis Bedah">
                            @error('specialization')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Sub-Spesialisasi</label>
                            <input type="text" wire:model="sub_specialization" class="form-input"
                                placeholder="Contoh: Bedah Saraf">
                            @error('sub_specialization')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>No. SIP/STR</label>
                            <input type="text" wire:model="license_number" class="form-input">
                            @error('license_number')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Tanggal Terbit</label>
                            <input type="date" wire:model="license_issued_at" class="form-input">
                            @error('license_issued_at')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Tanggal Expires</label>
                            <input type="date" wire:model="license_expires_at" class="form-input">
                            @error('license_expires_at')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>File License</label>
                            <input type="file" wire:model="license_file" class="form-input"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @error('license_file')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group full-width">
                            <label>Departemen</label>
                            <div class="checkbox-group">
                                @foreach ($departmentOptions as $dept)
                                    <label class="checkbox-label">
                                        <input type="checkbox" wire:model="departments" value="{{ $dept->value }}">
                                        <span>{{ $dept->label() }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('departments')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Telepon</label>
                            <input type="text" wire:model="phone" class="form-input">
                            @error('phone')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" wire:model="email" class="form-input">
                            @error('email')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group full-width">
                            <label>Alamat</label>
                            <textarea wire:model="address" class="form-textarea" rows="3"></textarea>
                            @error('address')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" wire:model="is_on_call">
                                <span>Konsultan On-Call</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" wire:model="is_active">
                                <span>Aktif</span>
                            </label>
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
