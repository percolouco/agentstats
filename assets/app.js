/**
 * AgentStats — Frontend JS
 * Fetch l'API, affiche les cards, les graphiques et le tableau des sessions.
 */

const AGENT_COLORS = {
    albert: '#58a6ff',
    luca:   '#3fb950',
    clara:  '#d2a8ff',
    qwen:   '#fb923c',
};

// ─── Utilitaires ──────────────────────────────────────────────────────────────

const fmt      = n => (n != null && !isNaN(n)) ? Number(n).toLocaleString('fr-FR') : '—';
const fmtCost  = n => (n != null) ? `$${Number(n).toFixed(4)}` : '—';
const fmtDuration = s => {
    if (s == null || s < 0) return '—';
    if (s < 60) return `${s}s`;
    const m = Math.floor(s / 60), sec = s % 60;
    if (m < 60) return `${m}m ${sec > 0 ? sec + 's' : ''}`;
    return `${Math.floor(m/60)}h ${m%60}m`;
};
const fmtDate = ts => {
    if (!ts) return '—';
    return new Date(ts).toLocaleString('fr-FR', {
        day:'2-digit', month:'2-digit', year:'numeric',
        hour:'2-digit', minute:'2-digit'
    });
};
const costClass = cost => {
    if (!cost || cost < 0.01) return 'cost-low';
    if (cost < 0.20) return 'cost-medium';
    return 'cost-high';
};
const agentBadgeClass = id => ({
    assistant: 'badge-albert',
    luca:      'badge-luca',
    clara:     'badge-clara',
    qwen:      'badge-qwen',
}[id] || '');
const agentCardClass = name => `agent-${name.toLowerCase()}`;
const agentColor = name => AGENT_COLORS[name.toLowerCase()] || '#8b949e';
const shortModel = m => m ? m.replace('claude-', '').replace('-latest', '') : '—';

// ─── Cards agents ─────────────────────────────────────────────────────────────

function renderAgentCards(agents) {
    const container = document.getElementById('agent-cards');
    container.innerHTML = '';

    const grandCost = agents.reduce((s, a) => s + a.totals.cost, 0);

    agents.forEach(agent => {
        const color = agentColor(agent.name);
        const t = agent.totals;
        const pct = grandCost > 0 ? ((t.cost / grandCost) * 100).toFixed(0) : 0;

        container.innerHTML += `
        <a href="agent.php?id=${agent.id}" class="block no-underline">
          <div class="bg-gray-800 border border-gray-700 rounded-lg p-4 h-full cursor-pointer hover:-translate-y-0.5 transition-transform agent-card ${agentCardClass(agent.name)}">

            <!-- Header -->
            <div class="flex justify-between items-start mb-3">
              <div>
                <h5 class="text-base font-bold mb-1" style="color:${color}">${agent.name}</h5>
                <span class="badge-model">${shortModel(agent.model)}</span>
              </div>
              <div class="text-right">
                <div class="stat-label">Sessions</div>
                <div class="text-xl font-bold" style="color:${color}">${t.sessions}</div>
              </div>
            </div>

            <!-- Tokens -->
            <div class="grid grid-cols-2 gap-2 mb-2">
              <div>
                <div class="stat-label">Input (new)</div>
                <div class="stat-value">${fmt(t.input)}</div>
              </div>
              <div>
                <div class="stat-label">Output</div>
                <div class="stat-value">${fmt(t.output)}</div>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-2 mb-3">
              <div>
                <div class="stat-label">Cache read</div>
                <div class="stat-sub">${fmt(t.cacheRead)}</div>
              </div>
              <div>
                <div class="stat-label">Cache write</div>
                <div class="stat-sub">${fmt(t.cacheWrite)}</div>
              </div>
            </div>

            <!-- Context total -->
            <div class="bg-gray-900/60 rounded px-3 py-2 mb-3">
              <div class="flex justify-between">
                <span class="stat-label">Contexte total envoyé</span>
                <span class="font-semibold text-gray-100 text-sm">${fmt(t.context)}</span>
              </div>
              <div class="flex justify-between mt-1">
                <span class="stat-label">Messages AI</span>
                <span class="text-gray-400 text-sm">${fmt(t.messages)}</span>
              </div>
            </div>

            <!-- Coût -->
            <div class="border-t border-gray-700 pt-3 flex justify-between items-center">
              <div>
                <div class="stat-label">Coût estimé</div>
                <div class="cost-value ${costClass(t.cost)}">${fmtCost(t.cost)}</div>
              </div>
              <div class="text-right">
                <div class="stat-label">Part du total</div>
                <div class="font-bold text-sm" style="color:${color}">${pct}%</div>
              </div>
            </div>

          </div>
        </a>`;
    });
}

// ─── Graphiques ───────────────────────────────────────────────────────────────

let chartTokens = null, chartCost = null;

function renderCharts(agents) {
    const labels = agents.map(a => a.name);
    const colors = agents.map(a => agentColor(a.name));

    // Tokens groupés
    const ctxT = document.getElementById('chart-tokens').getContext('2d');
    if (chartTokens) chartTokens.destroy();
    chartTokens = new Chart(ctxT, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Input (new)',
                    data: agents.map(a => a.totals.input),
                    backgroundColor: colors.map(c => c + 'dd'),
                    borderColor: colors,
                    borderWidth: 2,
                },
                {
                    label: 'Output',
                    data: agents.map(a => a.totals.output),
                    backgroundColor: colors.map(c => c + '66'),
                    borderColor: colors.map(c => c + 'bb'),
                    borderWidth: 1,
                },
                {
                    label: 'Cache read',
                    data: agents.map(a => a.totals.cacheRead),
                    backgroundColor: colors.map(() => '#8b949e44'),
                    borderColor: '#8b949e',
                    borderWidth: 1,
                },
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: '#8b949e', boxWidth: 12 } }
            },
            scales: {
                x: { ticks: { color: '#8b949e' }, grid: { color: '#21262d' } },
                y: { ticks: { color: '#8b949e' }, grid: { color: '#21262d' } }
            }
        }
    });

    // Donut coût
    const ctxC = document.getElementById('chart-cost').getContext('2d');
    if (chartCost) chartCost.destroy();
    chartCost = new Chart(ctxC, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data: agents.map(a => a.totals.cost),
                backgroundColor: colors.map(c => c + 'cc'),
                borderColor: '#1f2937',
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: '#8b949e' } },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.label}: $${Number(ctx.parsed).toFixed(4)}`
                    }
                }
            }
        }
    });
}

// ─── Tableau sessions ─────────────────────────────────────────────────────────

let allSessions = [];

function renderSessions(filterAgent = '') {
    const tbody = document.getElementById('sessions-tbody');
    const sessions = filterAgent
        ? allSessions.filter(s => s.agentId === filterAgent)
        : allSessions;

    if (!sessions.length) {
        tbody.innerHTML = `<tr><td colspan="10" class="text-center text-gray-500 py-8">Aucune session</td></tr>`;
        return;
    }

    tbody.innerHTML = sessions.map(s => `
        <tr class="border-b border-gray-700/50 hover:bg-gray-700/30 transition-colors">
            <td class="px-4 py-2"><span class="session-agent-badge ${agentBadgeClass(s.agentId)}">${s.agentName}</span></td>
            <td class="px-4 py-2 text-gray-400 text-xs">${fmtDate(s.timestamp)}</td>
            <td class="px-4 py-2 text-gray-400 text-sm">${fmtDuration(s.duration)}</td>
            <td class="px-4 py-2"><span class="badge-model">${shortModel(s.model)}</span></td>
            <td class="px-4 py-2 text-right text-sm">${fmt(s.tokens?.input)}</td>
            <td class="px-4 py-2 text-right text-sm">${fmt(s.tokens?.output)}</td>
            <td class="px-4 py-2 text-right text-gray-400 text-xs">${fmt(s.tokens?.cacheRead)}</td>
            <td class="px-4 py-2 text-right font-semibold text-sm">${fmt(s.tokens?.context)}</td>
            <td class="px-4 py-2 text-right text-sm ${costClass(s.cost)}">${fmtCost(s.cost)}</td>
            <td class="px-4 py-2 text-right text-gray-400 text-sm">${s.messages ?? 0}</td>
        </tr>`).join('');
}

// ─── Filtre agent ─────────────────────────────────────────────────────────────

function populateFilter(agents) {
    const sel = document.getElementById('filter-agent');
    agents.forEach(a => {
        const opt = document.createElement('option');
        opt.value = a.id;
        opt.textContent = a.name;
        sel.appendChild(opt);
    });
    sel.addEventListener('change', () => renderSessions(sel.value));
}

// ─── Résumé global ────────────────────────────────────────────────────────────

function renderGlobalSummary(agents) {
    const totalCost    = agents.reduce((s, a) => s + a.totals.cost, 0);
    const totalSess    = agents.reduce((s, a) => s + a.totals.sessions, 0);
    const totalContext = agents.reduce((s, a) => s + a.totals.context, 0);
    const totalOut     = agents.reduce((s, a) => s + a.totals.output, 0);

    const el = document.getElementById('global-summary');
    if (!el) return;
    el.innerHTML = `
        <div class="flex items-center gap-2">
            <span class="stat-label">Total sessions</span>
            <span class="font-bold text-gray-100 ml-1">${totalSess}</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="stat-label">Contexte envoyé</span>
            <span class="font-bold text-cyan-400 ml-1">${fmt(totalContext)}</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="stat-label">Tokens générés</span>
            <span class="font-bold text-gray-100 ml-1">${fmt(totalOut)}</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="stat-label">Coût total</span>
            <span class="font-bold text-yellow-400 ml-1">${fmtCost(totalCost)}</span>
        </div>`;
}

// ─── Chargement ───────────────────────────────────────────────────────────────

async function loadData() {
    try {
        const res = await fetch('api.php?action=all&_=' + Date.now());
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const data = await res.json();
        if (data.error) throw new Error(data.error);
        const agents = data.agents;

        // Prépare sessions (agrégat de tous les agents)
        allSessions = [];
        agents.forEach(agent => {
            (agent.sessions || []).forEach(s => {
                allSessions.push({ ...s, agentId: agent.id, agentName: agent.name });
            });
        });
        allSessions.sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));

        renderAgentCards(agents);
        renderCharts(agents);
        renderGlobalSummary(agents);

        if (document.getElementById('filter-agent').options.length <= 1) {
            populateFilter(agents);
        }
        renderSessions(document.getElementById('filter-agent').value);

        document.getElementById('loading').classList.add('hidden');
        document.getElementById('dashboard').classList.remove('hidden');
        document.getElementById('last-updated').textContent =
            'Mis à jour ' + new Date().toLocaleTimeString('fr-FR');

    } catch (err) {
        document.getElementById('loading').classList.add('hidden');
        document.getElementById('error-banner').classList.remove('hidden');
        document.getElementById('error-msg').textContent = err.message;
        console.error(err);
    }
}

// Auto-refresh toutes les 60 secondes
document.addEventListener('DOMContentLoaded', () => {
    loadData();
    setInterval(loadData, 60_000);
});
