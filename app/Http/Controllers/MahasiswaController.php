<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Database\QueryException;


class MahasiswaController extends Controller
{
    public function index(): View {
        $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function create(): View {
        return view('mahasiswa.create');
    }
    
    public function store(Request $request) {
        $request->validate([
            'nim'=>'required|unique:mahasiswa,nim|min:4',
            'nama'=>'required',
            'prodi'=>'required'
        ]);
        Mahasiswa::create($request->only('nim','nama','prodi'));
        return redirect('/mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan (session).');
    }

    public function edit(Mahasiswa $mahasiswa): View
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa) {
        $request->validate([
            'nim'=>'required|min:4|unique:mahasiswa,nim,'.$mahasiswa->id,
            'nama'=>'required', 
            'prodi'=>'required' ]);
            $mahasiswa->update($request->only('nim','nama','prodi'));
            return redirect('/mahasiswa')->with('success','Mahasiswa diperbarui');
        }
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect('/mahasiswa')->with('success', 'Mahasiswa berhasil dihapus (session).');
    }   
}
