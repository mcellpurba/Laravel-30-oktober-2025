<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class FakultasController extends Controller
{
   public function index(): View {
        $fakultas = Fakultas::with('prodi')->get();
    return view('fakultas.index', compact('fakultas'));
    }

    public function create(): View {
         $fakultas = Fakultas::all();
    return view('prodi.create', compact('fakultas'));
    }
    
    public function store(Request $request) {
        $request->validate([
            'nama_fakultas'=>'required',
            'alamat_fakultas'=>'required',
            'no_telp_fakultas'=>'required'
        ]);
        Fakultas::create($request->only('nama_fakultas','alamat_fakultas','no_telp_fakultas'));
        return redirect('/fakultas')->with('success', 'Fakultas berhasil ditambahkan (session).');
    }

    public function edit($id)
    {
        $fakultas = Fakultas::findOrFail($id);
        return view('fakultas.edit', compact('fakultas'));
    }
    
    public function update(Request $request, $id)
    {
        $fakultas = Fakultas::findOrFail($id);
        $fakultas->update($request->all());
       return redirect('/fakultas')->with('success','fakultas diperbarui');
    }
    
    public function destroy(Fakultas $fakultas, $id)
    {
       $fakultas = Fakultas::findOrFail($id);
       $fakultas->delete();
       return redirect('/fakultas')->with('success','fakultas dihapus');
    }
}
