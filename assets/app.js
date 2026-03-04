/**
 * AgentStats — Frontend JS
 * Fetch l'API, affiche les cards, les graphiques et le tableau des sessions.
 */

const AGENT_COLORS = {
    albert: '#58a6ff',
    luca:   '#3fb950',
    clara:  '#d2a8ff',
};

// Utilitaires
const fmt = n => n?.toLocaleString('fr-FR') ?? '—';
const fmtCost = n => n != null ? `$${n.toFixed(4)}` : '—';
const fmtDuration = s => {
    if (s == null) return '—';
    if (s < 60) return `${s}s`;
    const m = Math.floor(s / 60), sec = s % 60;
    if (m < 60) return `${m}m ${sec}s`;
    const h = Math.floor(m / 60), min = m % 60;
    return `${h}h ${min}m`;
};
const fmtDate = ts => {
    if (!ts) return '—';
    return new Date(ts).toLocaleString('fr-FR', {
        day: '2-digit', month: '2-digit', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
};
const costClass = cost => {
    if (cost < 0.01) return 'cost-low';
    if (cost < 0.10) return 'cost-medium';
    return 'cost-high';
};
const agentLabel = id => ({ assistant: 'Albert', luca: 'Luca', clara: 'Clara' }[id] || id);
const agentBadge = id => ({ assistant: 'badge-albert', luca: 'badge-luca', clara: 'badge-clara' }[id] || '');
const agentCardClass = name => `agent-${name.toLowerCase()}`;
const agentColor = name => AGENT_COLORS[name.toLowerCase()] || '#8b949e';

// ─── Render cards ─────────────────────────────────────────────────────────────

function renderAgentCards(agents) {
    const container = document.getElementById('agent-cards');
    container.innerHTML = '';

    agents.forEach(agent => {
        const color = agentColor(agent.name);
        const t = agent.totals;

        container.innerHTML += `
        <div class="col-12 col-md-6 col-xl-4">
          <div class="card bg-dark border-secondary agent-card ${agentCardClass(agent.name)} h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                  <h5 class="mb-0" style="color:${color}">${agent.name}</h5>
                  <span class="badge-model">${agent.model || '—'}</span>
                </div>
                <div class="text-end">
                  <div class="stat-label">Sessions</div>
                  <div class="fw-bold" style="color:${color}">${t.sessions}</div>
                </div>
              </div>

              <div class="row g-2 mb-3">
                <div class="col-6">
                  <div class="stat-label">Tokens input</div>
                  <div class="stat-value">${fmt(t.input)}</div>
                </div>
                <div class="col-6">
                  <div class="stat-label">Tokens output</div>
                  <div class="stat-value">${fmt(t.output)}</div>
                </div>
              </div>

              <div class="row g-2">
                <div class="col-6">
                  <div class="stat-label">Total tokens</div>
                  <div class="stat-sub fw-semibold">${fmt(t.total)}</div>
                </div>
                <div class="col-6">
                  <div class="stat-label">Cache tokens</div>
                  <div class="stat-sub">${fmt(t.cache)}</div>
                </div>
              </div>

              <hr class="border-secondary my-3">

              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <div class="stat-label">Coût estimé</div>
                  <div class="cost-value ${costClass(t.cost)}">${fmtCost(t.cost)}</div>
                </div>
                <div class="text-end">
                  <div class="stat-label">Messages AI</div>
                  <div class="fw-bold text-light">${fmt(t.messages)}</div>
                </div>
              </div>
            </div>
          </div>
        </div>`;
    });
}

// ─── Render graphiques ────────────────────────────────────────────────────────

let chartTokens = null;
let chartCost = null;

function renderCharts(agents) {
    const labels = agents.map(a => a.name);
    const colors = agents.map(a => agentColor(a.name));

    // Tokens
    const ctxT = document.getElementById('chart-tokens').getContext('2d');
    if (chartTokens) chartTokens.destroy();
    chartTokens = new Chart(ctxT, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Input',
                    data: agents.map(a => a.totals.input),
                    backgroundColor: colors.map(c => c + 'aa'),
                    borderColor: colors,
                    borderWidth: 2,
                },
                {
                    label: 'Output',
                    data: agents.map(a => a.totals.output),
                    backgroundColor: colors.map(c => c + '55'),
                    borderColor: colors.map(c => c + '99'),
                    borderWidth: 1,
                },
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: '#8b949e' } } },
            scales: {
                x: { ticks: { color: '#8b949e' }, grid: { color: '#21262d' } },
                y: { ticks: { color: '#8b949e' }, grid: { color: '#21262d' } }
            }
        }
    });

    // Coût
    const ctxC = document.getElementById('chart-cost').getContext('2d');
    if (chartCost) chartCost.destroy();
    chartCost = new Chart(ctxC, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data: agents.map(a => a.totals.cost),
                backgroundColor: colors.map(c => c + 'cc'),
                borderColor: '#161b22',
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: '#8b949e' } },
                tooltip: {
                    callbacks: {
                        label: ctx => ` ${ctx.label}: $${ctx.parsed.toFixed(4)}`
                    }
                }
            }
        }
    });
}

// ─── Render tableau sessions ──────────────────────────────────────────────────

let allSessions = [];

function renderSessions(filterAgent = '') {
    const tbody = document.getElementById('sessions-tbody');
    const sessions = filterAgent
        ? allSessions.filter(s => s.agentId === filterAgent)
        : allSessions;

    if (!sessions.length) {
        tbody.innerHTML = `<tr><td colspan="10" class="text-center text-muted py-4">Aucune session</td></tr>`;
        return;
    }

    tbody.innerHTML = sessions.map(s => `
        <tr>
            <td><span class="session-agent-badge ${agentBadge(s.agentId)}">${s.agentName}</span></td>
            <td class="text-muted">${fmtDate(s.timestamp)}</td>
            <td class="text-muted">${fmtDuration(s.duration)}</td>
            <td><span class="badge-model">${s.model || '—'}</span></td>
            <td class="text-end">${fmt(s.tokens?.input)}</td>
            <td class="text-end">${fmt(s.tokens?.output)}</td>
            <td class="text-end text-muted">${fmt(s.tokens?.cache)}</td>
            <td class="text-end fw-semibold">${fmt(s.tokens?.total)}</td>
            <td class="text-end ${costClass(s.cost)}">${fmtCost(s.cost)}</td>
            <td class="text-end">${s.messages}</td>
        </tr>`).join('');
}

// ─── Peuplement du filtre agent ───────────────────────────────────────────────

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

// ─── Chargement principal ────────────────────────────────────────────────────

async function loadData() {
    try {
        const res = await fetch('api.php?action=all');
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const agents = await res.json();

        if (agents.error) throw new Error(agents.error);

        // Prépare toutes les sessions avec l'agent en context
        allSessions = [];
        agents.forEach(agent => {
            (agent.sessions || []).forEach(s => {
                allSessions.push({ ...s, agentId: agent.id, agentName: agent.name });
            });
        });

        // Trie sessions par date décroissante
        allSessions.sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));

        renderAgentCards(agents);
        renderCharts(agents);
        populateFilter(agents);
        renderSessions();

        document.getElementById('loading').classList.add('d-none');
        document.getElementById('dashboard').classList.remove('d-none');
        document.getElementById('last-updated').textContent =
            'Mis à jour le ' + new Date().toLocaleTimeString('fr-FR');

    } catch (err) {
        document.getElementById('loading').classList.add('d-none');
        document.getElementById('error-banner').classList.remove('d-none');
        document.getElementById('error-msg').textContent = err.message;
        console.error(err);
    }
}

document.addEventListener('DOMContentLoaded', loadData);
