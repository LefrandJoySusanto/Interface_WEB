<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Training System</title>
    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,.08);
            text-align: center;
        }

        .card h2 {
            margin: 0;
            font-size: 28px;
        }

        .card p {
            margin: 6px 0 0;
            color: #555;
        }

                .btn-view {
            padding: 6px 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
        }

        .btn-view:hover {
            background: #1e40af;
        }

        .btn-add {
            padding: 10px 16px;
            background: #16a34a;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn-add:hover {
            background: #15803d;
        }

        .btn-logout {
            padding: 10px 16px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-logout:hover {
            background: #b91c1c;
        }

        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0,0,0,.08);
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #2563eb;
            color: white;
            text-align: left;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            color: white;
        }

        .Scheduled { background: #16a34a; }
        .Running { background: #2563eb; }
        .Finished { background: #6b7280; }
    </style>
</head>
<body>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2>Training Dashboard</h2>

    <div style="display:flex; gap:10px;">
        <!-- Add Event -->
        <a href="/events/create" class="btn-add">+ Add Event</a>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</div>


<div class="stats">
    <div class="card">
        <h2>{{ $summary['total'] }}</h2>
        <p>Total Events</p>
    </div>
    <div class="card">
        <h2>{{ $summary['scheduled'] }}</h2>
        <p>Scheduled</p>
    </div>
    <div class="card">
        <h2>{{ $summary['running'] }}</h2>
        <p>Running</p>
    </div>
    <div class="card">
        <h2>{{ $summary['finished'] }}</h2>
        <p>Finished</p>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Event ID</th>
            <th>Training</th>
            <th>Date</th>
            <th>Location</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($events as $event)
            <tr>
                <td>{{ $event['id_event'] }}</td>
                <td>{{ $event['training']['nama_training'] ?? '-' }}</td>
                <td>{{ $event['tgl_mulai'] }} → {{ $event['tgl_akhir'] }}</td>
                <td>{{ $event['lokasi'] }}</td>
                <td>
                    <span class="status {{ $event['status'] }}">
                        {{ $event['status'] }}
                    </span>
                </td>
                <td>
                    <a href="/events/{{ $event['id_event'] }}" class="btn-view">
                        View
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
