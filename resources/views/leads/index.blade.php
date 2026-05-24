<!DOCTYPE html>
<html>
<head>
    <title>Leads CRM</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f4f6;
            color: #111827;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        h2 {
            margin: 0;
        }

        .btn {
            background: #2563eb;
            padding: 10px 14px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .back-btn {
            background: white;
            border: 1px solid #e5e7eb;
            padding: 10px 14px;
            border-radius: 8px;
            color: #111827;
            text-decoration: none;
            font-weight: 600;
        }

        .back-btn:hover {
            background: #f9fafb;
        }

        .sort-wrapper {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        .sort-btn {
            background: white;
            border: 1px solid #e5e7eb;
            padding: 8px 10px;
            border-radius: 8px;
            text-decoration: none;
            color: #111827;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 14px;
            text-align: left;
        }

        th {
            background: #f9fafb;
        }

        tr:hover {
            background: #f3f4f6;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 999px;
            background: #22c55e;
            color: white;
            font-size: 12px;
        }

        .action-btn {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
            display: inline-block;
        }

        .edit {
            background: #facc15;
            color: #111827;
        }

        .delete {
            background: #ef4444;
            color: white;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2>📊 Leads Management</h2>

    <div style="display:flex; gap:10px;">

        <a href="{{ route('dashboard') }}" class="back-btn">
            ⬅ Dashboard
        </a>

        <a href="{{ route('leads.create') }}" class="btn">
            + Tambah Lead
        </a>

    </div>
</div>

<!-- SORT -->
<div class="sort-wrapper">
    <a href="?sort=name_asc" class="sort-btn">🔼 A-Z</a>
    <a href="?sort=name_desc" class="sort-btn">🔽 Z-A</a>
</div>

<form action="{{ route('leads.import.csv') }}" method="POST" enctype="multipart/form-data" style="margin-bottom:15px;">
    @csrf

    <input type="file" name="file" accept=".csv" required>

    <button type="submit" class="btn">
        Import CSV
    </button>
</form>

<!-- TABLE -->
<table>
    <thead>
    <tr>
        <th>No</th>
        <th>Nama Klien</th>
        <th>WhatsApp</th>
        <th>Email</th>
        <th>Instansi / Dinas / Lembaga</th>
        <th>Domisili</th>
        <th>Kebutuhan</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
</thead>

   <tbody>
@foreach($leads as $index => $lead)
<tr>

    <td>{{ $index + 1 }}</td>

    <td>{{ $lead->name }}</td>

    <td>{{ $lead->whatsapp }}</td>

    <td>{{ $lead->email }}</td>

    <td>{{ $lead->institution }}</td>

    <td>{{ $lead->domicile ?? '-' }}</td>

    <td>{{ $lead->needs ?? '-' }}</td>

    <td>
        <span class="badge">
            {{ $lead->status }}
        </span>
    </td>

    <td>
        <a href="{{ route('leads.edit', $lead->id) }}" class="action-btn edit">
            Edit
        </a>

        <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')

            <button class="action-btn delete"
                onclick="return confirm('Yakin hapus lead ini?')">
                Hapus
            </button>
        </form>
    </td>

</tr>
@endforeach
</tbody>
</table>

</body>
</html>