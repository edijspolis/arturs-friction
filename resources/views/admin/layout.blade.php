<!DOCTYPE html>
<html lang="lv">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin') · Bērnu nodarbības</title>
<style>
:root{--bg:#faf7ff;--card:#fff;--ink:#241338;--mute:#6b5d80;--violet:#5b2a86;--gold:#e0a526;--line:#e5dcf0;--err:#c0392b;--ok:#1e8e5a;color-scheme:light}
@media (prefers-color-scheme:dark){:root{--bg:#160c24;--card:#22143a;--ink:#f4eefc;--mute:#b3a4c9;--violet:#a77be0;--gold:#f0b92f;--line:#3a2a58;--err:#ff7b6b;--ok:#4cd08f;color-scheme:dark}}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;line-height:1.5;font-size:15px}
.rope{height:6px;background:linear-gradient(90deg,#5b2a86,#e0a526,#e8505b,#2fa4c9)}
header{display:flex;align-items:center;gap:6px;flex-wrap:wrap;max-width:1100px;margin:0 auto;padding:14px 18px}
header .brand{font-weight:800;margin-right:14px}
header nav{display:flex;gap:6px;flex:1;flex-wrap:wrap}
header a,header button{color:var(--ink);text-decoration:none;padding:7px 12px;border-radius:10px;font:inherit;font-weight:600;border:0;background:none;cursor:pointer}
header a.on{background:var(--violet);color:#fff}
main{max-width:1100px;margin:0 auto;padding:8px 18px 48px}
h1{font-size:24px;margin:8px 0 16px}
h2{font-size:14px;margin:0 0 12px;text-transform:uppercase;letter-spacing:.06em;color:var(--mute)}
.card{background:var(--card);border:1px solid var(--line);border-radius:16px;padding:18px;margin-bottom:18px}
.flash{padding:10px 14px;border-radius:12px;border:1.5px solid var(--ok);color:var(--ok);margin-bottom:16px}
.errors{padding:10px 14px;border-radius:12px;border:1.5px solid var(--err);color:var(--err);margin-bottom:16px}
.errors ul{margin:0;padding-left:18px}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:9px 8px;border-bottom:1px solid var(--line);vertical-align:top}
th{font-size:12px;text-transform:uppercase;letter-spacing:.05em;color:var(--mute)}
tr:last-child td{border-bottom:0}
.mute{color:var(--mute);font-size:13px}
.btn{display:inline-block;padding:9px 14px;border-radius:10px;border:1.5px solid var(--line);background:transparent;color:var(--ink);font:inherit;font-weight:600;cursor:pointer;text-decoration:none;white-space:nowrap}
.btn.primary{background:var(--gold);border-color:var(--gold);color:#241338}
.btn.violet{background:var(--violet);border-color:var(--violet);color:#fff}
.btn.sm{padding:4px 10px;font-size:13px}
.btn.danger{color:var(--err);border-color:transparent}
.actions{display:flex;gap:4px;flex-wrap:wrap;align-items:center}
.actions form{margin:0}
label{display:block;font-size:13px;font-weight:600;margin:0 0 4px}
input,select{padding:9px 10px;border:1.5px solid var(--line);border-radius:10px;background:var(--bg);color:var(--ink);font:inherit;width:100%}
input[type=checkbox]{width:auto}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;align-items:end}
.check{display:inline-flex;align-items:center;gap:6px;font-weight:500;margin-right:10px}
.pill{display:inline-block;padding:1px 9px;border-radius:99px;font-size:12px;font-weight:700;border:1px solid var(--line)}
.pill.on{background:var(--ok);border-color:var(--ok);color:#fff}
.pill.off{color:var(--mute)}
.pill.full{background:var(--err);border-color:var(--err);color:#fff}
.toolbar{display:flex;gap:10px;flex-wrap:wrap;align-items:end;justify-content:space-between;margin-bottom:16px}
.toolbar form{display:flex;gap:8px;flex-wrap:wrap;align-items:end}
.toolbar input,.toolbar select{width:auto}
.scroll{overflow-x:auto}
nav[role=navigation] svg{width:16px}
</style>
</head>
<body>
<div class="rope"></div>
@auth
<header>
  <span class="brand">Bērnu nodarbības</span>
  <nav>
    <a href="{{ route('admin.registrations.index') }}" class="{{ request()->routeIs('admin.registrations.*') ? 'on' : '' }}">Pieteikumi</a>
    <a href="{{ route('admin.dates.index') }}" class="{{ request()->routeIs('admin.dates.*') ? 'on' : '' }}">Dienas</a>
    <a href="{{ route('register') }}" target="_blank">Publiskā lapa ↗</a>
  </nav>
  <form method="POST" action="{{ route('admin.logout') }}">@csrf<button>Iziet</button></form>
</header>
@endauth
<main>
  @if (session('success'))<div class="flash">{{ session('success') }}</div>@endif
  @if ($errors->any())<div class="errors"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main>
</body>
</html>
