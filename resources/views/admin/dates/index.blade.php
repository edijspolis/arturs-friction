@extends('admin.layout')
@section('title', 'Dienas')
@section('content')
<div class="toolbar">
  <h1 style="margin:0">Nodarbību dienas</h1>
  <div class="actions">
    <a class="btn" href="{{ request()->boolean('past') ? route('admin.dates.index') : route('admin.dates.index', ['past' => 1]) }}">{{ request()->boolean('past') ? 'Slēpt pagājušās' : 'Rādīt pagājušās' }}</a>
    <a class="btn violet" href="{{ route('admin.dates.create') }}">+ Pievienot dienu</a>
  </div>
</div>

<details class="card" {{ $dates->isEmpty() ? 'open' : '' }}>
  <summary style="cursor:pointer;font-weight:700">Pievienot vairākas dienas uzreiz</summary>
  <form method="POST" action="{{ route('admin.dates.generate') }}" style="margin-top:14px">
    @csrf
    <div class="grid">
      <div><label for="from">No</label><input id="from" type="date" name="from" value="{{ old('from', today()->toDateString()) }}" required></div>
      <div><label for="to">Līdz</label><input id="to" type="date" name="to" value="{{ old('to', today()->addMonth()->toDateString()) }}" required></div>
      <div><label for="g_start">Sākums</label><input id="g_start" type="time" name="start_time" value="{{ old('start_time', '16:30') }}" required></div>
      <div><label for="g_end">Beigas</label><input id="g_end" type="time" name="end_time" value="{{ old('end_time', '18:30') }}" required></div>
      <div><label for="g_cap">Vietu skaits</label><input id="g_cap" type="number" name="capacity" min="1" value="{{ old('capacity') }}" placeholder="neierobežots"></div>
    </div>
    <div style="margin-top:12px">
      @php $wd = old('weekdays', [1, 2, 3, 4, 5]); @endphp
      @foreach ([1 => 'Pr', 2 => 'Ot', 3 => 'Tr', 4 => 'Ce', 5 => 'Pk', 6 => 'Se', 0 => 'Sv'] as $n => $name)
        <label class="check"><input type="checkbox" name="weekdays[]" value="{{ $n }}" @checked(in_array($n, $wd))> {{ $name }}</label>
      @endforeach
    </div>
    <p class="mute">Jau esošās dienas netiks dublētas.</p>
    <button class="btn primary">Ģenerēt dienas</button>
  </form>
</details>

<div class="card scroll">
  @if ($dates->isEmpty())
    <p class="mute" style="margin:0">Nav pievienotu dienu.</p>
  @else
  <table>
    <thead><tr><th>Datums</th><th>Laiks</th><th>Pieteikumi</th><th>Statuss</th><th>Piezīme</th><th></th></tr></thead>
    <tbody>
    @foreach ($dates as $d)
      <tr>
        <td><b>{{ $d->date->format('d.m.Y') }}</b> <span class="mute">{{ $d->dayName() }}</span></td>
        <td>{{ $d->timeRange() }}</td>
        <td><a href="{{ route('admin.registrations.index', ['date' => $d->id]) }}">{{ $d->registrations_count }}{{ $d->capacity ? ' / '.$d->capacity : '' }}</a>
          @if ($d->isFull()) <span class="pill full">pilns</span> @endif</td>
        <td>@if ($d->is_active)<span class="pill on">atvērta</span>@else<span class="pill off">paslēpta</span>@endif</td>
        <td class="mute">{{ $d->note }}</td>
        <td>
          <div class="actions">
            <form method="POST" action="{{ route('admin.dates.toggle', $d) }}">@csrf @method('PATCH')<button class="btn sm">{{ $d->is_active ? 'Paslēpt' : 'Atvērt' }}</button></form>
            <a class="btn sm" href="{{ route('admin.dates.edit', $d) }}">Labot</a>
            <form method="POST" action="{{ route('admin.dates.destroy', $d) }}" onsubmit="return confirm('Dzēst dienu{{ $d->registrations_count ? ' un '.$d->registrations_count.' pieteikumus' : '' }}?')">@csrf @method('DELETE')<button class="btn sm danger">Dzēst</button></form>
          </div>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  @endif
</div>
@endsection
