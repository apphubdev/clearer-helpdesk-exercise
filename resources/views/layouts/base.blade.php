<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Helpdesk') · Helpdesk</title>
    <style>
        :root { --ink:#1d2430; --muted:#6b7280; --line:#e5e7eb; --bg:#f7f7f8; --brand:#2f5bea; --ok:#15803d; --warn:#b45309; }
        * { box-sizing: border-box; }
        body { margin:0; font: 15px/1.5 -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color:var(--ink); background:var(--bg); }
        a { color: var(--brand); text-decoration: none; }
        a:hover { text-decoration: underline; }
        header { background:#fff; border-bottom:1px solid var(--line); padding:12px 24px; display:flex; gap:24px; align-items:center; }
        header .brand { font-weight:700; }
        header nav { display:flex; gap:16px; flex:1; }
        main { max-width: 1100px; margin: 24px auto; padding: 0 24px; }
        .card { background:#fff; border:1px solid var(--line); border-radius:8px; padding:20px; margin-bottom:16px; }
        table { width:100%; border-collapse: collapse; background:#fff; }
        th, td { text-align:left; padding:8px 10px; border-bottom:1px solid var(--line); vertical-align: top; }
        th { font-size:13px; color:var(--muted); font-weight:600; }
        input, select, textarea { font: inherit; padding:8px 10px; border:1px solid #cfd4dc; border-radius:6px; width:100%; }
        textarea { min-height: 140px; }
        label { display:block; font-weight:600; margin: 12px 0 4px; }
        button, .button { font: inherit; background:var(--brand); color:#fff; border:0; border-radius:6px; padding:8px 14px; cursor:pointer; }
        button.secondary { background:#fff; color:var(--ink); border:1px solid #cfd4dc; }
        .muted { color: var(--muted); }
        .pill { display:inline-block; padding:1px 8px; border-radius:999px; font-size:12px; background:#eef2ff; color:#3730a3; }
        .pill.open { background:#fef3c7; color:var(--warn); }
        .pill.solved { background:#dcfce7; color:var(--ok); }
        .flash { background:#ecfdf5; border:1px solid #a7f3d0; padding:10px 14px; border-radius:6px; margin-bottom:16px; }
        .errors { background:#fef2f2; border:1px solid #fecaca; padding:10px 14px; border-radius:6px; margin-bottom:16px; }
        .grid { display:grid; grid-template-columns: 2fr 1fr; gap:16px; }
        .row { display:flex; gap:8px; align-items:end; }
        .stats { display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; }
        .stat .n { font-size: 28px; font-weight: 700; }
        .comment { border-left:3px solid var(--line); padding:4px 12px; margin:12px 0; }
        .comment.internal { border-color:#f59e0b; background:#fffbeb; }
        pre.message { white-space: pre-wrap; font: inherit; margin:0; }
        @media (max-width: 800px) { .grid, .stats { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
@yield('header')
<main>
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="errors">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
