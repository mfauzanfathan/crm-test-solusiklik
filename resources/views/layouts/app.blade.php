<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRM Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #f4f6f9;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: #1f2937;
            color: #fff;
            padding: 20px;
        }

        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: #ccc;
            text-decoration: none;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background: #374151;
            color: #fff;
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 25px;
        }

        /* TOPBAR */
        .topbar {
            background: #fff;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        /* CONTENT */
        @yield('style')
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>CRM SOLUSI KLIK</h2>

        <a href="/dashboard">Dashboard</a>
        <a href="/leads">Leads</a>
        <a href="/deals">Deals</a>
        <a href="/users">Users</a>
    </div>

    <div class="main">
        <div class="topbar">
            Welcome, {{ auth()->user()->name ?? '-' }}
        </div>

        @yield('content')
    </div>

</body>
</html>