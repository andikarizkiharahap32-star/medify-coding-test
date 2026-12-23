<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KategoriItemsController extends Controller
{
    public function index()
    {
        return view('kategori_items.index.index');
    }

    public function search(Request $request)
    {
        $query = KategoriItem::query();

        if ($request->filled('kode')) {
            $query->where('kode', 'LIKE', '%' . $request->kode . '%');
        }

        if ($request->filled('nama')) {
            $query->where('nama', 'LIKE', '%' . $request->nama . '%');
        }

        $data = $query->select('id', 'kode', 'nama')->orderBy('id')->get();

        return response()->json([
            'status' => 200,
            'data' => $data
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = new KategoriItem();
        } else {
            $item = KategoriItem::findOrFail($id);
        }

        return view('kategori_items.form.index', [
            'item' => $item,
            'method' => $method,
        ]);
    }

    public function singleView($id)
    {
        $data = KategoriItem::with('masterItems')->findOrFail($id);

        return view('kategori_items.single.index', [
            'data' => $data,
        ]);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $uniqueRule = $method == 'new'
            ? 'required|string|max:50|unique:kategori_items,kode'
            : 'required|string|max:50|unique:kategori_items,kode,' . $id;

        $request->validate([
            'kode' => $uniqueRule,
            'nama' => 'required|string|max:255',
        ]);

        $kategori = $method == 'new' ? new KategoriItem() : KategoriItem::findOrFail($id);
        $kategori->kode = $request->kode;
        $kategori->nama = $request->nama;
        $kategori->save();

        $msg = $method == 'new'
            ? 'Kategori "' . $kategori->nama . '" (' . $kategori->kode . ') berhasil ditambahkan.'
            : 'Kategori "' . $kategori->nama . '" (' . $kategori->kode . ') berhasil diperbarui.';

        return redirect('kategori-items')->with('success', $msg);
    }

    public function delete($id)
    {
        $kategori = KategoriItem::findOrFail($id);
        $nama = $kategori->nama;
        $kategori->masterItems()->detach();
        $kategori->delete();

        return redirect('kategori-items')->with('success', 'Kategori "' . $nama . '" berhasil dihapus.');
    }

    public function exportPdf($id)
    {
        $kategori = KategoriItem::with('masterItems')->findOrFail($id);
        $printedAt = Carbon::now()->format('d-m-Y H:i:s');

        $pdf = Pdf::loadView('kategori_items.pdf.single', [
            'kategori' => $kategori,
            'printedAt' => $printedAt,
        ])->setPaper('a4', 'portrait');

        $filename = 'kategori-' . preg_replace('/[^A-Za-z0-9_-]/', '_', $kategori->kode) . '-' . Carbon::now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }
}
