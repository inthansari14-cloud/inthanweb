@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 700px; background-color: #fff8f0; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
    <h2 style="color:#6b4f4f; text-align:center; margin-bottom:20px;">☕ Tambah Menu Baru Thn’s Cafe</h2>

    {{-- Pesan error validasi --}}
    @if ($errors->any())
        <div style="background-color: #ffe0e0; padding: 10px; border-radius: 8px; color: #b10000; margin-bottom: 15px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Menu --}}
    <form action="{{ route('menus.store') }}" method="POST" enctype="multipart/form-data" style="color: #4b3f35;">
        @csrf

        <div class="mb-3">
            <label for="nama">Nama Menu</label><br>
            <input type="text" name="nama" id="nama" class="form-control"
                   style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;" required>
        </div>

        <div class="mb-3">
            <label for="harga">Harga</label><br>
            <input type="number" name="harga" id="harga" class="form-control"
                   style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;" required>
        </div>

        <div class="mb-3">
            <label for="deskripsi">Deskripsi</label><br>
            <textarea name="deskripsi" id="deskripsi" class="form-control"
                      style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; height:100px;"></textarea>
        </div>

        <div class="mb-3">
            <label for="gambar">Upload Gambar Menu</label><br>
            <input type="file" name="gambar" id="gambar" class="form-control"
                   accept="image/*" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;">
            <small style="color:#7a6a58;">Format yang diterima: JPG, JPEG, PNG (max 2MB)</small>
        </div>

        <div style="text-align:center; margin-top:20px;">
            <button type="submit" class="btn btn-success"
                    style="background-color:#c8a27a; border:none; padding:10px 20px; border-radius:8px; color:white; cursor:pointer;">
                Simpan Menu
            </button>
        </div>
    </form>

    <div style="text-align:center; margin-top:20px;">
        <a href="{{ route('menus.index') }}" style="color:#6b4f4f; text-decoration:none;">← Kembali ke Daftar Menu</a>
    </div>
</div>
@endsection
