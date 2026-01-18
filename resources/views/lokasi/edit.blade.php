@extends('layouts.dashboard')

@section('content')
    <h2>Edit Lokasi Gempa</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('lokasi/' . $row->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama_lokasi" class="form-label fw-bold">Nama Lokasi</label>
                    <input type="text" class="form-control" name="nama_lokasi" id="nama_lokasi" value="{{ $row->nama_lokasi}}">
                </div>
                <div class="mb-3">
                    <label for="desa" class="form-label fw-bold">Desa</label>
                    <input type="text" class="form-control" name="desa" id="desa" value="{{ $row->desa}}">
                </div>
                <div class="mb-3">
                    <label for="kecamatan" class="form-label fw-bold">Kecamatan</label>
                    <input type="text" class="form-control" name="kecamatan" id="kecamatan" value="{{ $row->kecamatan}}">
                </div>
                <div class="mb-3">
                    <label for="tanggal_gempa" class="form-label fw-bold">Tanggal Gempa</label>
                    <input type="date" class="form-control" name="tanggal_gempa" id="tanggal_gempa" value="{{ $row->tanggal_gempa}}">
                </div>
                <div class="mb-3">
                    <label for="Magnitudo" class="form-label fw-bold">Magnitudo</label>
                    <input type="text" class="form-control" name="Magnitudo" id="Magnitudo" value="{{ $row->Magnitudo}}">
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
            
        </div>
    </div>
@endsection