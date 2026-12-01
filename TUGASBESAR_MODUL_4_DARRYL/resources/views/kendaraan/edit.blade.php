@extends('layouts.app')

@section('content')
    <h2>Edit Kendaraan</h2>
    <form method="post" action="{{ route('kendaraan.update', $kendaraan) }}">
        @csrf
        @method('PUT')

        <label>Nama Kendaraan</label>
        <input type="text" name="nama_kendaraan" value="{{ old('nama_kendaraan', $kendaraan->nama_kendaraan) }}" required>

        <label>Jenis</label>
        <select name="jenis" required>
            @foreach (['Truck', 'Forklift', 'Pick-up', 'Troli'] as $j)
                <option value="{{ $j }}" @selected(old('jenis', $kendaraan->jenis) === $j)>{{ $j }}</option>
            @endforeach
        </select>

        <label>Nomor Seri</label>
        <input type="text" name="nomor_seri" value="{{ old('nomor_seri', $kendaraan->nomor_seri) }}" required>

        <label>Status</label>
        <select name="status" required>
            @foreach (['Aktif', 'Servis'] as $s)
                <option value="{{ $s }}" @selected(old('status', $kendaraan->status) === $s)>{{ $s }}</option>
            @endforeach
        </select>

        <div class="aksi-form-edit">
            <button type="submit" class="btn-simpan">Simpan Perubahan</button>
            <a href="{{ route('kendaraan.index') }}" class="btn-batal-edit">Batal</a>
        </div>
    </form>
@endsection