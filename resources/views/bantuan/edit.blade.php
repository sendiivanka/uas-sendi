@extends('layouts.dashboard')

@section('content')
    <h2>Edit Bantuan</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ url('bantuan/' . $row->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="korban_id" class="form-label fw-bold">Korban Banjir</label>
                    <select name="korban_id" id="korban_id" class="form-control" required>
                        <option value="">-- Pilih Korban Banjir --</option>
                        @foreach ($korban as $l)
                            <option value="{{ $l->id }}"
                                {{ $row->korban_id == $l->id ? 'selected' : '' }}>
                                {{ $l->nama_korban }} - {{ $l->nik }} ({{ $l->umur }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="jenis_bantuan" class="form-label fw-bold">Jenis Bantuan</label>
                    <input type="text" class="form-control" name="jenis_bantuan" id=jenis_bantuan" value="{{ $row->jenis_bantuan}}">
                </div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label fw-bold">Jumlah</label>
                    <input type="text" class="form-control" name="jumlah" id="jumlah" value="{{ $row->jumlah}}">
                </div>
                <div class="mb-3">
                    <label for="tanggal_diterima" class="form-label fw-bold">Tanggal di Terima</label>
                    <input type="date" class="form-control" name="tanggal_diterima" id="tanggal_diterima" value="{{ $row->tanggal_diterima}}">
                </div>
                <div>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
            
        </div>
    </div>
@endsection