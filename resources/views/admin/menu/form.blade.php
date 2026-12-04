@extends('layouts.admin')
@section('title', $menu->exists ? 'Ubah Menu' : 'Tambah Menu')

@section('content')
@php $ubah = $menu->exists; @endphp
<h1>{{ $ubah ? 'Ubah Menu' : 'Tambah Menu' }}</h1>

<form method="POST" enctype="multipart/form-data" class="form-kartu"
      action="{{ $ubah ? route('admin.menu.perbarui', $menu->id_menu) : route('admin.menu.simpan') }}">
    @csrf
    @if ($ubah) @method('PUT') @endif

    <label for="nama_menu">Nama Menu</label>
    <input type="text" id="nama_menu" name="nama_menu" maxlength="50" value="{{ old('nama_menu', $menu->nama_menu) }}" required>

    <label for="kategori">Kategori</label>
    <select id="kategori" name="kategori" required>
        <option value="">- Pilih kategori -</option>
        @foreach ($kategori as $kat)
            <option value="{{ $kat }}" @selected(old('kategori', $menu->kategori) === $kat)>{{ $kat }}</option>
        @endforeach
    </select>

    <label for="harga">Harga (Rp)</label>
    <input type="number" id="harga" name="harga" min="0" value="{{ old('harga', $menu->harga) }}" required>

    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" maxlength="255" rows="3">{{ old('deskripsi', $menu->deskripsi) }}</textarea>

    <label for="foto">Foto (maks. 2 MB)</label>
    @if ($ubah && $menu->foto)
        <img src="{{ asset($menu->foto) }}" alt="Foto saat ini" class="foto-kecil">
    @endif
    <input type="file" id="foto" name="foto" accept="image/*">

    <div class="aksi">
        <button type="submit" class="btn btn-hijau">Simpan</button>
        <a href="{{ route('admin.menu') }}" class="btn btn-abu">Batal</a>
    </div>
</form>
@endsection
