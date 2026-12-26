<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') · Bloom Studio</title>
<style>
  :root {
    --bg: #f5f5f5; --surface: #ffffff; --text: #000000; --muted: #6b6b6b;
    --line: #e5e5e5; --soft: #f0f0f0; --radius: 14px;
    --shadow: 0 1px 2px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.05);
    color-scheme: light;
  }
  * { box-sizing: border-box; }
  body {
    margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    background: var(--bg); color: var(--text); line-height: 1.5;
  }
  a { color: inherit; text-decoration: none; }

  /* Top bar */
  .topbar {
    position: sticky; top: 0; z-index: 10; background: #000; color: #fff;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 clamp(16px, 4vw, 40px); height: 64px;
  }
  .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; letter-spacing: -.01em; }
  .brand-mark {
    width: 30px; height: 30px; border-radius: 9px; background: #fff; color: #000;
    display: grid; place-items: center; font-size: 14px; font-weight: 800;
  }
  .brand small { font-weight: 500; opacity: .6; margin-left: 4px; }
  .nav { display: flex; align-items: center; gap: 22px; }
  .nav a { font-size: .92rem; opacity: .7; transition: opacity .2s; }
  .nav a:hover, .nav a.active { opacity: 1; }
  .nav a.active { border-bottom: 2px solid #fff; padding-bottom: 2px; }
  .nav form { margin: 0; }
  .nav button {
    background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.35);
    border-radius: 10px; padding: 7px 14px; font: inherit; font-size: .88rem; cursor: pointer;
    transition: background .2s, color .2s;
  }
  .nav button:hover { background: #fff; color: #000; }

  /* Layout */
  main { max-width: 1100px; margin: 0 auto; padding: 32px clamp(16px, 4vw, 40px) 64px; }
  .page-head { display: flex; justify-content: space-between; align-items: end; gap: 16px; flex-wrap: wrap; margin-bottom: 24px; }
  h1 { font-size: 1.7rem; letter-spacing: -.02em; margin: 0; }
  .sub { color: var(--muted); margin: 4px 0 0; font-size: .95rem; }

  .card {
    background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius);
    box-shadow: var(--shadow); padding: 22px;
  }
  .card + .card { margin-top: 20px; }

  /* Flash messages */
  .flash { border-radius: 12px; padding: 12px 16px; margin-bottom: 20px; font-size: .92rem; border: 1px solid var(--text); }
  .flash.success { background: var(--soft); }
  .flash.error { background: #000; color: #fff; }

  /* Buttons and inputs */
  .btn {
    font: inherit; font-weight: 600; font-size: .9rem; cursor: pointer; border-radius: 10px;
    padding: 10px 18px; border: 1px solid #000; background: #000; color: #fff;
    transition: transform .15s, opacity .2s; display: inline-flex; align-items: center; gap: 6px;
  }
  .btn:active { transform: scale(.97); }
  .btn-ghost { background: #fff; color: #000; }
  .btn-ghost:hover { background: var(--soft); }
  input, select {
    font: inherit; font-size: .92rem; color: var(--text); background: #fff;
    border: 1px solid #d4d4d4; border-radius: 10px; padding: 9px 12px;
  }
  input:focus, select:focus { outline: none; border-color: #000; box-shadow: 0 0 0 3px var(--soft); }

  /* Auth-only: hide the nav on the login page */
  @media (max-width: 640px) {
    .nav a { display: none; }
  }
</style>
</head>
<body>

@auth
<header class="topbar">
  <div class="brand">
    <div class="brand-mark">B</div>
    Bloom Studio <small>Admin</small>
  </div>
  <nav class="nav">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Bookings</a>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button type="submit">Log out</button>
    </form>
  </nav>
</header>
@endauth

<main>
  @if (session('success'))
    <div class="flash success">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="flash error">{{ session('error') }}</div>
  @endif

  @yield('content')
</main>

</body>
</html>