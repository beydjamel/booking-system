@extends('layouts.admin')

@section('title', 'Sign in')

@section('content')
<div style="max-width:380px;margin:60px auto 0">
  <div class="card" style="padding:32px">
    <div style="text-align:center;margin-bottom:24px">
      <div class="brand-mark" style="margin:0 auto 12px;width:44px;height:44px;border-radius:12px;font-size:18px;background:#000;color:#fff">B</div>
      <h1 style="font-size:1.4rem">Admin sign in</h1>
      <p class="sub">Bloom Studio booking management</p>
    </div>

    @if ($errors->any())
      <div class="flash error" style="margin-bottom:16px">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
      @csrf
      <div style="margin-bottom:14px">
        <label for="email" style="display:block;font-weight:600;font-size:.88rem;margin-bottom:6px">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus style="width:100%">
      </div>
      <div style="margin-bottom:20px">
        <label for="password" style="display:block;font-weight:600;font-size:.88rem;margin-bottom:6px">Password</label>
        <input id="password" type="password" name="password" required style="width:100%">
      </div>
      <button class="btn" type="submit" style="width:100%;justify-content:center;padding:12px">Sign in</button>
    </form>
  </div>
</div>
@endsection