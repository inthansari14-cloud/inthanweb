@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1000px; margin:auto; background-color: #fff8f0; padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">

    <h1 style="text-align:center; color:#6b4f4f; margin-bottom:30px;">☕ Daftar Menu Thn’s Cafe</h1>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div style="background-color: #d4edda; color:#155724; padding:10px; border-radius:8px; margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="text-align:right; margin-bottom:20px;">
        <a href="{{ route('menus.create') }}"
           style="background-color:#c8a27a; color:white; padding:10px 20px; border-radius:8px; text-decoration:none;">
           + Tambah Menu Baru
        </a>
    </div>

    {{-- Daftar Menu --}}
    <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap:20px;">
        @forelse ($menus as $menu)
            <div style="background-color:#fdf2e9; border-radius:15px; overflow:hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition:transform 0.2s;">
                {{-- Menampilkan gambar --}}
                @if ($menu->gambar)
                    <img src="{{ asset('images/' . $menu->gambar) }}" alt="{{ $menu->nama }}"
                         style="width:100%; height:200px; object-fit:cover;">
                @else
                    <img src="{{ asset('images/default.jpg') }}" alt="Default Image"
                         style="width:100%; height:200px; object-fit:cover;">
                @endif

                <div style="padding:15px;">
                    <h3 style="color:#6b4f4f; margin-bottom:10px;">{{ $menu->nama }}</h3>
                    <p style="color:#7a6a58; font-size:14px;">{{ $menu->deskripsi }}</p>
                    <p style="color:#6b4f4f; font-weight:bold;">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>

                    <div style="display:flex; justify-content:space-between; margin-top:10px;">
                        <a href="{{ route('menus.edit', $menu->id) }}"
                           style="background-color:#c8a27a; color:white; padding:6px 12px; border-radius:8px; text-decoration:none;">
                           Edit
                        </a>

                        <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="background-color:#b35d4f; color:white; border:none; padding:6px 12px; border-radius:8px; cursor:pointer;">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p style="text-align:center; color:#7a6a58;">Belum ada menu yang ditambahkan 🍰</p>
        @endforelse
    </div>
</div>
@endsection
