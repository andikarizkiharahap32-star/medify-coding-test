<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use App\Models\MasterItem;
use App\Services\SimpleXlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterItemsController extends Controller
{
    public function index()
    {
        $kategoris = KategoriItem::orderBy('nama')->get();
        return view('master_items.index.index', compact('kategoris'));
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::with('kategoriItems');

        if ($request->filled('kode')) {
            $data_search->where('kode', $kode);
        }

        if ($request->filled('nama')) {
            $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        }

        if ($request->filled('hargamin')) {
            $data_search->where('harga_beli', '>=', (int) $hargamin);
        }

        if ($request->filled('hargamax')) {
            $data_search->where('harga_beli', '<=', (int) $hargamax);
        }

        if ($request->filled('kategori_id')) {
            $kategoriId = (int) $request->kategori_id;
            $data_search->whereHas('kategoriItems', function ($query) use ($kategoriId) {
                $query->where('kategori_items.id', $kategoriId);
            });
        }

        $items = $data_search
            ->select('id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto')
            ->orderBy('id')
            ->get();

        $formatted = $items->map(function ($item) {
            return [
                'kode' => $item->kode,
                'foto_url' => $item->foto ? asset('storage/' . $item->foto) : null,
                'nama' => $item->nama,
                'jenis' => $item->jenis,
                'kategori' => $item->kategoriItems->pluck('nama')->implode(', '),
                'harga_beli' => $item->harga_beli,
                'laba' => $item->laba,
                'supplier' => $item->supplier,
            ];
        });

        return response()->json([
            'status' => 200,
            'data' => $formatted
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = new MasterItem();
            $selectedKategoriIds = [];
        } else {
            $item = MasterItem::with('kategoriItems')->findOrFail($id);
            $selectedKategoriIds = $item->kategoriItems->pluck('id')->toArray();
        }

        $data['item'] = $item;
        $data['method'] = $method;
        $data['kategoris'] = KategoriItem::orderBy('nama')->get();
        $data['selectedKategoriIds'] = $selectedKategoriIds;

        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('kategoriItems')->where('kode', $kode)->firstOrFail();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga_beli' => 'required|integer|min:0',
            'laba' => 'required|integer|min:0',
            'supplier' => 'required|string|max:100',
            'jenis' => 'required|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'kategori_ids' => 'nullable|array',
            'kategori_ids.*' => 'integer|exists:kategori_items,id',
        ]);

        if ($method == 'new') {
            $data_item = new MasterItem;
            $nextId = (MasterItem::withTrashed()->max('id') ?? 0) + 1;
            $kode = str_pad($nextId, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }

        if ($request->hasFile('foto')) {
            if (!empty($data_item->foto) && Storage::disk('public')->exists($data_item->foto)) {
                Storage::disk('public')->delete($data_item->foto);
            }
            $data_item->foto = $request->file('foto')->store('master_items', 'public');
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
        $data_item->save();

        $data_item->kategoriItems()->sync($request->input('kategori_ids', []));

        $msg = $method == 'new'
            ? 'Master Item "' . $data_item->nama . '" (' . $data_item->kode . ') berhasil ditambahkan.'
            : 'Master Item "' . $data_item->nama . '" (' . $data_item->kode . ') berhasil diperbarui.';

        return redirect('master-items')->with('success', $msg);
    }

    public function delete($id)
    {
        $item = MasterItem::findOrFail($id);
        $nama = $item->nama;
        $item->kategoriItems()->detach();
        $item->delete();
        return redirect('master-items')->with('success', 'Master Item "' . $nama . '" berhasil dihapus.');
    }

    public function exportExcel()
    {
        $items = MasterItem::with('kategoriItems')->orderBy('id')->get();

        $headers = [
            'No',
            'Nama kategori',
            'Nama items',
            'Nama supplier',
            'Harga',
            'Laba',
            'Harga jual',
        ];

        $rows = [];
        foreach ($items as $idx => $item) {
            $hargaJual = (int) round($item->harga_beli + ($item->harga_beli * $item->laba / 100));
            $kategoriNames = $item->kategoriItems->pluck('nama')->implode(', ');

            $rows[] = [
                $idx + 1,
                $kategoriNames !== '' ? $kategoriNames : '-',
                $item->nama,
                $item->supplier,
                (int) $item->harga_beli,
                (int) $item->laba,
                $hargaJual,
            ];
        }

        $binary = SimpleXlsxExporter::generate($headers, $rows);
        $filename = 'master-items-' . Carbon::now()->format('Ymd_His') . '.xlsx';

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach ($data as $item) {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        $random = rand(0, 4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];
        $random = rand(0, 4);
        return $array[$random];
    }
}
