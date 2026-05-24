<!DOCTYPE html>
<html>
<head>
    <title>Tambah Lead</title>

    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: white;
            padding: 20px;
        }

        .form-box {
            background: #1f2937;
            padding: 20px;
            border-radius: 10px;
            width: 500px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
            border: none;
        }

        button {
            background: #38bdf8;
            padding: 10px;
            border: none;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h2>➕ Tambah Lead</h2>

<div class="form-box">

<form method="POST" action="{{ route('leads.store') }}">
@csrf

<input type="text" name="name" placeholder="Nama Lead">
<input type="text" name="whatsapp" placeholder="WhatsApp">
<input type="email" name="email" placeholder="Email">
<input type="text" name="institution" placeholder="Instansi / Pemda">
<input type="text" name="domicile" placeholder="Domisili">
<textarea name="needs" placeholder="Kebutuhan"></textarea>

<button type="submit">Simpan Lead</button>

</form>

</div>

</body>
</html>