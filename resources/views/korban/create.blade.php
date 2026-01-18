@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Korban Gempa</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('korban') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="lokasi_id" class="form-label fw-bold">Lokasi Gempa</label>
                    <select name="lokasi_id" class="form-control" required>
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach ($lokasi as $l)
                        <option value="{{ $l->id }}">
                            {{ $l->nama_lokasi }} - {{ $l->desa }}
                        </option>
                    @endforeach
                </select>
                </div>
                <div class="mb-3">
                    <label for="nama_korban" class="form-label fw-bold">Nama Korban</label>
                    <input type="text" class="form-control" name="nama_korban" id="nama_korban" required>
                </div>
                <div class="mb-3">
                    <label for="nik" class="form-label fw-bold">NIK</label>
                    <input type="text" class="form-control" name="nik" id="nik" required>
                </div>
                <div class="mb-3">
                    <label for="umur" class="form-label fw-bold">Umur</label>
                    <input type="text" class="form-control" name="umur" id="umur" required>
                </div>
                <div class="mb-3">
                    <label for="jenis_kelamin" class="form-label fw-bold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L">Laki-Laki</option>
                        <option value="P">Perempuan</option>
                        </select>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label fw-bold">Alamat</label>
                    <input type="text" class="form-control" name="alamat" id="alamat" required>
                </div>
                <div class="mb-3">
                    <label for="kondisi" class="form-label fw-bold">Kondisi</label>
                    <select name="kondisi" id="kondisi" class="form-control" required>
                        <option value="">-- Pilih Kondisi --</option>
                        <option value="Selamat">Selamat</option>
                        <option value="Luka">Luka</option>
                        <option value="Meninggal">Meninggal</option>
                        </select>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
@endsection