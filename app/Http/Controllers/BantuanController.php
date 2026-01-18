<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use App\Models\Korban;
use Illuminate\Http\Request;

class BantuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = Bantuan::with('korban')->get();
        return view('bantuan.index', compact('rows'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $korban = Korban::all();
        return view('bantuan.create', compact('korban'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'korban_id' => 'required',
        'jenis_bantuan' => 'required',
        'jumlah' => 'required',
        'tanggal_diterima' => 'required',
        'korban_id' => 'required|exists:tb_korban_gempa,id',
    ]);

        Bantuan::create($request->all());
        
        return redirect('/bantuan');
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
        $row = Bantuan::findOrFail($id);
        $korban = Korban::all();

        return view('bantuan.edit', compact('row', 'korban'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
        $request->validate([
            'korban_id' => 'required',
            'jenis_bantuan' => 'required',
            'jumlah' => 'required',
            'tanggal_diterima' => 'required',
            'korban_id' => 'required|exists:tb_korban_gempa,id',
            ]);

        Bantuan::findOrFail($id)->update($request->all());

        return redirect('/bantuan');
    }

    public function korban()
    {
        return $this->belongsTo(Korban::class, 'korban_id');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Bantuan::findOrFail($id);
        $row->delete();

        return redirect('/bantuan');
    }
}
