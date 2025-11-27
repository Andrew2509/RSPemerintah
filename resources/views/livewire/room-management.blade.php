<div class="room-management-container">
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <!-- Header Section -->
    <div class="room-header">
        <div>
            <h1>Manajemen Kamar & Zona Isolasi</h1>
            <p>Kelola ruangan, tempat tidur, dan zona isolasi dengan tracking real-time</p>
        </div>
        <button wire:click="openModal()" class="btn-primary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Ruangan
        </button>
    </div>

    <!-- Search and Filters -->
    <div class="filter-section">
        <h3>Cari & Filter Ruangan</h3>

        <div class="filter-group filter-search">
            <label class="filter-label">Cari Ruangan</label>
            <input type="text" wire:model.live="search" class="filter-input"
                placeholder="Nomor atau nama ruangan...">
        </div>
        <div class="filter-row">
            <div class="filter-group">
                <label class="filter-label">Jenis Ruangan</label>
                <select wire:model.live="roomTypeFilter" class="filter-select">
                    <option value="">Semua</option>
                    @foreach ($roomTypes as $type)
                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">Status</label>
                <select wire:model.live="statusFilter" class="filter-select">
                    <option value="">Semua</option>
                    <option value="active">Aktif</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="closed">Tutup</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Rooms Grid -->
    <div class="rooms-grid">
        @forelse($roomsWithAvailability as $item)
            @php
                $room = $item['room'];
                $availability = $item['availability'];
            @endphp
            <div class="room-card">
                <div class="room-card-header">
                    <div>
                        <h3 class="room-card-title">{{ $room->room_name }}</h3>
                        <p class="room-card-number">{{ $room->room_number }}</p>
                    </div>
                    <div class="room-card-badges">
                        <span class="badge badge-blue">{{ $room->room_type->label() }}</span>
                        @if ($room->isolation_type->value !== 'none')
                            <span class="badge badge-orange">{{ $room->isolation_type->label() }}</span>
                        @endif
                        @if ($room->has_negative_pressure)
                            <span class="badge badge-red">Tekanan Negatif</span>
                        @endif
                        @if ($room->has_positive_pressure)
                            <span class="badge badge-green">Tekanan Positif</span>
                        @endif
                    </div>
                </div>

                <div class="room-card-body">
                    <div class="room-stats">
                        <div class="room-stat-item">
                            <span class="room-stat-label">Total Tempat Tidur</span>
                            <span class="room-stat-value">{{ $availability['total'] }}</span>
                        </div>
                        <div class="room-stat-item">
                            <span class="room-stat-label">Tersedia</span>
                            <span class="room-stat-value text-success">{{ $availability['available'] }}</span>
                        </div>
                        <div class="room-stat-item">
                            <span class="room-stat-label">Terisi</span>
                            <span class="room-stat-value text-danger">{{ $availability['occupied'] }}</span>
                        </div>
                        <div class="room-stat-item">
                            <span class="room-stat-label">Okupansi</span>
                            <span class="room-stat-value">{{ $availability['occupancy_rate'] }}%</span>
                        </div>
                    </div>

                    <div class="room-rate">
                        <span class="room-rate-label">Tarif Harian:</span>
                        <span class="room-rate-value">Rp {{ number_format($room->daily_rate, 0, ',', '.') }}</span>
                    </div>

                    <!-- Beds List -->
                    @if ($room->beds->count() > 0)
                        <div style="margin-bottom: 16px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: #374151; margin: 0 0 8px 0;">Daftar
                                Tempat Tidur</h4>
                            <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                @foreach ($room->beds as $bed)
                                    <span
                                        class="badge {{ $bed->status === 'available' ? 'badge-success' : ($bed->status === 'occupied' ? 'badge-danger' : ($bed->status === 'maintenance' ? 'badge-warning' : 'badge-info')) }}"
                                        style="cursor: pointer;"
                                        wire:click="openBedModal({{ $room->id }}, {{ $bed->id }})"
                                        title="Klik untuk edit">
                                        {{ $bed->bed_number }} ({{ ucfirst($bed->status) }})
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="room-actions">
                        <button wire:click="openBedModal({{ $room->id }})" class="btn-sm btn-secondary">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                style="width: 16px; height: 16px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4"></path>
                            </svg>
                            Kelola Tempat Tidur
                        </button>
                        <button wire:click="openModal({{ $room->id }})" class="btn-sm btn-edit">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                style="width: 16px; height: 16px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                            Edit
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <p>Tidak ada ruangan ditemukan</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">
        {{ $rooms->links() }}
    </div>

    <!-- Room Modal -->
    @if ($showModal)
        <div class="modal-overlay" wire:click="closeModal">
            <div class="modal-content" wire:click.stop>
                <div class="modal-header">
                    <h2>{{ $editingId ? 'Edit Ruangan' : 'Tambah Ruangan Baru' }}</h2>
                    <button wire:click="closeModal" class="btn-close">&times;</button>
                </div>
                <form wire:submit="save" class="modal-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nomor Ruangan <span class="required">*</span></label>
                            <input type="text" wire:model="room_number" class="form-input">
                            @error('room_number')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Nama Ruangan <span class="required">*</span></label>
                            <input type="text" wire:model="room_name" class="form-input">
                            @error('room_name')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Jenis Ruangan <span class="required">*</span></label>
                            <select wire:model="room_type" class="form-select">
                                <option value="">Pilih Jenis</option>
                                @foreach ($roomTypes as $type)
                                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                @endforeach
                            </select>
                            @error('room_type')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Jenis Isolasi <span class="required">*</span></label>
                            <select wire:model="isolation_type" class="form-select">
                                @foreach ($isolationTypes as $type)
                                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                @endforeach
                            </select>
                            @error('isolation_type')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Total Tempat Tidur <span class="required">*</span></label>
                            <input type="number" wire:model="total_beds" class="form-input" min="0">
                            @error('total_beds')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Tarif Harian (Rp) <span class="required">*</span></label>
                            <input type="number" wire:model="daily_rate" class="form-input" min="0"
                                step="1000">
                            @error('daily_rate')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" wire:model="has_negative_pressure">
                                <span>Ruang Tekanan Negatif</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" wire:model="has_positive_pressure">
                                <span>Ruang Tekanan Positif</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select wire:model="status" class="form-select">
                                <option value="active">Aktif</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="closed">Tutup</option>
                            </select>
                            @error('status')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group full-width">
                            <label>Catatan</label>
                            <textarea wire:model="notes" class="form-textarea" rows="3"></textarea>
                            @error('notes')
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

    <!-- Bed Modal -->
    @if ($showBedModal && $selectedRoomId)
        <div class="modal-overlay" wire:click="closeBedModal">
            <div class="modal-content" wire:click.stop>
                <div class="modal-header">
                    <h2>{{ $editingBedId ? 'Edit Tempat Tidur' : 'Tambah Tempat Tidur' }}</h2>
                    <button wire:click="closeBedModal" class="btn-close">&times;</button>
                </div>
                <form wire:submit="saveBed" class="modal-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nomor Tempat Tidur <span class="required">*</span></label>
                            <input type="text" wire:model="bed_number" class="form-input">
                            @error('bed_number')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select wire:model="bed_status" class="form-select">
                                <option value="available">Tersedia</option>
                                <option value="occupied">Terisi</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="reserved">Reserved</option>
                            </select>
                            @error('bed_status')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group full-width">
                            <label>Catatan</label>
                            <textarea wire:model="bed_notes" class="form-textarea" rows="2"></textarea>
                            @error('bed_notes')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" wire:click="closeBedModal" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
