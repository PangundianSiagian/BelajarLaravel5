@extends('layouts.app')

@section('content')
    <h1>Tambah Data Motor Baru</h1>
    <p>Silakan isi form di bawah ini untuk menambahkan stok motor baru ke dalam sistem.</p>
    <hr>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('motor.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="merk" class="form-label">Merk Motor</label>
                    <input type="text" class="form-control" id="merk" name="merk" placeholder="Contoh: BEAT, CBR 150R" required>
                </div>
                <div class="mb-3">
                    <label for="jenis" class="form-label">Jenis Motor</label>
                    <input type="text" class="form-control" id="jenis" name="jenis" placeholder="Contoh: Matic, Sport, Bebek" required>
                </div>
                <div class="mb-3">
                    <label for="cc" class="form-label">Kapasitas Mesin (CC)</label>
                    <input type="text" class="form-control" id="cc" name="cc" placeholder="Contoh: 110, 150" required>
                </div>

                <div class="mb-3">
                    <label for="katagori_motor_id" class="form-label">Kategori Motor</label>
                    <select class="form-select" name="katagori_motor_id" id="katagori_motor_id" required>
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        @foreach($katagorimotors as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Simpan Data</button>
                <a href="{{ route('home') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
