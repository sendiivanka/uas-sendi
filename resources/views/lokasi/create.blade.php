@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Lokasi Gempa</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('lokasi') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama_lokasi" class="form-label fw-bold">Nama Lokasi</label>
                    <input type="text" class="form-control" name="nama_lokasi" id="nama_lokasi" required>
                </div>
                <div class="mb-3">
                    <label for="desa" class="form-label fw-bold">Desa</label>
                    <input type="text" class="form-control" name="desa" id="desa" required>
                </div>
                <div class="mb-3">
                    <label for="kecamatan" class="form-label fw-bold">Kecamatan</label>
                    <input type="text" class="form-control" name="kecamatan" id="kecamatan" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal_gempa" class="form-label fw-bold">Tanggal Gempa</label>
                    <input type="date" class="form-control" name="tanggal_gempa" id="tanggal_gempa" required>
                </div>
                <div class="mb-3">
                    <label for="Magnitudo" class="form-label fw-bold">Magnitudo</label>
                    <input type="text" class="form-control" name="Magnitudo" id="Magnitudo" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
@endsection