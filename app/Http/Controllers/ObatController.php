<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\JenisObat;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Obat::with('jenis')->paginate(10);
        // $data = Obat::with('jenis')->get();
        return view('obat.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenis = JenisObat::all();
        return view('obat.create', compact('jenis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
    'nama_obat' => 'required|unique:obats,nama_obat',
    'stok' => 'required|integer',
    'harga_beli' => 'required',
    'harga_jual' => 'required',
    'tanggal_kadaluarsa' => 'required|date'
]);


        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('obat', 'public');
        }

        Obat::create($data);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */public function show(string $id)
{
    $data = Obat::with('jenis')->findOrFail($id);
    return view('obat.show', compact('data'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Obat::findOrFail($id);
        $jenis = JenisObat::all();

        return view('obat.edit', compact('data', 'jenis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Obat::findOrFail($id);

        $validated = $request->validate([
            'nama_obat'          => 'required|unique:obats,nama_obat,' . $id,
            'jenis_id'           => 'required|exists:jenis_obats,id',
            'stok'               => 'required|integer',
            'harga_beli'         => 'required|numeric',      
            'harga_jual'         => 'required|numeric',
            'tanggal_kadaluarsa' => 'required|date',
            'informasi_pemakaian'          => 'nullable|string',
            'efek_samping'       => 'nullable|string',
            
        ]);

        $data->update($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Obat::destroy($id);
        return redirect()->route('obat.index')->with('success', 'Data berhasil dihapus');
    }
}
