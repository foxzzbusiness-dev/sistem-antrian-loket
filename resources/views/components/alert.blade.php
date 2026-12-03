@if (session('sukses'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-3 rounded-4 border-0 px-4 py-3 mb-4"
         role="alert"
         style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important; box-shadow: 0 8px 20px -6px rgba(16, 185, 129, 0.16); font-size: 0.86rem;">
        <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
              style="width: 32px; height: 32px; background-color: #d1fae5; color: #059669;">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
        </span>
        <div class="flex-grow-1 lh-sm">
            <div class="fw-bold mb-0.5" style="font-size: 0.82rem;">Berhasil</div>
            <div>{{ session('sukses') }}</div>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('galat') || $errors->any())
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-3 rounded-4 border-0 px-4 py-3 mb-4"
         role="alert"
         style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important; box-shadow: 0 8px 20px -6px rgba(239, 68, 68, 0.16); font-size: 0.86rem;">
        <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
              style="width: 32px; height: 32px; background-color: #fee2e2; color: #dc2626;">
            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
        </span>
        <div class="flex-grow-1 lh-sm">
            <div class="fw-bold mb-0.5" style="font-size: 0.82rem;">Terjadi Kesalahan</div>
            <div>{{ session('galat') ?? $errors->first() }}</div>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif