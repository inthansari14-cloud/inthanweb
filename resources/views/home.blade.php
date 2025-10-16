<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Thn’s Cafe</title>
    <style>
        body {
            font-family: 'Georgia', serif;
            background-color: #f6e6cc;
            color: #4a3c31;
            text-align: center;
            padding-top: 80px;
        }
        h1 {
            font-size: 36px;
            color: #3e2b23;
        }
        p {
            font-size: 18px;
            margin-bottom: 40px;
        }
        a {
            text-decoration: none;
            color: #fff;
            background-color: #8b5e3c;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
        }
        a:hover {
            background-color: #6b4423;
        }
    </style>
</head>
<body>
    <h1>☕ Selamat Datang di Thn’s Cafe</h1>
    <p>Ngopi dulu baru mikir.
        Di Thn’s Café, kopi bukan cuma minuman — tapi mood booster sejati!
        Datangin, cobain, dan rasain sendiri kenapa semua orang jatuh cinta sama menu kita 💫.</p>
    <a href="{{ route('menus.index') }}">Lihat Daftar Menu</a>
</body>
</html>
