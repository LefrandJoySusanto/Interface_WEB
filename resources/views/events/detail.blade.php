<!DOCTYPE html>
<html>
<head>
    <title>Event Detail</title>
    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .label {
            font-weight: bold;
            color: #555;
        }

        .value {
            margin-bottom: 8px;
        }

        .status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
        }

        .Scheduled { background: #16a34a; }
        .Running { background: #2563eb; }
        .Finished { background: #6b7280; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        .back {
            display: inline-block;
            margin-bottom: 16px;
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
        }
    </style>
</head>
<body>

<a href="/home" class="back">← Back to Dashboard</a>

<!-- EVENT INFO -->
<div class="card">
    <div class="title">
        Event {{ $event['id_event'] }}
    </div>

    <span class="status {{ $event['status_event'] }}">
        {{ $event['status_event'] }}
    </span>

    <div class="value">
        <span class="label">Training:</span>
        {{ $event['training']['nama_training'] }}
    </div>

    <div class="value">
        <span class="label">Trainer:</span>
        {{ $event['trainer']['nama_trainer'] }}
    </div>

    <div class="value">
        <span class="label">Date:</span>
        {{ $event['tgl_mulai'] }} → {{ $event['tgl_akhir'] }}
    </div>

    <div class="value">
        <span class="label">Location:</span>
        {{ $event['lokasi'] }}
    </div>

    <div class="value">
        <span class="label">Total Participants:</span>
        {{ $event['total_karyawan'] }}
    </div>
</div>

<!-- PARTICIPANTS -->
<div class="card">
    <div class="title">Participants</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Employee ID</th>
                <th>Employee Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($event['details'] as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail['id_employee'] }}</td>
                    <td>
                        {{ 
                            $detail['employee']['nama_employee'] 
                            ?? $detail['nama_employee'] 
                            ?? '-' 
                        }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
