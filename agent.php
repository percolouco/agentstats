<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgentStats — Détail agent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar navbar-dark px-4" style="background:#0d1117;border-bottom:1px solid #30363d">
    <a href="index.php" class="navbar-brand mb-0 h1 text-decoration-none">
        <i class="bi bi-arrow-left me-2 text-muted fs-6"></i>
        <i class="bi bi-bar-chart-fill me-2 text-info"></i>AgentStats
    </a>
    <span class="text-muted small" id="agent-title"></span>
</nav>

<div class="container-fluid py-4 px-4">

    <div id="error-banner" class="alert alert-danger d-none">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <span id="error-msg"></span>
    </div>

    <div id="loading" class="text-center py-5 text-muted">
        <div class="spinner-border text-info mb-3" role="status"></div>
        <p>Chargement…</p>
    </div>

    <div id="detail" class="d-none">

        <!-- Header agent -->
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card" id="agent-header-card">
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-auto">
                                <h2 class="mb-0" id="agent-name-title"></h2>
                                <div id="agent-model-badge"></div>
                            </div>
                            <div class="col">
                                <div class="row g-3 text-center">
                                    <div class="col">
                                        <div class="stat-label">Sessions</div>
                                        <div class="fs-4 fw-bold text-light" id="s-sessions"></div>
                                    </div>
                                    <div class="col">
                                        <div class="stat-label">Contexte total</div>
                                        <div class="fs-4 fw-bold text-info" id="s-context"></div>
                                    </div>
                                    <div class="col">
                                        <div class="stat-label">Output</div>
                                        <div class="fs-4 fw-bold text-light" id="s-output"></div>
                                    </div>
                                    <div class="col">
                                        <div class="stat-label">Coût total</div>
                                        <div class="fs-4 fw-bold" id="s-cost"></div>
                                    </div>
                                    <div class="col">
                                        <div class="stat-label">Messages AI</div>
                                        <div class="fs-4 fw-bold text-light" id="s-messages"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header text-info">
                        <i class="bi bi-graph-up me-2"></i>Évolution du coût par session
                    </div>
                    <div class="card-body">
                        <canvas id="chart-sessions-cost" height="130"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header text-info">
                        <i class="bi bi-pie-chart me-2"></i>Répartition des tokens
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="chart-token-split" height="180"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau sessions -->
        <div class="card">
            <div class="card-header text-info">
                <i class="bi bi-list-ul me-2"></i>Sessions
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover table-sm mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Durée</th>
                                <th>Modèle</th>
                                <th class="text-end">Input</th>
                                <th class="text-end">Output</th>
                                <th class="text-end">Cache R</th>
                                <th class="text-end">Cache W</th>
                                <th class="text-end">Contexte</th>
                                <th class="text-end">Coût</th>
                                <th class="text-end">Msgs</th>
                            </tr>
                        </thead>
                        <tbody id="sessions-tbody"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
const AGENT_COLORS = { albert:'#58a6ff', luca:'#3fb950', clara:'#d2a8ff' };
const fmt = n => (n != null && !isNaN(n)) ? Number(n).toLocaleString('fr-FR') : '—';
const fmtCost = n => n != null ? `$${Number(n).toFixed(4)}` : '—';
const fmtDuration = s => {
    if (s == null || s < 0) return '—';
    if (s < 60) return `${s}s`;
    const m = Math.floor(s/60), sec = s%60;
    if (m < 60) return `${m}m ${sec>0?sec+'s':''}`;
    return `${Math.floor(m/60)}h ${m%60}m`;
};
const fmtDate = ts => ts ? new Date(ts).toLocaleString('fr-FR',{day:'2-digit',month:'2-digit',year:'numeric',hour:'2-digit',minute:'2-digit'}) : '—';
const costClass = c => !c||c<0.01?'cost-low':c<0.20?'cost-medium':'cost-high';
const shortModel = m => m ? m.replace('claude-','').replace('-latest','') : '—';

const params = new URLSearchParams(window.location.search);
const agentId = params.get('id') || 'assistant';

async function loadAgent() {
    try {
        const res = await fetch(`api.php?action=agent&id=${encodeURIComponent(agentId)}&_=${Date.now()}`);
        const agent = await res.json();
        if (agent.error) throw new Error(agent.error);

        const color = AGENT_COLORS[agent.name.toLowerCase()] || '#58a6ff';
        const t = agent.totals;

        // Titre
        document.title = `AgentStats — ${agent.name}`;
        document.getElementById('agent-title').textContent = agent.name;
        document.getElementById('agent-name-title').textContent = agent.name;
        document.getElementById('agent-name-title').style.color = color;
        document.getElementById('agent-model-badge').innerHTML =
            `<span class="badge-model">${shortModel(agent.model)}</span>`;

        // Stats header
        document.getElementById('s-sessions').textContent = t.sessions;
        document.getElementById('s-context').textContent  = fmt(t.context);
        document.getElementById('s-output').textContent   = fmt(t.output);
        document.getElementById('s-messages').textContent = fmt(t.messages);
        const costEl = document.getElementById('s-cost');
        costEl.textContent = fmtCost(t.cost);
        costEl.className = `fs-4 fw-bold ${costClass(t.cost)}`;

        // Carte header accent
        document.getElementById('agent-header-card').style.borderLeftColor = color;
        document.getElementById('agent-header-card').style.borderLeftWidth = '4px';

        // Graphiques (sessions triées par date croissante)
        const sessions = [...(agent.sessions||[])].sort((a,b) => new Date(a.timestamp)-new Date(b.timestamp));

        // Coût par session (line chart)
        const ctxL = document.getElementById('chart-sessions-cost').getContext('2d');
        new Chart(ctxL, {
            type: 'line',
            data: {
                labels: sessions.map((s,i) => `S${i+1} — ${fmtDate(s.timestamp)}`),
                datasets: [{
                    label: 'Coût USD',
                    data: sessions.map(s => s.cost),
                    borderColor: color,
                    backgroundColor: color + '22',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { labels: { color: '#8b949e' } } },
                scales: {
                    x: { ticks: { color: '#8b949e', maxRotation: 30 }, grid: { color: '#21262d' } },
                    y: { ticks: { color: '#8b949e', callback: v => `$${v.toFixed(3)}` }, grid: { color: '#21262d' } }
                }
            }
        });

        // Répartition tokens (donut)
        const ctxD = document.getElementById('chart-token-split').getContext('2d');
        new Chart(ctxD, {
            type: 'doughnut',
            data: {
                labels: ['Input (new)', 'Output', 'Cache Read', 'Cache Write'],
                datasets: [{
                    data: [t.input, t.output, t.cacheRead, t.cacheWrite],
                    backgroundColor: [color+'cc', color+'66', '#8b949e66', '#8b949e33'],
                    borderColor: '#161b22', borderWidth: 3,
                }]
            },
            options: {
                plugins: {
                    legend: { labels: { color: '#8b949e', boxWidth: 12 } },
                    tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${fmt(ctx.parsed)}` } }
                }
            }
        });

        // Tableau sessions
        const tbody = document.getElementById('sessions-tbody');
        if (!sessions.length) {
            tbody.innerHTML = `<tr><td colspan="11" class="text-center text-muted py-4">Aucune session</td></tr>`;
        } else {
            const sorted = [...(agent.sessions||[])].sort((a,b) => new Date(b.timestamp)-new Date(a.timestamp));
            tbody.innerHTML = sorted.map((s, i) => `
                <tr>
                    <td class="text-muted small">${sorted.length - i}</td>
                    <td class="small">${fmtDate(s.timestamp)}</td>
                    <td class="text-muted">${fmtDuration(s.duration)}</td>
                    <td><span class="badge-model">${shortModel(s.model)}</span></td>
                    <td class="text-end">${fmt(s.tokens?.input)}</td>
                    <td class="text-end">${fmt(s.tokens?.output)}</td>
                    <td class="text-end text-muted">${fmt(s.tokens?.cacheRead)}</td>
                    <td class="text-end text-muted">${fmt(s.tokens?.cacheWrite)}</td>
                    <td class="text-end fw-semibold">${fmt(s.tokens?.context)}</td>
                    <td class="text-end ${costClass(s.cost)}">${fmtCost(s.cost)}</td>
                    <td class="text-end text-muted">${s.messages??0}</td>
                </tr>`).join('');
        }

        document.getElementById('loading').classList.add('d-none');
        document.getElementById('detail').classList.remove('d-none');

    } catch(err) {
        document.getElementById('loading').classList.add('d-none');
        document.getElementById('error-banner').classList.remove('d-none');
        document.getElementById('error-msg').textContent = err.message;
    }
}
document.addEventListener('DOMContentLoaded', loadAgent);
</script>
</body>
</html>
