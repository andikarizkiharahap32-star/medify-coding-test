<div id="filter-container" class="mb-3">
    <h4>Filter</h4>
    <div class="row g-2">
        <div class="col-md-6">
            <div class="form-group">
                <label>Kode</label>
                <input type="text" class="form-control filter-input" id="filter-kode" placeholder="cth: KAT-001">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control filter-input" id="filter-nama" placeholder="Cari nama kategori...">
            </div>
        </div>
    </div>
    <div id="filter-error" class="alert alert-warning py-1 px-2 mt-2 mb-0 small" style="display: none;"></div>
    <div class="mt-2 d-flex align-items-center gap-2">
        <button type="button" class="btn btn-primary btn-get-data">Filter</button>
        <button type="button" class="btn btn-outline-secondary btn-reset-filter">Reset</button>
        <span id="loading-filter" class="text-muted small" style="display: none;">Memuat data...</span>
    </div>
</div>
