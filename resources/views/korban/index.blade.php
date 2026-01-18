@extends('layouts.dashboard')

@section('content')

    <h2>Korban Gempa</h2>

    <a href="{{ url('korban/create') }}" class="btn btn-primary mb-3">Tambah Data Korban Gempa</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Lokasi</th>
                <th>Nama Korban</th>
                <th>NIK</th>
                <th>Umur</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>
                        {{ $row->lokasi->nama_lokasi ?? '-' }} <br>
                        <small>
                            {{ $row->lokasi->desa ?? '-' }} - {{ $row->lokasi->kecamatan ?? '-' }}
                        </small>
                    </td>
                    <td>{{ $row->nama_korban }}</td>
                    <td>{{ $row->nik }}</td>
                    <td>{{ $row->umur }}</td>
                    <td>{{ $row->jenis_kelamin }}</td>
                    <td>{{ $row->alamat }}</td>
                    <td>{{ $row->kondisi }}</td>
                    <td>
                        <a href="{{ url('korban/' . $row->id . '/edit') }}"
                            class="btn btn-primary btn-sm">Edit</a>

                        <form action="{{ url('korban/' . $row->id) }}" method="POST" class="d-inline">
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