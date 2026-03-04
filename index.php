<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgentStats — OpenClaw</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark px-4" style="background:#0d1117;border-bottom:1px solid #30363d">
    <span class="navbar-brand mb-0 h1">
        <i class="bi bi-bar-chart-fill me-2 text-info"></i>AgentStats
        <small class="text-muted fw-normal fs-6 ms-2">OpenClaw Token Dashboard</small>
    </span>
    <span class="text-muted small" id="last-updated"></span>
</nav>

<div class="container-fluid py-4 px-4">

    <!-- Erreur -->
    <div id="error-banner" class="alert alert-danger d-none" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <span id="error-msg"></span>
    </div>

    <!-- Loading -->
    <div id="loading" class="text-center py-5 text-muted">
        <div class="spinner-border text-info mb-3" role="status"></div>
        <p>Chargement des statistiques…</p>
    </div>

    <!-- Dashboard -->
    <div id="dashboard" class="d-none">

        <!-- Résumé global -->
        <div class="row g-2 mb-4 align-items-center px-1 py-2 rounded"
             style="background:#1c2128;border:1px solid #30363d"
             id="global-summary">
        </div>

        <!-- Cards par agent -->
        <div class="row g-3 mb-4" id="agent-cards"></div>

        <!-- Graphiques -->
        <div class="row g-3 mb-4">
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header text-info">
                        <i class="bi bi-bar-chart me-2"></i>Tokens par agent
                    </div>
                    <div class="card-body">
                        <canvas id="chart-tokens" height="150"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header text-info">
                        <i class="bi bi-pie-chart me-2"></i>Répartition des coûts
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="chart-cost" height="160"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau sessions -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="text-info">
                    <i class="bi bi-list-ul me-2"></i>Historique des sessions
                </span>
                <select id="filter-agent"
                        class="form-select form-select-sm"
                        style="width:auto;display:inline-block">
                    <option value="">Tous les agents</option>
                </select>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Agent</th>
                                <th>Date</th>
                                <th>Durée</th>
                                <th>Modèle</th>
                                <th class="text-end" title="Nouveaux tokens envoyés (hors cache)">Input ⓘ</th>
                                <th class="text-end">Output</th>
                                <th class="text-end" title="Tokens relus depuis le cache Anthropic">Cache read ⓘ</th>
                                <th class="text-end" title="Contexte total = input + cache read + cache write">Contexte ⓘ</th>
                                <th class="text-end">Coût USD</th>
                                <th class="text-end">Msgs</th>
                            </tr>
                        </thead>
                        <tbody id="sessions-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /dashboard -->
</div>

<script src="assets/app.js"></script>
</body>
</html>
