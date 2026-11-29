@extends('admin.layout')
@section('title', 'Ieiet')
@section('content')
<div style="max-width:380px;margin:60px auto">
  <h1>Administrācija</h1>
  <form class="card" method="POST" action="{{ route('admin.login') }}">
    @csrf
    <div style="margin-bottom:12px"><label for="email">E-pasts</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
    <div style="margin-bottom:12px"><label for="password">Parole</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
    <label class="check"><input type="checkbox" name="remember" value="1"> Atcerēties mani</label>
    <div style="margin-top:14px"><button class="btn primary" style="width:100%">Ieiet</button></div>
  </form>
</div>
@endsection
