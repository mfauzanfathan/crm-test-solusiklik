@extends('layouts.app')

@section('content')

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body {
        background: #f9fafb;
    }

    /* HEADER */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .logout-btn {
        background: #ef4444;
        color: white;
        padding: 10px 14px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        border: none;
        cursor: pointer;
    }

    .logout-btn:hover {
        background: #dc2626;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .card {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        transition: 0.2s;
    }

    .card:hover {
        transform: translateY(-3px);
    }

    .title {
        font-size: 13px;
        color: #888;
    }

    .value {
        font-size: 26px;
        font-weight: bold;
        margin-top: 10px;
    }

    .blue { border-left: 5px solid #3498db; }
    .green { border-left: 5px solid #2ecc71; }
    .orange { border-left: 5px solid #f39c12; }

    .section {
        margin-top: 25px;
    }

    .chart-box {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        margin-top: 25px;
    }

    @media(max-width: 768px) {
        .grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- HEADER -->
<div class="header">
    <h2>📊 CRM Dashboard</h2>

    <!-- LOGOUT -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">
            Logout
        </button>
    </form>
</div>

<!-- KPI CARDS -->
<div class="grid">

    <div class="card blue">
        <div class="title">Total Deal</div>
        <div class="value">{{ $totalDeal }}</div>
    </div>

    <div class="card green">
        <div class="title">Total Omzet</div>
        <div class="value">
            Rp {{ number_format($totalOmzet, 0, ',', '.') }}
        </div>
    </div>

    <div class="card orange">
        <div class="title">Total Lead</div>
        <div class="value">{{ $totalLead }}</div>
    </div>

</div>

<!-- INSIGHT -->
<div class="section">
    <div class="card">
        <h3>📊 Insight CRM</h3>
        <p style="margin-top:10px; color:#666;">
            Dashboard ini menampilkan performa lead, deal, dan omzet berdasarkan division user.
        </p>
    </div>
</div>

<!-- CHART -->
<div class="chart-box">
    <canvas id="salesChart"></canvas>
</div>

<!-- CHART SCRIPT -->
<script>
    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: {!! json_encode($salesChart->pluck('month')) !!},

            datasets: [{
                label: 'Omzet Penjualan',

                data: {!! json_encode($salesChart->pluck('total')) !!},

                backgroundColor: '#3b82f6',
                borderRadius: 8,
                barThickness: 35
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    labels: {
                        color: '#111827',
                        font: {
                            size: 13,
                            weight: 'bold'
                        }
                    }
                },

                tooltip: {
                    backgroundColor: '#ffffff',
                    titleColor: '#111827',
                    bodyColor: '#111827',
                    borderColor: '#e5e7eb',
                    borderWidth: 1
                }
            },

            scales: {
                x: {
                    ticks: { color: '#374151' },
                    grid: { display: false }
                },

                y: {
                    ticks: { color: '#374151' },
                    grid: { color: '#e5e7eb' }
                }
            }
        }
    });
</script>

@endsection