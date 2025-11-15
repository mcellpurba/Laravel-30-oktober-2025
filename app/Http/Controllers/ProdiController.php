<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Database\QueryException;

class ProdiController extends Controller
{
     public function index(): View {
        $prodi = Prodi::with('fakultas')->get();
    return view('prodi.index', compact('prodi'));
    }

    public function create(): View {
        return view('prodi.create');
    }
    
    public function store(Request $request) {
         Prodi::create([
        'nama_prodi' => $request->nama_prodi,
        'fakultasid' => $request->fakultasid
    ]);

    return redirect()->route('prodi.index');
    }

    public function edit($id)
    {
        $prodi = Prodi::findOrFail($id);
        return view('prodi.edit', compact('prodi'));
    }
    
    public function update(Request $request, $id)
    {
        $prodi = Prodi::findOrFail($id);
        $prodi->update($request->all());
       return redirect('/prodi')->with('success','prodi diperbarui');
    }
    
    public function destroy(Prodi $prodi, $id)
    {
       $prodi = Prodi::findOrFail($id);
       $prodi->delete();
       return redirect('/prodi')->with('success','prodi dihapus');
    }   
}
