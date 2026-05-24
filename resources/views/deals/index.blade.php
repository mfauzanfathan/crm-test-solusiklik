<!DOCTYPE html>
<html>
<head>
    <title>Deals CRM Pro</title>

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
            color: white;
            padding: 10px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .btn-gray {
            background: #6b7280;
        }

        .btn-gray:hover {
            background: #4b5563;
        }

        .back {
            display: inline-block;
            margin-bottom: 10px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        input, select {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
        }

        table {
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border-collapse: collapse;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #f9fafb;
            font-weight: 600;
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

        .table-wrapper {
            overflow-x: auto;
        }
    </style>
</head>

<body>

<!-- BACK -->
<a href="{{ route('dashboard') }}" class="back">← Back Dashboard</a>

<!-- HEADER -->
<div class="header">
    <h2>💰 Deals Management</h2>

    <a href="{{ route('deals.create') }}" class="btn">+ Add Deal</a>
</div>

<!-- FILTER -->
<form method="GET" class="filter">

    <input type="date" name="from_date" value="{{ request('from_date') }}">
    <input type="date" name="to_date" value="{{ request('to_date') }}">

    
    </select>



    <select name="sort">
        <option value="">Sort Omzet</option>
        <option value="omzet_asc" {{ request('sort')=='omzet_asc' ? 'selected' : '' }}>Lowest</option>
        <option value="omzet_desc" {{ request('sort')=='omzet_desc' ? 'selected' : '' }}>Highest</option>
    </select>

    <button class="btn" type="submit">Filter</button>

    <a href="{{ route('deals.index') }}" class="btn btn-gray">Reset</a>

</form>

<!-- TABLE -->
<div class="table-wrapper">
<table>

    <thead>
        <tr>
            <th>Nama Leads</th>
            <th>WhatsApp</th>
            <th>Email</th>
            <th>Instansi</th>
            <th>Domisili</th>
            <th>Pembelian Barang</th>
            <th>Omzet</th>
            <th>Payment Method</th>
            <th>Type</th>
            <th>Tanggal</th>
            <th>Bulan</th>
            <th>Tahun</th>
            <th>Sales</th>
        </tr>
    </thead>

    <tbody>
        @foreach($deals as $deal)
        <tr>
            <td>{{ $deal->lead->name ?? '-' }}</td>
            <td>{{ $deal->lead->whatsapp ?? '-' }}</td>
            <td>{{ $deal->lead->email ?? '-' }}</td>
            <td>{{ $deal->lead->institution ?? '-' }}</td>
            <td>{{ $deal->lead->domicile ?? '-' }}</td>

            <td>{{ $deal->product_name ?? '-' }}</td>

            <td>
                Rp {{ number_format($deal->omzet, 0, ',', '.') }}
            </td>

            <td>{{ $deal->payment_method ?? '-' }}</td>

            <td>
                <span class="badge">
                    {{ $deal->payment_type ?? '-' }}
                </span>
            </td>

            <td>{{ $deal->transaction_date ?? '-' }}</td>

            <td>
                {{ $deal->transaction_date ? \Carbon\Carbon::parse($deal->transaction_date)->format('m') : '-' }}
            </td>

            <td>
                {{ $deal->transaction_date ? \Carbon\Carbon::parse($deal->transaction_date)->format('Y') : '-' }}
            </td>

            <td>{{ $deal->user->name ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>

</table>
</div>

</body>
</html>