@extends('layouts.app')

@section('content')

<div class="container-lead">
    <div class="lead-section">
        <h1>Selamat Datang di Gudang Motor Honda</h1>
    </div>
    
</div>
<div class="container">
    <div class="page-header">
        <div>
            <h1>Stok Gudang Motor</h1>
            <p>Berikut adalah daftar motor yang tersedia saat ini.</p>
        </div>
        <a href="{{ route('motor.create') }}" class="btn btn-primary">Tambah</a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="custom-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Merk</th>
                <th>Jenis</th>
                <th>CC</th>
                <th>Tanggal Masuk</th>
                <th>Katagori</th>
                <th>Opsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($motors as $index => $motor)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $motor->merk }}</td>
                    <td>{{ $motor->jenis }}</td>
                    <td>{{ $motor->cc }}</td>
                    <td>{{ $motor->created_at->format('d F Y') }}</td>
                    <td>{{ $motor->katagorimotor ? $motor->katagorimotor->katagori_motor : "Tidak ada Kategori" }}</td>
                    <td>
                        <a href="{{ route('motor.edit', $motor->id) }}" class="btn btn-secondary">Edit</a>
                        <form action="{{ route('motor.destroy', $motor->id) }}" method="POST" style="display:inline;"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data motor ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-primary">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Data stok motor masih kosong.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection