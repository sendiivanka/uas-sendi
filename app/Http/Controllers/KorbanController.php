<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\Korban;

use Illuminate\Http\Request;

class KorbanController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $rows = Korban::with('lokasi')->get();
        return view('korban.index', compact('rows'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lokasi = Lokasi::all();
        return view('korban.create', compact('lokasi'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'lokasi_id' => 'required',
        'nama_korban' => 'required',
        'nik' => 'required',
        'umur' => 'required',
        'jenis_kelamin' => 'required',
        'alamat' => 'required',
        'kondisi' => 'required',
        'lokasi_id' => 'required|exists:tb_lokasi_gempa,id',
    ]);

        Korban::create($request->all());
        
        return redirect('/korban');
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
    public function edit($id)
    {
        $row = Korban::findOrFail($id);
        $lokasi = Lokasi::all();

        return view('korban.edit', compact('row', 'lokasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
        $request->validate([
            'lokasi_id' => 'required',
            'nama_korban' => 'required',
            'nik' => 'required',
            'umur' => 'required',
            'jenis_kelamin' => 'required',
            'alamat' => 'required',
            'kondisi' => 'required',
            'lokasi_id' => 'required|exists:tb_lokasi_gempa,id',
        ]);

        Korban::findOrFail($id)->update($request->all());

        return redirect('/korban');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function bantuan()
    {
        return $this->hasMany(Bantuan::class, 'korban_id');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Korban::findOrFail($id);
        $row->delete();

        return redirect('/korban');
    }
}
