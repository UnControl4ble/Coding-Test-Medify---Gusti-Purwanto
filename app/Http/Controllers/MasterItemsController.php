<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Exports\MasterItemsExport;
use Maatwebsite\Excel\Facades\Excel;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::with('kategoris');

        if (!empty($kode)) {
            $data_search->where('kode', $kode);
        }

        if (!empty($nama)) {
            $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        }
        if ($hargamin != '') {
            $data_search->where('harga_beli', '>=', $hargamin);
        }
        if ($hargamax != '') {
            $data_search->where('harga_beli', '<=', $hargamax);
        }
        $data_search = $data_search->select('id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto')
            ->orderBy('id', 'desc')
            ->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = new MasterItem();
            $item->setRelation('kategoris', collect([]));
        } else {
            $item = MasterItem::with('kategoris')->findOrFail($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        $data['kategoris'] = Kategori::all();
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('kategoris')->where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $data_item = new MasterItem;
            $max_id = MasterItem::max('id');
            $next_id = $max_id + 1;
            $kode = str_pad($next_id, 5, '0', STR_PAD_LEFT);
            $pesan = 'Data berhasil ditambahkan!';
            $warna = 'success';
        } else {
            $data_item = MasterItem::find($id);
            $kode = $data_item->kode;
            $pesan = 'Data berhasil diedit!';
            $warna = 'info';
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;

        if ($request->has('kategori_ids')) {
            $data_item->kategori = json_encode($request->kategori_ids);
        } else {
            $data_item->kategori = null;
        }

        if ($request->hasFile('foto')) {
            if ($method != 'new' && $data_item->foto && Storage::disk('public')->exists($data_item->foto)) {
                Storage::disk('public')->delete($data_item->foto);
            }
            $data_item->foto = $request->file('foto')->store('master_items', 'public');
        }

        $data_item->save();

        if ($request->has('kategori_ids')) {
            $data_item->kategoris()->sync($request->kategori_ids);
        } else {
            $data_item->kategoris()->detach();
        }

        return redirect('master-items')->with($warna, $pesan);
    }

    public function delete($id)
    {
        $item = MasterItem::find($id);

        if ($item->foto && Storage::disk('public')->exists($item->foto)) {
            Storage::disk('public')->delete($item->foto);
        }

        $item->delete();

        return redirect('master-items')->with('danger', 'Data berhasil dihapus!');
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
    public function downloadExcel()
    {
        return Excel::download(new MasterItemsExport, 'Master_Items.xlsx');
    }
}
