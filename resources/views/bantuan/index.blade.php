@extends('layouts.dashboard')

@section('content')

    <h2>Bantuan</h2>

    <a href="{{ url('bantuan/create') }}" class="btn btn-primary mb-3">Tambah Data Bantuan</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Korban Bantuan</th>
                <th>Jenis Bantuan</th>
                <th>Jumlah</th>
                <th>Tanggal di Terima</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>
                        {{ $row->korban->nama_korban ?? '-' }} <br>
                        <small>
                            {{ $row->korban->nik ?? '-' }} - {{ $row->korban->umur ?? '-' }}
                        </small>
                    </td>
                    <td>{{ $row->jenis_bantuan }}</td>
                    <td>{{ $row->jumlah }}</td>
                    <td>{{ $row->tanggal_diterima }}</td>
                    <td>
                        <a href="{{ url('bantuan/' . $row->id . '/edit') }}"
                            class="btn btn-primary btn-sm">Edit</a>

                        <form action="{{ url('bantuan/' . $row->id) }}" method="POST" class="d-inline">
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