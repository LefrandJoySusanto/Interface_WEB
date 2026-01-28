<!DOCTYPE html>
<html>
<head>
    <title>Add New Event</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            max-width: 600px;
            margin: auto;
        }

        h2 {
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 14px;
        }

        input, select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;   /* IMPORTANT */
            height: 42px;             /* normalize height */
            font-size: 14px;
        }

        .employees {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 6px;
            margin-top: 6px;
        }

        .employees {
            max-height: 220px;
            overflow-y: auto;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 6px;
            padding: 0;
            background: #fafafa;
        }

        .employee-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            cursor: pointer;
        }

        .employee-item:last-child {
            border-bottom: none;
        }

        .employee-item:hover {
            background: #f1f5f9;
        }

        .employee-item input {
            width: auto;
            height: auto;
            cursor: pointer;
        }

        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1e40af;
        }

        .back {
            display: inline-block;
            margin-bottom: 16px;
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<a href="/home" class="back">← Back</a>

<div class="card">
    <h2>Add New Event</h2>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif


        @csrf
        <label>Event ID</label>
        <input type="text" name="id_event" id="id_event" required>

        <label>Training</label>
        <select name="id_training" id="id_training" required>
            @foreach ($trainings as $training)
                <option value="{{ $training['id_training'] }}">
                    {{ $training['nama_training'] }}
                </option>
            @endforeach
        </select>

        <label>Trainer</label>
        <select name="id_trainer" id="id_trainer" required>
            @foreach ($trainers as $trainer)
                <option value="{{ $trainer['id_trainer'] }}">
                    {{ $trainer['nama_trainer'] }}
                </option>
            @endforeach
        </select>

        <label>Start Date</label>
        <input type="date" name="tgl_mulai" id="tgl_mulai" required>

        <label>End Date</label>
        <input type="date" name="tgl_akhir" id="tgl_akhir" required>

        <label>Location</label>
        <input type="text" name="lokasi" id="lokasi" required>

        <label>Participants</label>
        <div class="employees">
            @foreach ($employees as $employee)
                <label class="employee-item">
                    <input 
                        type="checkbox" 
                        class="employee-checkbox"
                        value="{{ $employee['id_employee'] }}"
                    >
                    <span>{{ $employee['nama_employee'] }}</span>
                </label>
            @endforeach
        </div>


        <button id="saveEvent">Create Event</button>

</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    $('#saveEvent').on('click', function () {

        // collect employees
        let employees = [];
        $('.employee-checkbox:checked').each(function () {
            employees.push({
                id_employee: $(this).val()
            });
        });

        let payload = {
            id_event: $('#id_event').val(),
            id_training: $('#id_training').val(),
            id_trainer: $('#id_trainer').val(),
            tgl_mulai: $('#tgl_mulai').val(),
            tgl_akhir: $('#tgl_akhir').val(),
            lokasi: $('#lokasi').val(),
            employees: employees
        };

        $.ajax({
            url: '/events',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(payload),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                window.location.href = '/home';
            },
            error: function (xhr) {
                alert('Failed to create event');
                console.error(xhr.responseText);
            }
        });

    });

});
</script>

</body>
</html>
