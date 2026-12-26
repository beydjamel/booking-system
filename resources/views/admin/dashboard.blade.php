@extends('layouts.admin')

@section('title', 'Bookings')

@section('content')
<div class="page-head">
  <div>
    <h1>Bookings</h1>
    <p class="sub">{{ $date->format('l, F j, Y') }}</p>
  </div>

  <form method="GET" action="{{ route('admin.dashboard') }}" style="display:flex;gap:8px;align-items:center">
    <a class="btn btn-ghost" href="{{ route('admin.dashboard', ['date' => $date->copy()->subDay()->toDateString()]) }}">←</a>
    <input type="date" name="date" value="{{ $date->toDateString() }}">
    <button class="btn" type="submit">Show</button>
    <a class="btn btn-ghost" href="{{ route('admin.dashboard', ['date' => $date->copy()->addDay()->toDateString()]) }}">→</a>
  </form>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:20px">
  <div class="card">
    <div style="font-size:2rem;font-weight:800">{{ $bookings->count() }}</div>
    <div class="sub">Total</div>
  </div>
  <div class="card">
    <div style="font-size:2rem;font-weight:800">{{ $bookings->where('status', 'confirmed')->count() }}</div>
    <div class="sub">Confirmed</div>
  </div>
  <div class="card">
    <div style="font-size:2rem;font-weight:800">{{ $bookings->where('status', 'completed')->count() }}</div>
    <div class="sub">Completed</div>
  </div>
  <div class="card">
    <div style="font-size:2rem;font-weight:800">{{ $bookings->where('status', 'cancelled')->count() }}</div>
    <div class="sub">Cancelled</div>
  </div>
</div>

<div class="card" style="padding:0;overflow:hidden">
  @if ($bookings->isEmpty())
    <div style="padding:48px;text-align:center;color:var(--muted)">
      No bookings for this day.
    </div>
  @else
    <div style="overflow-x:auto">
      <table style="width:100%;border-collapse:collapse;font-size:.92rem">
        <thead>
          <tr style="background:var(--soft);text-align:left">
            <th style="padding:14px 20px;font-weight:600">Time</th>
            <th style="padding:14px 20px;font-weight:600">Client</th>
            <th style="padding:14px 20px;font-weight:600">Service</th>
            <th style="padding:14px 20px;font-weight:600">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($bookings as $booking)
            <tr style="border-top:1px solid var(--line)">
              <td style="padding:16px 20px;font-weight:700;white-space:nowrap">
                {{ substr($booking->start_time, 0, 5) }}
                <div class="sub" style="font-weight:400">{{ substr($booking->end_time, 0, 5) }}</div>
              </td>
              <td style="padding:16px 20px">
                <div style="font-weight:600">{{ $booking->customer_name }}</div>
                <div class="sub">{{ $booking->customer_phone }}</div>
                @if ($booking->notes)
                  <div class="sub" style="font-style:italic">{{ $booking->notes }}</div>
                @endif
              </td>
              <td style="padding:16px 20px">
                {{ $booking->service->name }}
                <div class="sub">{{ $booking->service->duration_minutes }} min · {{ number_format($booking->service->price) }} DA</div>
              </td>
              <td style="padding:16px 20px">
                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" style="margin:0">
                  @csrf
                  @method('PATCH')
                  <select name="status" onchange="this.form.submit()">
                    @foreach (['confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                      <option value="{{ $value }}" @selected($booking->status === $value)>{{ $label }}</option>
                    @endforeach
                  </select>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection