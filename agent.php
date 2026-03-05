<!DOCTYPE html>
<html lang="fr" class="bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgentStats — Détail agent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">

<nav class="sticky top-0 z-10 bg-gray-950 border-b border-gray-700 px-6 py-3 flex items-center justify-between">
    <a href="index.php" class="flex items-center gap-2 text-lg font-semibold no-underline text-gray-100 hover:text-white">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-cyan-400" fill="currentColor" viewBox="0 0 16 16">
            <path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2z"/>
        </svg>
        AgentStats
    </a>
    <span class="text-gray-400 text-sm" id="agent-title"></span>
</nav>

<div class="max-w-screen-2xl mx-auto px-4 py-6">

    <div id="error-banner" class="hidden bg-red-900/40 border border-red-700 text-red-300 rounded-lg p-4 mb-4 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
        </svg>
        <span id="error-msg"></span>
    </div>

    <div id="loading" class="text-center py-20 text-gray-400">
        <div class="inline-block animate-spin rounded-full h-10 w-10 border-2 border-cyan-400 border-t-transparent mb-4"></div>
        <p>Chargement…</p>
    </div>

    <div id="detail" class="hidden">

        <!-- Header agent -->
        <div class="bg-gray-800 border border-gray-700 rounded-lg p-5 mb-6" id="agent-header-card">
            <div class="flex flex-col md:flex-row md:items-center gap-5">
                <div class="shrink-0">
                    <h2 class="text-3xl font-bold mb-1" id="agent-name-title"></h2>
                    <div id="agent-model-badge"></div>
                </div>
                <div class="flex-1 grid grid-cols-2 sm:grid-cols-5 gap-4 text-center">
                    <div>
                        <div class="stat-label mb-1">Sessions</div>
                        <div class="text-2xl font-bold text-gray-100" id="s-sessions"></div>
                    </div>
                    <div>
                        <div class="stat-label mb-1">Contexte total</div>
                        <div class="text-2xl font-bold text-cyan-400" id="s-context"></div>
                    </div>
                    <div>
                        <div class="stat-label mb-1">Output</div>
                        <div class="text-2xl font-bold text-gray-100" id="s-output"></div>
                    </div>
                    <div>
                        <div class="stat-label mb-1">Coût total</div>
                        <div class="text-2xl font-bold" id="s-cost"></div>
                    </div>
                    <div>
                        <div class="stat-label mb-1">Messages AI</div>
                        <div class="text-2xl font-bold text-gray-100" id="s-messages"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-6">
            <div class="lg:col-span-8 bg-gray-800 border border-gray-700 rounded-lg">
                <div class="px-4 py-3 border-b border-gray-700 text-cyan-400 font-semibold text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M0 0h1v15h15v1H0V0zm14.817 3.113a.5.5 0 0 1 .07.704l-4.5 5.5a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61 4.15-5.073a.5.5 0 0 1 .704-.07z"/>
                    </svg>
                    Évolution du coût par session
                </div>
                <div class="p-4">
                    <canvas id="chart-sessions-cost" height="130"></canvas>
                </div>
            </div>
            <div class="lg:col-span-4 bg-gray-800 border border-gray-700 rounded-lg">
                <div class="px-4 py-3 border-b border-gray-700 text-cyan-400 font-semibold text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M7.068.727c.243-.97 1.62-.97 1.864 0l.071.286a.96.96 0 0 0 1.622.434l.205-.211c.695-.719 1.888-.03 1.613.931l-.08.284a.96.96 0 0 0 1.187 1.187l.283-.081c.96-.275 1.65.918.931 1.613l-.211.205a.96.96 0 0 0 .434 1.622l.286.071c.97.243.97 1.62 0 1.864l-.286.071a.96.96 0 0 0-.434 1.622l.211.205c.719.695.03 1.888-.931 1.613l-.284-.08a.96.96 0 0 0-1.187 1.187l.081.283c.275.96-.918 1.65-1.613.931l-.205-.211a.96.96 0 0 0-1.622.434l-.071.286c-.243.97-1.62.97-1.864 0l-.071-.286a.96.96 0 0 0-1.622-.434l-.205.211c-.695.719-1.888.03-1.613-.931l.08-.284a.96.96 0 0 0-1.186-1.187l-.284.081c-.96.275-1.65-.918-.931-1.613l.211-.205a.96.96 0 0 0-.434-1.622l-.286-.071c-.97-.243-.97-1.62 0-1.864l.286-.071a.96.96 0 0 0 .434-1.622l-.211-.205c-.719-.695-.03-1.888.931-1.613l.284.08a.96.96 0 0 0 1.187-1.186l-.081-.284c-.275-.96.918-1.65 1.613-.931l.205.211a.96.96 0 0 0 1.622-.434l.071-.286zM12.973 8.5H8.25l-2.834 3.779A4.998 4.998 0 0 0 12.973 8.5zm0-1a4.998 4.998 0 0 0-7.557-3.779l2.834 3.779h4.723zM5.048 3.967l-.087.065zm-.431.355A4.984 4.984 0 0 0 3.002 8c0 1.455.588 2.773 1.535 3.725L7.172 8 4.617 4.322zm.344 7.646.087.065z"/>
                    </svg>
                    Répartition des tokens
                </div>
                <div class="p-4 flex items-center justify-center">
                    <canvas id="chart-token-split" height="180"></canvas>
                </div>
            </div>
        </div>

        <!-- Tableau sessions -->
        <div class="bg-gray-800 border border-gray-700 rounded-lg">
            <div class="px-4 py-3 border-b border-gray-700 text-cyan-400 font-semibold text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
                </svg>
                Sessions
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase tracking-wider border-b border-gray-700">
                            <th class="px-4 py-2 text-left font-medium">#</th>
                            <th class="px-4 py-2 text-left font-medium">Date</th>
                            <th class="px-4 py-2 text-left font-medium">Durée</th>
                            <th class="px-4 py-2 text-left font-medium">Modèle</th>
                            <th class="px-4 py-2 text-right font-medium">Input</th>
                            <th class="px-4 py-2 text-right font-medium">Output</th>
                            <th class="px-4 py-2 text-right font-medium">Cache R</th>
                            <th class="px-4 py-2 text-right font-medium">Cache W</th>
                            <th class="px-4 py-2 text-right font-medium">Contexte</th>
                            <th class="px-4 py-2 text-right font-medium">Coût</th>
                            <th class="px-4 py-2 text-right font-medium">Msgs</th>
                        </tr>
                    </thead>
                    <tbody id="sessions-tbody"></tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
const AGENT_COLORS = {
    albert: '#58a6ff',
    luca:   '#3fb950',
    clara:  '#d2a8ff',
    qwen:   '#fb923c',
};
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
        costEl.className = `text-2xl font-bold ${costClass(t.cost)}`;

        // Carte header accent (border-left via style inline)
        const headerCard = document.getElementById('agent-header-card');
        headerCard.style.borderLeftColor = color;
        headerCard.style.borderLeftWidth = '4px';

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
                    borderColor: '#1f2937', borderWidth: 3,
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
            tbody.innerHTML = `<tr><td colspan="11" class="text-center text-gray-500 py-8">Aucune session</td></tr>`;
        } else {
            const sorted = [...(agent.sessions||[])].sort((a,b) => new Date(b.timestamp)-new Date(a.timestamp));
            tbody.innerHTML = sorted.map((s, i) => `
                <tr class="border-b border-gray-700/50 hover:bg-gray-700/30 transition-colors">
                    <td class="px-4 py-2 text-gray-500 text-xs">${sorted.length - i}</td>
                    <td class="px-4 py-2 text-sm">${fmtDate(s.timestamp)}</td>
                    <td class="px-4 py-2 text-gray-400 text-sm">${fmtDuration(s.duration)}</td>
                    <td class="px-4 py-2"><span class="badge-model">${shortModel(s.model)}</span></td>
                    <td class="px-4 py-2 text-right text-sm">${fmt(s.tokens?.input)}</td>
                    <td class="px-4 py-2 text-right text-sm">${fmt(s.tokens?.output)}</td>
                    <td class="px-4 py-2 text-right text-gray-400 text-sm">${fmt(s.tokens?.cacheRead)}</td>
                    <td class="px-4 py-2 text-right text-gray-400 text-sm">${fmt(s.tokens?.cacheWrite)}</td>
                    <td class="px-4 py-2 text-right font-semibold text-sm">${fmt(s.tokens?.context)}</td>
                    <td class="px-4 py-2 text-right text-sm ${costClass(s.cost)}">${fmtCost(s.cost)}</td>
                    <td class="px-4 py-2 text-right text-gray-400 text-sm">${s.messages??0}</td>
                </tr>`).join('');
        }

        document.getElementById('loading').classList.add('hidden');
        document.getElementById('detail').classList.remove('hidden');

    } catch(err) {
        document.getElementById('loading').classList.add('hidden');
        document.getElementById('error-banner').classList.remove('hidden');
        document.getElementById('error-msg').textContent = err.message;
    }
}
document.addEventListener('DOMContentLoaded', loadAgent);
</script>
</body>
</html>
