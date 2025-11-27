<!-- Sidebar -->
<aside class="app-sidebar">
    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="sidebar-nav-text">Dashboard</span>
        </a>

        <div class="sidebar-section-title">MANAJEMEN PASIEN</div>
        <a href="{{ route('patients.index') }}" class="sidebar-nav-link {{ request()->routeIs('patients.index') || request()->routeIs('patients.show') || request()->routeIs('patients.edit') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <span class="sidebar-nav-text">Daftar Pasien</span>
        </a>
        <a href="{{ route('patients.register') }}" class="sidebar-nav-link {{ request()->routeIs('patients.register') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
            </svg>
            <span class="sidebar-nav-text">Registrasi Pasien</span>
        </a>
        <a href="{{ route('qr.scanner') }}" class="sidebar-nav-link {{ request()->routeIs('qr.scanner') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
            </svg>
            <span class="sidebar-nav-text">QR Wristband</span>
        </a>

        <div class="sidebar-section-title">LAYANAN MEDIS</div>
        {{-- <a href="{{ route('patients.index') }}" class="sidebar-nav-link">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <span class="sidebar-nav-text">UGD & Triage</span>
        </a> --}}
        <a href="#" class="sidebar-nav-link">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="sidebar-nav-text">Rawat Inap</span>
        </a>
        <a href="#" class="sidebar-nav-link">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <span class="sidebar-nav-text">Telemedis</span>
        </a>

        <div class="sidebar-section-title">LAB & FARMASI</div>
        <a href="{{ route('lab.orders') }}" class="sidebar-nav-link {{ request()->routeIs('lab.orders') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
            </svg>
            <span class="sidebar-nav-text">Order Lab</span>
        </a>
        <a href="{{ route('lab.tracking') }}" class="sidebar-nav-link {{ request()->routeIs('lab.tracking') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
            </svg>
            <span class="sidebar-nav-text">Tracking Sampel</span>
        </a>
        <a href="{{ route('prescriptions.index') }}" class="sidebar-nav-link {{ request()->routeIs('prescriptions.*') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span class="sidebar-nav-text">Resep Elektronik</span>
        </a>
        {{-- <a href="{{ route('health.dashboard') }}"
            class="sidebar-nav-link {{ request()->routeIs('health.dashboard') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4h16v4H4zm0 6h10v4H4zm0 6h4v4H4zm6 0h10v4H10z"></path>
            </svg>
            <span class="sidebar-nav-text">Dashboard HIS</span>
        </a>
        <a href="{{ route('health.reports') }}"
            class="sidebar-nav-link {{ request()->routeIs('health.reports') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 4h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4zm-12 6h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4zm-12 6h4v4H4zm6 0h4v4h-4zm6 0h4v4h-4z"></path>
            </svg>
            <span class="sidebar-nav-text">Laporan Kesehatan</span>
        </a> --}}
        {{-- <a href="{{ route('government.bridge') }}"
            class="sidebar-nav-link {{ request()->routeIs('government.bridge') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3l9 5v8l-9 5-9-5V8z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 12l6 3-6 3-6-3z"></path>
            </svg>
            <span class="sidebar-nav-text">Bridge API</span>
        </a> --}}
        <a href="{{ url('api/documentation') }}" target="_blank" rel="noopener"
            class="sidebar-nav-link">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3l9 5v8l-9 5-9-5V8z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 12l6 3-6 3-6-3z"></path>
            </svg>
            <span class="sidebar-nav-text">Bridge API Docs</span>
        </a>
        {{-- <a href="{{ route('security.audit') }}"
            class="sidebar-nav-link {{ request()->routeIs('security.audit') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 2l7 4v6c0 5-3.58 8-7 9-3.42-1-7-4-7-9V6z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 12v.01"></path>
            </svg>
            <span class="sidebar-nav-text">Audit Log</span>
        </a> --}}

        {{-- <div class="sidebar-section-title">ADMINISTRASI</div>
        <a href="#" class="sidebar-nav-link">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span class="sidebar-nav-text">Klaim BPJS</span>
        </a>
        <a href="#" class="sidebar-nav-link">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span class="sidebar-nav-text">Pelaporan</span>
        </a> --}}
        <div class="sidebar-section-title">MANAJEMEN SDM</div>
        <a href="{{ route('staff.index') }}" class="sidebar-nav-link {{ request()->routeIs('staff.index') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
            <span class="sidebar-nav-text">Staff</span>
        </a>
        <a href="{{ route('payroll.manager') }}" class="sidebar-nav-link {{ request()->routeIs('payroll.manager') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 6h6M9 10h6M9 14h6M9 18h6"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h2v16H4z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 4h2v16h-2z"></path>
            </svg>
            <span class="sidebar-nav-text">Payroll Medis</span>
        </a>
        <a href="{{ route('shifts.index') }}" class="sidebar-nav-link {{ request()->routeIs('shifts.index') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="sidebar-nav-text">Jadwal Shift</span>
        </a>
        <div class="sidebar-section-title">MANAJEMEN FASILITAS</div>
        <a href="{{ route('rooms.index') }}" class="sidebar-nav-link {{ request()->routeIs('rooms.index') ? 'active' : '' }}">
            <svg class="sidebar-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="sidebar-nav-text">Kamar & Zona</span>
        </a>
    </nav>
</aside>
