<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required',
            'alamat' => 'required',
            'no_telepon' => 'required',
            'rumah_sakit_id' => 'required|exists:rumah_sakits,id'
        ]);

        Pasien::create([
            'nama_pasien' => $request->nama_pasien,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
            'rumah_sakit_id' => $request->rumah_sakit_id
        ]);

        return redirect('/pasien')->with('success', 'Pasien berhasil ditambahkan');
}

    public function index() {
        $data = Pasien::with('rumahSakit')->get();
        $rumahSakit = RumahSakit::all();
        return view('pasien.index', compact('data', 'rumahSakit'));
    }

    public function filter(Request $r) {
        return Pasien::where('rumah_sakit_id',$r->id)
            ->with('rumahSakit')->get();
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return response()->json([
            'success' => true
        ]);
    }

    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);
        $rumahSakit = RumahSakit::all();

        return view('pasien.edit', compact('pasien','rumahSakit'));
    }

    public function update(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);
        $pasien->update($request->all());

        return redirect('/pasien')->with('success','Data pasien diupdate');
    }

}