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
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand mb-0 h1">
        <i class="bi bi-bar-chart-fill me-2 text-info"></i>AgentStats
    </span>
    <span class="text-muted small" id="last-updated"></span>
</nav>

<div class="container-fluid py-4 px-4">

    <!-- Erreur -->
    <div id="error-banner" class="alert alert-danger d-none" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <span id="error-msg"></span>
    </div>

    <!-- Skeleton / Loading -->
    <div id="loading" class="text-center py-5 text-muted">
        <div class="spinner-border text-info mb-3" role="status"></div>
        <p>Chargement des statistiques…</p>
    </div>

    <!-- Dashboard principal -->
    <div id="dashboard" class="d-none">

        <!-- Cards agents -->
        <div class="row g-3 mb-4" id="agent-cards"></div>

        <!-- Graphiques -->
        <div class="row g-3 mb-4">
            <div class="col-lg-6">
                <div class="card bg-dark border-secondary h-100">
                    <div class="card-header text-info border-secondary">
                        <i class="bi bi-bar-chart me-2"></i>Tokens par agent
                    </div>
                    <div class="card-body">
                        <canvas id="chart-tokens" height="160"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card bg-dark border-secondary h-100">
                    <div class="card-header text-info border-secondary">
                        <i class="bi bi-currency-dollar me-2"></i>Coût estimé par agent (USD)
                    </div>
                    <div class="card-body">
                        <canvas id="chart-cost" height="160"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau sessions -->
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                <span class="text-info">
                    <i class="bi bi-list-ul me-2"></i>Historique des sessions
                </span>
                <div>
                    <select id="filter-agent" class="form-select form-select-sm bg-dark text-light border-secondary" style="width:auto;display:inline-block">
                        <option value="">Tous les agents</option>
                    </select>
                </div>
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
                                <th class="text-end">Tokens input</th>
                                <th class="text-end">Tokens output</th>
                                <th class="text-end">Cache</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Coût USD</th>
                                <th class="text-end">Messages</th>
                            </tr>
                        </thead>
                        <tbody id="sessions-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /dashboard -->
</div><!-- /container -->

<script src="assets/app.js"></script>
</body>
</html>
