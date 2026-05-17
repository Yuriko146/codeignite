<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' | FlotaApp' : 'FlotaApp CI3' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:       #0d0f14;
            --surface:  #161921;
            --border:   #252932;
            --accent:   #f0a500;
            --accent2:  #ff6b35;
            --text:     #e8eaf0;
            --muted:    #6b7280;
            --success:  #22c55e;
            --danger:   #ef4444;
            --radius:   10px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── NAV ── */
        nav {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--accent);
            text-decoration: none;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .nav-brand span { color: var(--text); }
        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-size: .9rem;
            font-weight: 500;
            padding: .4rem .8rem;
            border-radius: 6px;
            transition: all .2s;
        }
        .nav-links a:hover { color: var(--text); background: var(--border); }
        .badge-ci {
            background: var(--accent);
            color: #000;
            font-size: .65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            font-family: 'Syne', sans-serif;
        }

        /* ── LAYOUT ── */
        .container { max-width: 1100px; margin: 0 auto; padding: 2.5rem 1.5rem; }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text);
        }
        .page-title small {
            font-size: .85rem;
            font-weight: 400;
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            display: block;
            margin-top: .2rem;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .55rem 1.2rem;
            border-radius: var(--radius);
            font-size: .875rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all .2s;
            font-family: 'DM Sans', sans-serif;
        }
        .btn-primary  { background: var(--accent); color: #000; }
        .btn-primary:hover  { background: #e09400; transform: translateY(-1px); }
        .btn-edit     { background: var(--border); color: var(--text); border: 1px solid var(--border); }
        .btn-edit:hover     { background: #2e3340; }
        .btn-danger   { background: transparent; color: var(--danger); border: 1px solid var(--danger); }
        .btn-danger:hover   { background: var(--danger); color: #fff; }
        .btn-secondary{ background: var(--surface); color: var(--muted); border: 1px solid var(--border); }
        .btn-secondary:hover{ color: var(--text); }
        .btn-sm { padding: .35rem .8rem; font-size: .8rem; }

        /* ── TABLE ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #1c1f28; }
        thead th {
            text-align: left;
            padding: 1rem 1.2rem;
            font-family: 'Syne', sans-serif;
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #1c1f28; }
        tbody td { padding: 1rem 1.2rem; font-size: .9rem; }
        .td-id { color: var(--muted); font-size: .8rem; font-weight: 600; }
        .td-placa {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            color: var(--accent);
            font-size: .95rem;
            letter-spacing: .5px;
        }
        .actions { display: flex; gap: .5rem; }

        /* ── FORM ── */
        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 2rem;
            max-width: 600px;
        }
        .form-group { margin-bottom: 1.4rem; }
        .form-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--muted);
            margin-bottom: .5rem;
            font-family: 'Syne', sans-serif;
        }
        .form-control {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--text);
            padding: .7rem 1rem;
            border-radius: var(--radius);
            font-size: .9rem;
            font-family: 'DM Sans', sans-serif;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(240,165,0,.15);
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-actions { display: flex; gap: 1rem; margin-top: 1.8rem; }
        .alert-error { color: var(--danger); font-size: .8rem; margin-top: .3rem; display: block; }

        /* ── FLASH ── */
        .flash {
            padding: .9rem 1.2rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-size: .9rem;
            border: 1px solid transparent;
        }
        .flash.success { background: rgba(34,197,94,.1);  border-color: rgba(34,197,94,.3);  color: var(--success); }
        .flash.error   { background: rgba(239,68,68,.1);  border-color: rgba(239,68,68,.3);  color: var(--danger); }

        /* ── EMPTY ── */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--muted);
        }
        .empty-state .icon { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
        .empty-state p { margin-bottom: 1.2rem; }

        @media (max-width: 640px) {
            .form-row { grid-template-columns: 1fr; }
            .page-header { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
<nav>
    <a href="<?= base_url('vehiculos') ?>" class="nav-brand">
        🚗 <span>Flota</span>App <span class="badge-ci">CI3</span>
    </a>
    <div class="nav-links">
        <a href="<?= base_url('vehiculos') ?>">Vehículos</a>
        <a href="<?= base_url('vehiculos/crear') ?>">+ Nuevo</a>
    </div>
</nav>
<div class="container">
