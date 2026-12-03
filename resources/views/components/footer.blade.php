<style>
    .footer-sistem {
        border-top: 1px solid rgba(15, 23, 42, 0.08);
        background-color: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        font-size: 0.75rem;
        color: #64748b;
    }

    .status-koneksi-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.28rem 0.75rem;
        border-radius: 999px;
        background-color: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        font-size: 0.72rem;
        font-weight: 600;
    }

    .status-koneksi-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #10b981;
        display: inline-block;
        animation: pulse-koneksi 2s infinite;
    }

    @keyframes pulse-koneksi {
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
</style>

<footer class="footer-sistem mt-auto py-3">
    <div class="container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 text-center text-sm-start" style="max-width: 80rem;">
        <span>
            &copy; {{ date('Y') }} <strong class="text-dark fw-semibold">Sistem Antrian Loket</strong>. Mal Pelayanan Publik Kota Bandung.
        </span>

        <span class="status-koneksi-pill">
            <span class="status-koneksi-dot" aria-hidden="true"></span>
            <span>Sistem terhubung</span>
        </span>
    </div>
</footer>