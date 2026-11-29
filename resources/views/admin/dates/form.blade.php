@extends('admin.layout')
@section('title', $date->exists ? 'Labot dienu' : 'Jauna diena')
@section('content')
<h1>{{ $date->exists ? 'Labot dienu' : 'Jauna diena' }}</h1>
<form class="card" method="POST" action="{{ $date->exists ? route('admin.dates.update', $date) : route('admin.dates.store') }}">
  @csrf
  @if ($date->exists) @method('PUT') @endif
  <div class="grid">
    <div><label for="date">Datums</label><input id="date" type="date" name="date" value="{{ old('date', $date->date?->toDateString()) }}" required></div>
    <div><label for="start_time">Sākums</label><input id="start_time" type="time" name="start_time" value="{{ old('start_time', substr($date->start_time, 0, 5)) }}" required></div>
    <div><label for="end_time">Beigas</label><input id="end_time" type="time" name="end_time" value="{{ old('end_time', substr($date->end_time, 0, 5)) }}" required></div>
    <div><label for="capacity">Vietu skaits</label><input id="capacity" type="number" min="1" name="capacity" value="{{ old('capacity', $date->capacity) }}" placeholder="neierobežots"></div>
  </div>
  <div style="margin-top:12px"><label for="note">Piezīme (redzama publiski)</label><input id="note" name="note" value="{{ old('note', $date->note) }}" maxlength="255"></div>
  <div style="margin-top:12px">
    <input type="hidden" name="is_active" value="0">
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $date->is_active))> Atvērta pieteikumiem</label>
  </div>
  <div class="actions" style="margin-top:16px">
    <button class="btn primary">Saglabāt</button>
    <a class="btn" href="{{ route('admin.dates.index') }}">Atcelt</a>
  </div>
</form>
@endsection
