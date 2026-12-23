<form method="POST" id="kategori-item-form">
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

    <div class="form-group mb-2">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" name="kode" required value="{{ old('kode', $item->kode ?? '') }}">
    </div>

    <div class="form-group mb-2">
        <label>Nama Kategori</label>
        <input type="text" class="form-control" name="nama" required value="{{ old('nama', $item->nama ?? '') }}">
    </div>

    <div class="mt-3 d-flex gap-2">
        <button type="submit" id="btn-submit-kategori" class="btn btn-primary">Simpan</button>
        <a href="{{ url('kategori-items') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>

<script>
    (function() {
        var form = document.getElementById('kategori-item-form');
        var btn = document.getElementById('btn-submit-kategori');
        if (form && btn) {
            form.addEventListener('submit', function() {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
            });
        }
    })();
</script>
