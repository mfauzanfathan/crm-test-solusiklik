<!DOCTYPE html>
<html>
<head>
    <title>CRM Kanban Board</title>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f3f4f6;
            padding: 20px;
        }

        .board {
            display: flex;
            gap: 15px;
            overflow-x: auto;
        }

        .column {
            background: white;
            border-radius: 12px;
            width: 300px;
            padding: 10px;
            min-height: 500px;
        }

        .column h3 {
            text-align: center;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .card {
            background: #f9fafb;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
            cursor: grab;
            border-left: 4px solid #3b82f6;
        }

        .name {
            font-weight: bold;
        }

        .small {
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>

<body>

<h2>🚀 CRM Kanban Board</h2>

<div class="board">

@php
    $statuses = ['new','contacted','cold','potential','hot'];
@endphp

@foreach($statuses as $status)
<div class="column" data-status="{{ $status }}">

    <h3>{{ strtoupper($status) }}</h3>

    <div class="list" id="list-{{ $status }}">

        @foreach($leads->where('status', $status) as $lead)
        <div class="card" data-id="{{ $lead->id }}">

            <div class="name">{{ $lead->name }}</div>
            <div class="small">{{ $lead->whatsapp }}</div>
            <div class="small">{{ $lead->institution }}</div>

        </div>
        @endforeach

    </div>
</div>
@endforeach

</div>

<script>
document.querySelectorAll('.list').forEach(list => {

    new Sortable(list, {
        group: 'leads',
        animation: 150,

        onEnd: function (evt) {

            let leadId = evt.item.dataset.id;
            let newStatus = evt.to.parentElement.dataset.status;

            fetch('/leads/update-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id: leadId,
                    status: newStatus
                })
            });
        }
    });

});
</script>

</body>
</html>