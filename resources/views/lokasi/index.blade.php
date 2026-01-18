@extends('layouts.dashboard')

@section('content')

    <h2>Lokasi Gempa</h2>

    <a href="{{ url('lokasi/create') }}" class="btn btn-primary mb-3">Tambah Data Lokasi Gempa</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Lokasi</th>
                <th>Desa</th>
                <th>Kecamatan</th>
                <th>Tanggal Gempa</th>
                <th>Magnitudo</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row->nama_lokasi }}</td>
                    <td>{{ $row->desa }}</td>
                    <td>{{ $row->kecamatan }}</td>
                    <td>{{ $row->tanggal_gempa }}</td>
                    <td>{{ $row->Magnitudo }}</td>
                    <td>
                        <a href="{{ url('lokasi/' . $row->id . '/edit') }}"
                            class="btn btn-primary btn-sm">Edit</a>

                        <form action="{{ url('lokasi/' . $row->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </tbody>
    </table>
@endsection