@extends('admin.layout')
@section('title', 'Pieteikumi')
@section('content')
<h1>Pieteikumi</h1>

<div class="toolbar">
  <form method="GET">
    <div>
      <label for="date">Diena</label>
      <select id="date" name="date" onchange="this.form.submit()">
        <option value="">Visas nākamās</option>
        @foreach ($dates as $d)
          <option value="{{ $d->id }}" @selected(request('date') == $d->id)>{{ $d->date->format('d.m.Y') }} ({{ $d->dayName() }}) — {{ $d->registrations_count }}{{ $d->capacity ? '/'.$d->capacity : '' }}</option>
        @endforeach
      </select>
    </div>
    <div><label for="q">Meklēt</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Vārds vai tālrunis"></div>
    <label class="check"><input type="checkbox" name="past" value="1" @checked(request()->boolean('past')) onchange="this.form.submit()"> Arī pagājušās</label>
    <button class="btn">Filtrēt</button>
  </form>
  <a class="btn" href="{{ route('admin.registrations.export', request()->only('date')) }}">Eksportēt CSV</a>
</div>

<div class="card scroll">
  @if ($registrations->isEmpty())
    <p class="mute" style="margin:0">Nav pieteikumu.</p>
  @else
  <table>
    <thead><tr><th>Diena</th><th>Bērns</th><th>Bērna tālr.</th><th>Vecāks</th><th>Vecāka tālr.</th><th>Pieteikts</th><th></th></tr></thead>
    <tbody>
    @foreach ($registrations as $r)
      <tr>
        <td><b>{{ $r->classDate->date->format('d.m.Y') }}</b><div class="mute">{{ $r->classDate->dayName() }}, {{ $r->classDate->timeRange() }}</div></td>
        <td><b>{{ $r->child_name }}</b><div class="mute">{{ $r->birth_year }}</div></td>
        <td><a href="tel:{{ $r->child_phone }}">{{ $r->child_phone }}</a></td>
        <td>{{ $r->parent_name }}</td>
        <td><a href="tel:{{ $r->parent_phone }}">{{ $r->parent_phone }}</a></td>
        <td class="mute">{{ $r->created_at->format('d.m H:i') }}</td>
        <td>
          <div class="actions">
            <a class="btn sm" href="{{ route('admin.registrations.edit', $r) }}">Labot</a>
            <form method="POST" action="{{ route('admin.registrations.destroy', $r) }}" onsubmit="return confirm('Dzēst pieteikumu?')">@csrf @method('DELETE')<button class="btn sm danger">Dzēst</button></form>
          </div>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  @endif
</div>
{{ $registrations->links('pagination::simple-default') }}
@endsection
