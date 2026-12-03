<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard · Bloom Studio</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            margin: 0;
            background: #f5f5f5;
            color: #000
        }

        header {
            background: #000;
            color: #fff;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center
        }

        header form {
            margin: 0
        }

        main {
            max-width: 1000px;
            margin: 24px auto;
            padding: 0 16px
        }

        .card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            margin-bottom: 20px
        }

        .stat strong {
            display: block;
            font-size: 24px
        }

        .stat span {
            color: #666;
            font-size: 13px
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            vertical-align: middle
        }

        th {
            color: #666;
            font-weight: 600
        }

        select,
        input,
        button {
            font: inherit;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: #fff
        }

        button {
            background: #000;
            color: #fff;
            border: none;
            cursor: pointer
        }

        .flash {
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px
        }

        .success {
            background: #eee
        }

        .error {
            background: #000;
            color: #fff
        }

        .muted {
            color: #666;
            font-size: 14px
        }
    </style>
</head>

<body>
    <header>
        <strong>Bloom Studio · Admin</strong>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </header>

    <main>
        @if (session('success'))
            <div class="flash success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="flash error">{{ session('error') }}</div>
        @endif

        <div class="card">
            <form method="GET" action="{{ route('admin.dashboard') }}" style="display:flex;gap:10px;align-items:center">
                <input type="date" name="date" value="{{ $date->toDateString() }}">
                <button type="submit">Show</button>
            </form>
        </div>

        <div class="stats">
            <div class="card stat"><strong>{{ $bookings->count() }}</strong><span>Total today</span></div>
            <div class="card stat">
                <strong>{{ $bookings->where('status', 'confirmed')->count() }}</strong><span>Confirmed</span></div>
            <div class="card stat">
                <strong>{{ $bookings->where('status', 'completed')->count() }}</strong><span>Completed</span></div>
            <div class="card stat">
                <strong>{{ $bookings->where('status', 'cancelled')->count() }}</strong><span>Cancelled</span></div>
        </div>

        <div class="card">
            <h2 style="margin:0 0 14px;font-size:17px">Bookings for {{ $date->format('D, M j, Y') }}</h2>

            @if ($bookings->isEmpty())
                <p class="muted">No bookings for this day.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Client</th>
                            <th>Phone</th>
                            <th>Service</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td>{{ substr($booking->start_time, 0, 5) }}</td>
                                <td>{{ $booking->customer_name }}</td>
                                <td>{{ $booking->customer_phone }}</td>
                                <td>{{ $booking->service->name }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()">
                                            @foreach (['confirmed', 'completed', 'cancelled'] as $status)
                                                <option value="{{ $status }}" @selected($booking->status === $status)>
                                                    {{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </main>
</body>

</html>