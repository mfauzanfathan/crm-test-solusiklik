<!DOCTYPE html>
<html>
<head>
    <title>Edit Lead</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f4f6;
            padding: 20px;
            color: #111827;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        h2 {
            margin-bottom: 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            color: #2563eb;
            text-decoration: none;
        }

        label {
            display: block;
            margin-top: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            outline: none;
            font-size: 14px;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2563eb;
        }

        .btn {
            margin-top: 20px;
            background: #2563eb;
            color: white;
            padding: 10px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media(max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<a href="{{ route('leads.index') }}" class="back">← Kembali ke Leads</a>

<div class="container">

    <h2>✏️ Edit Lead</h2>

    <form action="{{ route('leads.update', $lead->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid">

            <div>
                <label>Nama Leads</label>
                <input type="text" name="name" value="{{ $lead->name }}" required>
            </div>

            <div>
                <label>WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ $lead->whatsapp }}" required>
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ $lead->email }}">
            </div>

            <div>
                <label>Instansi / Pemda</label>
                <input type="text" name="institution" value="{{ $lead->institution }}">
            </div>

            <div>
                <label>Domisili</label>
                <input type="text" name="domicile" value="{{ $lead->domicile }}">
            </div>

            <div>
                <label>Status</label>
                <select name="status">
                    <option value="New" {{ $lead->status == 'New' ? 'selected' : '' }}>New</option>
                    <option value="Contacted" {{ $lead->status == 'Contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="Cold" {{ $lead->status == 'Cold' ? 'selected' : '' }}>Cold</option>
                    <option value="Potential" {{ $lead->status == 'Potential' ? 'selected' : '' }}>Potential</option>
                    <option value="Hot" {{ $lead->status == 'Hot' ? 'selected' : '' }}>Hot</option>
                </select>
            </div>

        </div>

        <div>
            <label>Kebutuhan</label>
            <textarea name="needs" rows="3">{{ $lead->needs }}</textarea>
        </div>

        <button type="submit" class="btn">Update Lead</button>

    </form>

</div>

</body>
</html>