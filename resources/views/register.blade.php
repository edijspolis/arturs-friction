<!DOCTYPE html>
<html lang="lv">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Bērnu nodarbību pieteikums</title>
<style>
:root{--bg:#faf7ff;--card:#fff;--ink:#241338;--mute:#6b5d80;--violet:#5b2a86;--gold:#e0a526;--line:#e5dcf0;--err:#c0392b;color-scheme:light;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media (prefers-color-scheme:dark){:root{--bg:#160c24;--card:#22143a;--ink:#f4eefc;--mute:#b3a4c9;--violet:#a77be0;--gold:#f0b92f;--line:#3a2a58;--err:#ff7b6b;color-scheme:dark}}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;line-height:1.5}
.rope{height:8px;background:linear-gradient(90deg,#5b2a86,#e0a526,#e8505b,#2fa4c9,#5b2a86,#e0a526);background-size:200% 100%;animation:r 8s linear infinite}
@keyframes r{to{background-position:200% 0}}
.wrap{max-width:560px;margin:0 auto;padding:20px 18px 48px}
.tabs{display:flex;gap:8px;margin-bottom:18px}
.tab{flex:1;padding:11px;border:1.5px solid var(--line);border-radius:12px;background:transparent;color:var(--ink);font:inherit;font-weight:700;cursor:pointer}
.tab.on{background:var(--violet);border-color:var(--violet);color:#fff}
h1{font-size:25px;margin:0 0 6px}
.sub{color:var(--mute);margin:0 0 16px}
.info{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px}
.info span{background:var(--card);border:1px solid var(--line);border-radius:99px;padding:6px 12px;font-size:14px}
.info b{color:var(--violet)}
.card{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:20px}
h2{font-size:14px;margin:0 0 10px;text-transform:uppercase;letter-spacing:.06em;color:var(--mute)}
.days{display:flex;gap:8px;overflow-x:auto;padding:8px 6px 8px 0;margin-bottom:18px}
.day{position:relative;flex:0 0 auto;min-width:64px;padding:10px 8px;text-align:center;border:1.5px solid var(--line);border-radius:14px;background:transparent;color:var(--ink);cursor:pointer;font:inherit}
.day small{display:block;color:var(--mute);font-size:12px;text-transform:uppercase}
.day strong{font-size:18px}
.day.on{background:var(--violet);border-color:var(--violet);color:#fff}
.day.on small{color:#e9dcfa}
.day:disabled{opacity:.4;cursor:not-allowed}
.badge{position:absolute;top:-7px;right:-5px;background:var(--gold);color:#241338;font-size:12px;font-weight:800;border-radius:99px;min-width:20px;padding:0 5px}
label{display:block;font-size:14px;font-weight:600;margin:14px 0 5px}
input{width:100%;padding:12px;border:1.5px solid var(--line);border-radius:12px;background:var(--bg);color:var(--ink);font:inherit}
input:focus{outline:2px solid var(--gold);border-color:var(--gold)}
.row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.chosen{margin:14px 0 0;font-weight:700;color:var(--violet)}
button.go{width:100%;margin-top:18px;padding:15px;border:0;border-radius:14px;background:var(--gold);color:#241338;font:inherit;font-weight:800;font-size:16px;cursor:pointer}
button.go:disabled{opacity:.5;cursor:not-allowed}
.msg{margin-bottom:14px;padding:12px;border-radius:12px;border:1.5px solid var(--gold);font-size:14px}
.msg.err{border-color:var(--err);color:var(--err)}
.msg ul{margin:0;padding-left:18px}
.kid{padding:12px 0;border-bottom:1px solid var(--line)}
.kid:last-child{border-bottom:0}
.empty{color:var(--mute)}
</style>
</head>
<body>
<div class="rope"></div>
<div class="wrap">
  <div class="tabs">
    <button class="tab on" id="t1" type="button">Pieteikums</button>
    <button class="tab" id="t2" type="button">Saraksts</button>
  </div>

  <section id="v1">
    <h1>Pieteikt bērnu nodarbībai</h1>
    <p class="sub">Pieteikums uzreiz parādās sarakstā.</p>
    <div class="info">
      <span>Pirmdiena–piektdiena</span>
      <span><b>16:30–18:30</b></span>
      <span>No 11 gadu vecuma</span>
    </div>

    @if (session('success'))
      <div class="msg">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
      <div class="msg err"><ul>@foreach ($errors->unique() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form class="card" method="POST" action="{{ route('register.store') }}" id="form">
      @csrf
      <input type="hidden" name="class_date_id" id="class_date_id" value="{{ old('class_date_id') }}">
      <h2>1. Diena</h2>
      <div class="days" id="days"></div>
      <h2>2. Dati</h2>
      <label for="parent">Vecāka vārds, uzvārds</label>
      <input id="parent" name="parent_name" autocomplete="name" value="{{ old('parent_name') }}" required>
      <label for="pphone">Vecāka tālrunis</label>
      <input id="pphone" name="parent_phone" type="tel" autocomplete="tel" value="{{ old('parent_phone') }}" required>
      <label for="child">Bērna vārds, uzvārds</label>
      <input id="child" name="child_name" value="{{ old('child_name') }}" required>
      <div class="row">
        <div><label for="cphone">Bērna tālrunis</label><input id="cphone" name="child_phone" type="tel" value="{{ old('child_phone') }}" required></div>
        <div><label for="year">Dzimšanas gads</label><input id="year" name="birth_year" type="number" min="2000" max="{{ now()->year - 11 }}" placeholder="{{ now()->year - 13 }}" value="{{ old('birth_year') }}" required></div>
      </div>
      <p class="chosen" id="chosen"></p>
      <button class="go" id="go" disabled>Pieteikt</button>
    </form>
  </section>

  <section id="v2" style="display:none">
    <h1>Pieteikušies</h1>
    <p class="sub">Uzspiediet uz dienas, lai redzētu sarakstu.</p>
    <div class="days" id="days2"></div>
    <div class="card" id="list"></div>
  </section>
</div>

<script>
var days = @json($days), maxYear = {{ now()->year - 11 }};
var $ = function (i) { return document.getElementById(i) };
var sel = days.find(function (d) { return String(d.id) === $("class_date_id").value }) || null;
var sel2 = days[0] || null;

function mkDays(box, cur, onPick, withBadge) {
  box.textContent = "";
  if (!days.length) { var e = document.createElement("div"); e.className = "empty"; e.textContent = "Šobrīd nav pieejamu dienu."; box.append(e); return }
  days.forEach(function (dt) {
    var b = document.createElement("button"); b.type = "button";
    b.className = "day" + (cur && cur.id === dt.id ? " on" : "");
    var s1 = document.createElement("small"); s1.textContent = dt.dn;
    var st = document.createElement("strong"); st.textContent = dt.day;
    var s2 = document.createElement("small"); s2.textContent = dt.mn;
    b.append(s1, st, s2);
    if (dt.note) b.title = dt.note;
    if (withBadge && dt.kids.length) { var g = document.createElement("span"); g.className = "badge"; g.textContent = dt.kids.length; b.append(g) }
    if (!withBadge && dt.full) { b.disabled = true; b.title = "Vietas aizpildītas" }
    b.onclick = function () { onPick(dt) };
    box.append(b);
  });
}
function drawForm() {
  mkDays($("days"), sel, function (dt) { sel = dt; $("class_date_id").value = dt.id; drawForm(); check() }, false);
  $("chosen").textContent = sel ? sel.label + (sel.note ? " · " + sel.note : "") : "";
}
function drawList() {
  mkDays($("days2"), sel2, function (dt) { sel2 = dt; drawList() }, true);
  var box = $("list"); box.textContent = "";
  var rows = sel2 ? sel2.kids : [];
  if (!rows.length) { var e = document.createElement("div"); e.className = "empty"; e.textContent = "Šajā dienā vēl nav pieteikumu."; box.append(e); return }
  rows.forEach(function (r) {
    var k = document.createElement("div"); k.className = "kid";
    var b = document.createElement("b"); b.textContent = r.child + (r.year ? " (" + r.year + ")" : ""); k.append(b);
    box.append(k);
  });
}
var ids = ["parent", "pphone", "child", "cphone", "year"];
function check() {
  var y = +$("year").value, ok = !!sel && ids.every(function (i) { return $(i).value.trim() });
  $("go").disabled = !(ok && y >= 2000 && y <= maxYear);
}
ids.forEach(function (i) { $(i).addEventListener("input", check) });
$("form").addEventListener("submit", function () { $("go").disabled = true });

function show(n) {
  $("v1").style.display = n == 1 ? "" : "none"; $("v2").style.display = n == 2 ? "" : "none";
  $("t1").classList.toggle("on", n == 1); $("t2").classList.toggle("on", n == 2);
  if (n == 2) drawList();
}
$("t1").onclick = function () { show(1) }; $("t2").onclick = function () { show(2) };

drawForm(); check();
</script>
</body>
</html>
