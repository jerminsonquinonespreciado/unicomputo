<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Unicomputo') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root{
            --brand:#5b7cfa;
            --brand-soft:#eef2ff;
            --success-soft:#ecfdf3;
            --bg:#f4f7fb;
            --text:#1f2937;
        }
        body{font-family:'Figtree',system-ui,sans-serif;background:linear-gradient(180deg,#f8fbff 0%,#f4f7fb 100%);color:var(--text);}        
        .app-shell{min-height:100vh;}
        .topbar{backdrop-filter: blur(10px); background:rgba(255,255,255,.88); border-bottom:1px solid rgba(226,232,240,.9);} 
        .brand-pill{background:var(--brand-soft); color:var(--brand); border:1px solid rgba(91,124,250,.15);} 
        .hero-card,.content-card{border:none; border-radius:1.25rem; box-shadow:0 18px 45px rgba(15,23,42,.08);}
        .hero-card{background:linear-gradient(135deg,#ffffff 0%,#f7f9ff 100%);} 
        .content-card{background:#fff;}
        .section-title{font-weight:700; letter-spacing:-.02em;}
        .soft-badge{background:#f3f6fb; color:#64748b; border-radius:999px; padding:.45rem .8rem; font-size:.85rem;}
        .btn-primary{background:linear-gradient(135deg,#5b7cfa 0%,#6f8dff 100%); border:none; box-shadow:0 10px 20px rgba(91,124,250,.22);} 
        .btn-primary:hover{filter:brightness(.98);} 
        .btn-soft{background:#eef2ff; color:#4f46e5; border:1px solid #dbe4ff;}
        .btn-soft:hover{background:#e3eafe; color:#4338ca;}
        .stat-card{border:1px solid #eef2f7; border-radius:1rem; background:linear-gradient(180deg,#fff 0%,#fbfdff 100%);} 
        .table-modern thead th{background:#f8fafc; color:#64748b; font-size:.84rem; text-transform:uppercase; letter-spacing:.03em; border-bottom:0;}
        .table-modern tbody tr{vertical-align:middle;}
        .table-modern tbody tr:hover{background:#fafcff;}
        .table-modern td, .table-modern th{padding:1rem .9rem;}
        .form-control,.form-select{border-radius:.9rem; padding:.8rem .95rem; border-color:#dbe2ea;}
        .form-control:focus,.form-select:focus{box-shadow:0 0 0 .2rem rgba(91,124,250,.15); border-color:#93b0ff;}
        .icon-dot{width:42px;height:42px;border-radius:14px;display:grid;place-items:center;background:#eef2ff;color:#4f46e5;font-size:1.1rem;font-weight:700;}
    </style>
</head>
<body>
    <div class="app-shell">
        @include('layouts.navigation')

        <main class="container py-4 py-lg-5">
            @isset($header)
                <div class="hero-card p-4 p-lg-5 mb-4">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot }}
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
