@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Bantuan</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('bantuan') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="korban_id" class="form-label fw-bold">Korban Bantuan</label>
                    <select name="korban_id" class="form-control" required>
                    <option value="">-- Pilih Korban --</option>
                    @foreach ($korban as $l)
                        <option value="{{ $l->id }}">
                            {{ $l->nama_korban }} - {{ $l->nik }}
                        </option>
                    @endforeach
                </select>
                </div>
                <div class="mb-3">
                    <label for="jenis_bantuan" class="form-label fw-bold">Jenis Bantuan</label>
                    <input type="text" class="form-control" name="jenis_bantuan" id="jenis_bantuan" required>
                </div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label fw-bold">Jumlah</label>
                    <input type="text" class="form-control" name="jumlah" id="jumlah" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal_diterima" class="form-label fw-bold">Tanggal di Terima</label>
                    <input type="date" class="form-control" name="tanggal_diterima" id="tanggal_diterima" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
@endsection