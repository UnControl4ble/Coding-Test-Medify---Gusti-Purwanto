<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('kategori.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $query = Kategori::query();

        if ($kode != '') {
            $query->where('kode', 'LIKE', '%' . $kode . '%');
        }
        if ($nama != '') {
            $query->where('nama', 'LIKE', '%' . $nama . '%');
        }

        $data_search = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }
    public function singleView($id)
    {
        $data['kategori'] = Kategori::with('masterItems')->findOrFail($id);

        return view('kategori.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $kategori = new Kategori;
        } else {
            $kategori = Kategori::findOrFail($id);
        }

        $kategori->kode = $request->kode;
        $kategori->nama = $request->nama;
        $kategori->save();

        return redirect('kategori')->with('success', 'Data Kategori berhasil disimpan!');
    }
    public function delete($id)
    {
        Kategori::findOrFail($id)->delete();
        return redirect('kategori')->with('success', 'Data Kategori berhasil dihapus!');
    }

    public function downloadPdf($id)
    {
        $kategori = Kategori::with('masterItems')->findOrFail($id);
        $pdf = Pdf::loadView('kategori.pdf.single', compact('kategori'));

        return $pdf->download('Kategori_' . $kategori->kode . '.pdf');
    }
}
