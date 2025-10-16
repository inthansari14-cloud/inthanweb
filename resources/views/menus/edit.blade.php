<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Thn’s Cafe</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f3ef;
            color: #4a3f35;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 60%;
            margin: 40px auto;
            background-color: #fffaf5;
            border-radius: 12px;
            padding: 30px 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #5a3921;
        }

        form label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
        }

        form input[type="text"],
        form input[type="number"],
        form textarea,
        form input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #d3bfa5;
            background-color: #fff;
        }

        form textarea {
            resize: vertical;
            height: 100px;
        }

        .button-container {
            margin-top: 25px;
            text-align: center;
        }

        button {
            background-color: #8b5e3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #70452c;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #8b5e3c;
            font-weight: 600;
        }

        .back:hover {
            color: #5a3921;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 3px;
        }

        .preview {
            margin-top: 10px;
            text-align: center;
        }

        .preview img {
            width: 200px;
            border-radius: 10px;
            margin-top: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="container">
    <a href="{{ route('menus.index') }}" class="back">← Kembali ke Daftar Menu</a>
    <h1>Edit Menu</h1>

    @if ($errors->any())
        <div style="background-color: #ffe6e6; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
            <strong>Oops!</strong> Ada kesalahan:
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="color: red;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="nama">Nama Menu:</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $menu->nama) }}">

        <label for="harga">Harga (Rp):</label>
        <input type="number" id="harga" name="harga" value="{{ old('harga', $menu->harga) }}">

        <label for="deskripsi">Deskripsi:</label>
        <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $menu->deskripsi) }}</textarea>

        <label for="gambar">Ganti Gambar (opsional):</label>
        <input type="file" id="gambar" name="gambar">

        @if ($menu->gambar)
        <div class="preview">
            <p><strong>Gambar Saat Ini:</strong></p>
            <img src="{{ asset('images/' . $menu->gambar) }}" alt="Gambar Menu">
        </div>
        @endif

        <div class="button-container">
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>
</div>

</body>
</html>
