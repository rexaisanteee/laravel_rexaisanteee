<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RumahSakit;

class RumahSakitController extends Controller
{
    public function index() {
        $data = RumahSakit::all();
        return view('rumah_sakit.index', compact('data'));
    }

    public function store(Request $r) {
        RumahSakit::create($r->all());
        return back();
    }

    public function edit($id)
    {
        $rs = RumahSakit::findOrFail($id);
        return view('rumah_sakit.edit', compact('rs'));
    }

    public function update(Request $request, $id)
    {
        $rs = RumahSakit::findOrFail($id);
        $rs->update($request->all());

        return redirect('/rumah-sakit')->with('success','Data berhasil diupdate');
    }


    public function destroy($id) {
        RumahSakit::findOrFail($id)->delete();
        return response()->json(['success'=>true]);
    }
}
