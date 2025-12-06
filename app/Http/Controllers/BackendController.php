<?php

namespace App\Http\Controllers;

use App\Models\DataPlant;
use Illuminate\Http\Request;

class BackendController extends Controller
{
    // konfigurasi inputan gambar pada CKEDITOR5
    public function upload(Request $request){
        if ($request->hasFile('upload')){
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')-> getClientOriginalExtension();
            $fileName = $fileName . '_' . time(). '.' . $extension;

            $request->file('upload')->move('image/media',$fileName);

            $url = asset('image/media/'.$fileName);
            return response()->json(['fileName' => $fileName, 'uploaded'=>1, 'url' => $url]);
        }
    }

    // Konfigurasi inpuan form
    public function form(Request $request)
    {
        $data = new DataPlant();

        $data->penulis=$request->penulis;
        $data->emailpenulis=$request->emailpenulis;
        $data->kontakpenulis=$request->kontakpenulis;
        $data->namatanaman=$request->namatanaman;
        $data->namalatin=$request->namalatin;
        $data->klasifikasi=$request->klasifikasi;
        $data->kategori=$request->kategori;
        $data->habitat=$request->habitat;
        $data->lokasi=$request->lokasi;
        $data->description=$request->description;

        $tgl = date('d-m-Y');

        $image1 = $request->file('gambar');
        $imagename = $tgl .'_gambar_' . $request->namatanaman . '.' . $image1->getClientOriginalExtension();
        $request->gambar->move('image/GambarTanaman', $imagename);
        $data->gambar = $imagename;

        $data->save();
        return redirect('/plant');
    }
}
