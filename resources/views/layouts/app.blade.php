<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SEO Toolkit') · SEO Toolkit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
      :root{--ink:#17233b;--muted:#78849a;--line:#e9edf4;--purple:#6558d3;--canvas:#f6f7fb}
      body{background:var(--canvas);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,sans-serif;font-size:14px}
      .sidebar{width:248px;background:#111a2e;min-height:100vh;color:#aab5c9;position:fixed;inset:0 auto 0 0;padding:25px 16px}
      .brand{color:white;font-size:19px;font-weight:800;letter-spacing:-.6px}.brand-mark{background:#7768ed;border-radius:9px;padding:7px 9px;margin-right:9px}
      .nav-label{font-size:10px;text-transform:uppercase;letter-spacing:1.3px;color:#6f7c95;font-weight:700;margin:27px 12px 9px}
      .side-link{display:flex;align-items:center;gap:12px;color:#aab5c9;text-decoration:none;padding:10px 12px;border-radius:8px;margin:3px 0}
      .side-link:hover,.side-link.active{background:#26334c;color:white}.main{margin-left:248px;padding:28px 34px;max-width:1700px}
      .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
      .card{border:1px solid var(--line);border-radius:13px;box-shadow:0 2px 8px #1d2c4807}
      .muted{color:var(--muted)}.metric{font-size:30px;font-weight:750;letter-spacing:-1px}.metric-icon{width:38px;height:38px;display:grid;place-items:center;background:#f0efff;color:var(--purple);border-radius:10px;font-size:17px}
      .btn-primary{background:var(--purple);border-color:var(--purple)}.btn-primary:hover{background:#5145bd;border-color:#5145bd}
      .form-control{border-color:#e3e8f0;padding:11px 13px}.table>:not(caption)>*>*{padding:13px 15px;border-bottom-color:#edf0f5}
      .score-ring{width:94px;height:94px;border-radius:50%;display:grid;place-items:center;border:8px solid #e8e6ff;color:var(--purple);font-size:25px;font-weight:800}
      @media(max-width:900px){.sidebar{width:70px;padding:20px 9px}.sidebar .brand-text,.sidebar .nav-label,.sidebar .side-link span{display:none}.side-link{justify-content:center}.main{margin-left:70px;padding:20px}}
    </style>
    @stack('head')
</head>
<body>
<aside class="sidebar">
  <a class="brand text-decoration-none d-flex align-items-center" href="{{ route('dashboard') }}"><span class="brand-mark"><i class="bi bi-graph-up-arrow"></i></span><span class="brand-text">RankPilot</span></a>
  <div class="nav-label">Workspace</div>
  <a class="side-link active" href="{{ route('dashboard') }}"><i class="bi bi-grid"></i><span>Overview</span></a>
  <a class="side-link" href="{{ route('dashboard') }}"><i class="bi bi-globe2"></i><span>Projects & Audits</span></a>
  <div class="nav-label">SEO Toolkit</div>
  <a class="side-link" href="{{ route('dashboard') }}"><i class="bi bi-search"></i><span>Site Audit</span></a>
  <a class="side-link" href="{{ route('dashboard') }}#pagespeed"><i class="bi bi-speedometer2"></i><span>PageSpeed</span></a>
  <a class="side-link" href="#modules"><i class="bi bi-key"></i><span>Keyword Research</span></a>
  <a class="side-link" href="{{ route('keywords.index') }}"><i class="bi bi-graph-up"></i><span>Rank Tracking</span></a>
  <a class="side-link" href="#modules"><i class="bi bi-link-45deg"></i><span>Backlink Analytics</span></a>
  <a class="side-link" href="#modules"><i class="bi bi-people"></i><span>Competitor Research</span></a>
  <div class="nav-label">Manage</div>
  <a class="side-link" href="#modules"><i class="bi bi-file-earmark-bar-graph"></i><span>Reports</span></a>
  <a class="side-link" href="#modules"><i class="bi bi-gear"></i><span>Settings</span></a>
  <div class="position-absolute bottom-0 start-0 p-3 small text-secondary">SEO Toolkit <span class="d-block">Laravel 13 · MVP</span></div>
</aside>
<main class="main">
  @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body></html>
