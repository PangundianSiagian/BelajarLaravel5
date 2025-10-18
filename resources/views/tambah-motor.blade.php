@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Stok Motor Baru</h1>
    <p class="lead">Silakan isi detail motor pada form di bawah ini.</p>

    <form action="{{ route('motor.store') }}" method="POST" class="form-tambah">
        @csrf
        <div class="form-group">
            <label for="merk">Merk Motor</label>
            <input type="text" id="merk" name="merk" required>
        </div>
        
        <div class="form-group">
            <label for="jenis">Jenis Motor</label>
            <input type="text" id="jenis" name="jenis" required>
        </div>

        <div class="form-group">
            <label for="cc">Kapasitas Mesin (CC)</label>
            <input type="text" id="cc" name="cc" required>
        </div>

        <div class="form-group">
            <label for="katagori_motor_id">Kategori Motor</label>
            <select name="katagori_motor_id" id="katagori_motor_id" required>
                <!-- <option value="" disabled selected>-- Pilih Kategori --</option> -->
                @foreach($katagorimotors as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->katagori_motor }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <button type="submit" class="btn">Simpan</button>
        </div>
    </form>
</div>
@endsection