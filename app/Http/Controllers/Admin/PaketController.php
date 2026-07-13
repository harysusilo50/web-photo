<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class PaketController extends Controller
{
    public function index()
    {
        $data = Paket::all();
        return view('pages.admin.paket.index', compact('data'));
    }

    public function create()
    {
        return view('pages.admin.paket.create');
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $paket = new Paket();
            $paket->nama = $request->nama;
            $paket->harga = $request->harga;
            $paket->deskripsi = $request->deskripsi;

            if ($request->img) {
                $image_parts = explode(";base64,", $request->img);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $folderPath = storage_path('app/public/paket/');
                $image_name =  date('YmdHi') .  '_' . preg_replace('/\s+/', '_', $request->nama)  . '.' . $image_type;
                $file = $folderPath . '' . $image_name;
                file_put_contents($file, $image_base64);
                $paket->img = $image_name;
            }

            $paket->save();
            DB::commit();

            Alert::success('Success', 'Berhasil menambahkan data!');
            return redirect()->route('admin.paket.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error('Failed', $th->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $data = Paket::findOrFail($id);
        return view('pages.admin.paket.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $paket = Paket::findOrFail($id);
            $paket->nama = $request->nama;
            $paket->harga = $request->harga;
            $paket->deskripsi = $request->deskripsi;

             if ($request->img) {
                Storage::disk('public')->delete('paket/' . $paket->img);
                $image_parts = explode(";base64,", $request->img);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);

                $folderPath = storage_path('app/public/paket/');
                $image_name =  date('YmdHi') .  '_' . preg_replace('/\s+/', '_', $request->nama)  . '.' . $image_type;
                $file = $folderPath . '' . $image_name;
                file_put_contents($file, $image_base64);
                $paket->img = $image_name;
            }

            $paket->save();
            DB::commit();

            Alert::success('Success', 'Berhasil mengubah data!');
            return redirect()->route('admin.paket.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error('Failed', $th->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $paket = Paket::findOrFail($id);
            Storage::disk('public')->delete('paket/' . $paket->img);
            $paket->delete();
            DB::commit();
            Alert::success('Success', 'Berhasil menghapus data!');
            return redirect()->route('admin.paket.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            Alert::error('Failed', $th->getMessage());
            return redirect()->back();
        }
    }
}
