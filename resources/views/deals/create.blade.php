<!DOCTYPE html>
<html>
<head>
    <title>Add Deal</title>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f3f4f6;
            padding: 20px;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            max-width: 600px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .btn {
            background: #2563eb;
            color: white;
            padding: 10px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            margin-bottom: 10px;
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>

<body>

<a href="{{ route('deals.index') }}" class="back">← Back</a>

<div class="box">
    <h2>Add Deal</h2>

    <form action="{{ route('deals.store') }}" method="POST">
        @csrf

        <!-- LEAD -->
        <label>Lead</label>
        <select name="lead_id" required>
            <option value="">Pilih Lead</option>
            @foreach($leads as $lead)
                <option value="{{ $lead->id }}">
                    {{ $lead->name }} - {{ $lead->whatsapp }}
                </option>
            @endforeach
        </select>

        <!-- PRODUCT -->
        <label>Produk</label>
        <input type="text" name="product_name">

        <!-- OMZET -->
        <label>Omzet</label>
        <input type="number" name="omzet" required>

        <!-- PAYMENT -->
        <label>Payment Method</label>
        <input type="text" name="payment_method">

        <label>Payment Type</label>
        <select name="payment_type">
            <option value="full_payment">Full Payment</option>
            <option value="termin">Termin</option>
        </select>

        <!-- DATE -->
        <label>Transaction Date</label>
        <input type="date" name="transaction_date">

        <!-- SALES -->
        <label>Sales</label>
        <select name="user_id">
            <option value="">Pilih Sales</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>

        <button class="btn" type="submit">Save Deal</button>
    </form>
</div>

</body>
</html>