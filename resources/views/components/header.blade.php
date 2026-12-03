<style>
    .header-publik {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        min-height: 70px;
        z-index: 1030;
    }

    .brand-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.35);
        transition: transform 0.2s ease;
    }

    .brand-link:hover .brand-icon-box {
        transform: scale(1.05);
    }

    /* Navigasi Tengah */
    .nav-pill-group {
        background-color: #f8fafc;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 999px;
        padding: 0.28rem;
    }

    .nav-item-publik {
        font-size: 0.83rem;
        font-weight: 600;
        color: #64748b;
        text-decoration: none;
        padding: 0.44rem 1.1rem;
        border-radius: 999px;
        transition: all 0.18s ease;
        white-space: nowrap;
    }

    .nav-item-publik:hover {
        color: #0f172a;
        background-color: rgba(15, 23, 42, 0.04);
    }

    .nav-item-publik.is-aktif {
        background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%);
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 4px 12px -2px rgba(29, 78, 216, 0.32);
    }

    /* Lencana Status Pelayanan */
    .status-layanan-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.36rem 0.85rem;
        border-radius: 999px;
        background-color: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-layanan-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #10b981;
        display: inline-block;
        animation: pulse-buka 2s infinite;
    }

    @keyframes pulse-buka {
        0% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.55);
        }
        70% {
            box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    /* Tombol Notifikasi */
    .btn-notifikasi {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(15, 23, 42, 0.09);
        background-color: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: all 0.18s ease;
    }

    .btn-notifikasi:hover {
        background-color: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
        transform: translateY(-1px);
    }

    .btn-notifikasi .titik-notif {
        position: absolute;
        top: 8px;
        right: 9px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #ef4444;
        border: 1.5px solid #ffffff;
    }

    /* Strip Navigasi Mobile */
    .mobile-subnav {
        background-color: rgba(255, 255, 255, 0.95);
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        scrollbar-width: none;
    }

    .mobile-subnav::-webkit-scrollbar {
        display: none;
    }
</style>

<header class="header-publik sticky-top">
    <div class="container d-flex align-items-center justify-content-between gap-3 py-2.5" style="max-width: 80rem; min-height: 70px;">
        {{-- Logo / Brand --}}
        <a href="{{ route('beranda') }}" class="brand-link d-inline-flex align-items-center gap-3 text-decoration-none">
            <span class="brand-icon-box">
                <i data-lucide="layout-dashboard" style="width: 18px; height: 18px;"></i>
            </span>
            <div class="lh-sm d-none d-sm-block">
                <div class="fw-bold text-dark" style="font-size: 0.94rem; letter-spacing: -0.01em;">Sistem Antrian</div>
                <div style="font-size: 0.7rem; color: #94a3b8;">Layanan Publik Terpadu</div>
            </div>
        </a>

        {{-- Navigasi Desktop --}}
        <nav class="nav-pill-group d-none d-md-flex align-items-center gap-1">
            @foreach ([['beranda', 'Beranda'], ['layanan', 'Layanan'], ['panduan', 'Panduan antrean']] as [$rute, $label])
                <a href="{{ route($rute) }}"
                   class="nav-item-publik {{ request()->routeIs($rute) ? 'is-aktif' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        {{-- Status & Notifikasi Kanan --}}
        <div class="d-flex align-items-center gap-2 gap-sm-3">
            <span class="status-layanan-pill d-none d-sm-inline-flex">
                <span class="status-layanan-dot" aria-hidden="true"></span>
                <span>Pelayanan dibuka</span>
            </span>

            <button type="button" aria-label="Notifikasi" class="btn-notifikasi">
                <i data-lucide="bell" style="width: 17px; height: 17px;"></i>
                <span class="titik-notif" aria-hidden="true"></span>
            </button>
        </div>
    </div>

    {{-- Navigasi Mobile (< md) --}}
    <nav class="mobile-subnav d-flex d-md-none align-items-center justify-content-center gap-1.5 px-3 py-2 overflow-x-auto" style="gap: 0.4rem;">
        @foreach ([['beranda', 'Beranda'], ['layanan', 'Layanan'], ['panduan', 'Panduan antrean']] as [$rute, $label])
            <a href="{{ route($rute) }}"
               class="nav-item-publik py-1.5 px-3 {{ request()->routeIs($rute) ? 'is-aktif' : '' }}"
               style="font-size: 0.78rem;">
                {{ $label }}
            </a>
        @endforeach
    </nav>
</header>