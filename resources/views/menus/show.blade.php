@extends('layouts.app')

@section('title','Detail Menu')

@section('content')
<h1>{{ $menu->name }}</h1>

<p><strong>Harga:</strong> Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
<p><strong>Deskripsi:</strong></p>
<p>{{ $menu->description ?: '-' }}</p>

<a href="{{ route('menus.edit', $menu) }}" class="btn btn-warning">Edit</a>

<form action="{{ route('menus.destroy', $menu) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
  @csrf
  @method('DELETE')
  <button class="btn btn-danger">Hapus</button>
</form>

<a href="{{ route('menus.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
