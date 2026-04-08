<?php

namespace App\Http\Controllers;

use App\Models\JenisObat;
use Illuminate\Http\Request;

class JenisObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = JenisObat::orderBy('nama_jenis', 'asc')->paginate(10);
        return view('jenis-obat.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jenis-obat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|unique:jenis_obats,nama_jenis'
        ]);

        JenisObat::create($request->all());

        return redirect()->route('jenis-obat.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
            $data = JenisObat::findOrFail($id);
            return view('jenis-obat.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_jenis' => 'required|unique:jenis_obats,nama_jenis,' . $id
        ]);
    
        $data = JenisObat::findOrFail($id);
        $data->update($request->all());
    
        return redirect()->route('jenis-obat.index')
            ->with('success', 'Data Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        JenisObat::destroy($id);
        return redirect()->route('jenis-obat.index')->with('success', 'Data Berhasil Dihapus');
    }
}
