@extends('admin.layout')
@section('title', 'Labot pieteikumu')
@section('content')
<h1>Labot pieteikumu</h1>
<form class="card" method="POST" action="{{ route('admin.registrations.update', $registration) }}">
  @csrf @method('PUT')
  <div class="grid">
    <div>
      <label for="class_date_id">Diena</label>
      <select id="class_date_id" name="class_date_id">
        @foreach ($dates as $d)
          <option value="{{ $d->id }}" @selected(old('class_date_id', $registration->class_date_id) == $d->id)>{{ $d->date->format('d.m.Y') }} ({{ $d->dayName() }}) {{ $d->timeRange() }}</option>
        @endforeach
      </select>
    </div>
    <div><label for="child_name">Bērna vārds, uzvārds</label><input id="child_name" name="child_name" value="{{ old('child_name', $registration->child_name) }}" required></div>
    <div><label for="birth_year">Dzimšanas gads</label><input id="birth_year" name="birth_year" type="number" value="{{ old('birth_year', $registration->birth_year) }}" required></div>
    <div><label for="child_phone">Bērna tālrunis</label><input id="child_phone" name="child_phone" value="{{ old('child_phone', $registration->child_phone) }}" required></div>
    <div><label for="parent_name">Vecāka vārds, uzvārds</label><input id="parent_name" name="parent_name" value="{{ old('parent_name', $registration->parent_name) }}" required></div>
    <div><label for="parent_phone">Vecāka tālrunis</label><input id="parent_phone" name="parent_phone" value="{{ old('parent_phone', $registration->parent_phone) }}" required></div>
  </div>
  <div class="actions" style="margin-top:16px">
    <button class="btn primary">Saglabāt</button>
    <a class="btn" href="{{ route('admin.registrations.index') }}">Atcelt</a>
  </div>
</form>
@endsection
