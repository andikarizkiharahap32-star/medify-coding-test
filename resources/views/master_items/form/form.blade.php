<form method="POST" enctype="multipart/form-data" id="master-item-form">
    @csrf
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if($method == 'edit')
    <div class="form-group mb-2">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group mb-2">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required value="{{ old('nama', $item->nama ?? '') }}">
    </div>

    <div class="form-group mb-2">
        <label>Harga Beli (Rp)</label>
        <input type="number" min="0" class="form-control" id="input-harga-beli" name="harga_beli" required value="{{ old('harga_beli', $item->harga_beli ?? '') }}">
    </div>

    <div class="form-group mb-2">
        <label>Laba (dalam persen %)</label>
        <input type="number" min="0" class="form-control" id="input-laba" name="laba" required value="{{ old('laba', $item->laba ?? '') }}">
    </div>

    <div class="alert alert-light border py-2 px-3 mb-2 d-flex justify-content-between align-items-center">
        <span class="text-muted small">Estimasi Harga Jual (Otomatis):</span>
        <strong id="preview-harga-jual" class="text-primary">Rp 0</strong>
    </div>

    @php $selected = old('supplier', $item->supplier ?? ''); @endphp
    <div class="form-group mb-2">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <option @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
    </div>

    @php $selected = old('jenis', $item->jenis ?? ''); @endphp
    <div class="form-group mb-2">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif>Obat</option>
            <option @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option @if($selected == 'Matkes') selected @endif>Matkes</option>
            <option @if($selected == 'Umum') selected @endif>Umum</option>
            <option @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
    </div>

    <div class="form-group mb-2">
        <label>Kategori</label>
        <div class="border rounded p-2">
            @php $chosenIds = old('kategori_ids', $selectedKategoriIds ?? []); @endphp
            @forelse($kategoris ?? [] as $kategori)
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="kategori_ids[]"
                    value="{{ $kategori->id }}"
                    id="kategori_{{ $kategori->id }}"
                    @if(in_array($kategori->id, $chosenIds)) checked @endif
                >
                <label class="form-check-label" for="kategori_{{ $kategori->id }}">
                    {{ $kategori->kode }} - {{ $kategori->nama }}
                </label>
            </div>
            @empty
            <small class="text-muted">Belum ada kategori. Silakan tambah di menu Kategori Items.</small>
            @endforelse
        </div>
    </div>

    <div class="form-group mb-2">
        <label>Foto <small class="text-muted">(opsional, JPG/PNG/WEBP, maks 2MB)</small></label>
        <input type="file" class="form-control" id="input-foto" name="foto" accept="image/*">
        <div class="mt-2" id="foto-preview-wrapper" style="{{ empty($item->foto) ? 'display:none;' : '' }}">
            <img id="foto-preview" src="{{ !empty($item->foto) ? asset('storage/' . $item->foto) : '' }}" alt="Foto Item" style="max-width: 160px; max-height: 160px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6;">
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <button type="submit" id="btn-submit-form" class="btn btn-primary">Simpan</button>
        <a href="{{ url('master-items') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

<script>
    (function() {
        var hargaInput = document.getElementById('input-harga-beli');
        var labaInput = document.getElementById('input-laba');
        var previewHarga = document.getElementById('preview-harga-jual');
        var fotoInput = document.getElementById('input-foto');
        var fotoPreview = document.getElementById('foto-preview');
        var fotoWrapper = document.getElementById('foto-preview-wrapper');
        var form = document.getElementById('master-item-form');
        var submitBtn = document.getElementById('btn-submit-form');

        function updateHargaJual() {
            var beli = parseFloat(hargaInput.value) || 0;
            var laba = parseFloat(labaInput.value) || 0;
            var jual = Math.round(beli + (beli * laba / 100));
            previewHarga.textContent = 'Rp ' + jual.toLocaleString('id-ID');
        }

        if (hargaInput && labaInput) {
            hargaInput.addEventListener('input', updateHargaJual);
            labaInput.addEventListener('input', updateHargaJual);
            updateHargaJual();
        }

        if (fotoInput) {
            fotoInput.addEventListener('change', function(e) {
                var file = e.target.files && e.target.files[0];
                if (!file) return;
                var reader = new FileReader();
                reader.onload = function(ev) {
                    fotoPreview.src = ev.target.result;
                    fotoWrapper.style.display = 'block';
                };
                reader.readAsDataURL(file);
            });
        }

        if (form && submitBtn) {
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Menyimpan...';
            });
        }
    })();
</script>
