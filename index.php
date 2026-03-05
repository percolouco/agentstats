<!DOCTYPE html>
<html lang="fr" class="bg-gray-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgentStats — OpenClaw</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">

<!-- Navbar -->
<nav class="sticky top-0 z-10 bg-gray-950 border-b border-gray-700 px-6 py-3 flex items-center justify-between">
    <span class="flex items-center gap-2 text-lg font-semibold">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-cyan-400" fill="currentColor" viewBox="0 0 16 16">
            <path d="M1 11a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3zm5-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1V2z"/>
        </svg>
        AgentStats
        <span class="text-sm font-normal text-gray-400 ml-1">OpenClaw Token Dashboard</span>
    </span>
    <span class="text-gray-400 text-sm" id="last-updated"></span>
</nav>

<div class="max-w-screen-2xl mx-auto px-4 py-6">

    <!-- Erreur -->
    <div id="error-banner" class="hidden bg-red-900/40 border border-red-700 text-red-300 rounded-lg p-4 mb-4 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
        </svg>
        <span id="error-msg"></span>
    </div>

    <!-- Loading -->
    <div id="loading" class="text-center py-20 text-gray-400">
        <div class="inline-block animate-spin rounded-full h-10 w-10 border-2 border-cyan-400 border-t-transparent mb-4"></div>
        <p>Chargement des statistiques…</p>
    </div>

    <!-- Dashboard -->
    <div id="dashboard" class="hidden">

        <!-- Résumé global -->
        <div class="bg-gray-800 border border-gray-700 rounded-lg px-5 py-3 mb-6 flex flex-wrap gap-6 items-center"
             id="global-summary">
        </div>

        <!-- Cards par agent -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6" id="agent-cards"></div>

        <!-- Graphiques -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-6">
            <div class="lg:col-span-7 bg-gray-800 border border-gray-700 rounded-lg">
                <div class="px-4 py-3 border-b border-gray-700 text-cyan-400 font-semibold text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M4 11H2v3h2v-3zm5-4H7v7h2V7zm5-5h-2v12h2V2zm-2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1h-2zM6 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm-5 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3z"/>
                    </svg>
                    Tokens par agent
                </div>
                <div class="p-4">
                    <canvas id="chart-tokens" height="150"></canvas>
                </div>
            </div>
            <div class="lg:col-span-5 bg-gray-800 border border-gray-700 rounded-lg">
                <div class="px-4 py-3 border-b border-gray-700 text-cyan-400 font-semibold text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M7.068.727c.243-.97 1.62-.97 1.864 0l.071.286a.96.96 0 0 0 1.622.434l.205-.211c.695-.719 1.888-.03 1.613.931l-.08.284a.96.96 0 0 0 1.187 1.187l.283-.081c.96-.275 1.65.918.931 1.613l-.211.205a.96.96 0 0 0 .434 1.622l.286.071c.97.243.97 1.62 0 1.864l-.286.071a.96.96 0 0 0-.434 1.622l.211.205c.719.695.03 1.888-.931 1.613l-.284-.08a.96.96 0 0 0-1.187 1.187l.081.283c.275.96-.918 1.65-1.613.931l-.205-.211a.96.96 0 0 0-1.622.434l-.071.286c-.243.97-1.62.97-1.864 0l-.071-.286a.96.96 0 0 0-1.622-.434l-.205.211c-.695.719-1.888.03-1.613-.931l.08-.284a.96.96 0 0 0-1.186-1.187l-.284.081c-.96.275-1.65-.918-.931-1.613l.211-.205a.96.96 0 0 0-.434-1.622l-.286-.071c-.97-.243-.97-1.62 0-1.864l.286-.071a.96.96 0 0 0 .434-1.622l-.211-.205c-.719-.695-.03-1.888.931-1.613l.284.08a.96.96 0 0 0 1.187-1.186l-.081-.284c-.275-.96.918-1.65 1.613-.931l.205.211a.96.96 0 0 0 1.622-.434l.071-.286zM12.973 8.5H8.25l-2.834 3.779A4.998 4.998 0 0 0 12.973 8.5zm0-1a4.998 4.998 0 0 0-7.557-3.779l2.834 3.779h4.723zM5.048 3.967l-.087.065zm-.431.355A4.984 4.984 0 0 0 3.002 8c0 1.455.588 2.773 1.535 3.725L7.172 8 4.617 4.322zm.344 7.646.087.065z"/>
                    </svg>
                    Répartition des coûts
                </div>
                <div class="p-4 flex items-center justify-center">
                    <canvas id="chart-cost" height="160"></canvas>
                </div>
            </div>
        </div>

        <!-- Tableau sessions -->
        <div class="bg-gray-800 border border-gray-700 rounded-lg">
            <div class="px-4 py-3 border-b border-gray-700 flex items-center justify-between">
                <span class="text-cyan-400 font-semibold text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
                    </svg>
                    Historique des sessions
                </span>
                <select id="filter-agent"
                        class="bg-gray-700 border border-gray-600 text-gray-200 text-xs rounded px-3 py-1 focus:outline-none focus:border-cyan-500">
                    <option value="">Tous les agents</option>
                </select>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-400 text-xs uppercase tracking-wider border-b border-gray-700">
                            <th class="px-4 py-2 text-left font-medium">Agent</th>
                            <th class="px-4 py-2 text-left font-medium">Date</th>
                            <th class="px-4 py-2 text-left font-medium">Durée</th>
                            <th class="px-4 py-2 text-left font-medium">Modèle</th>
                            <th class="px-4 py-2 text-right font-medium" title="Nouveaux tokens envoyés (hors cache)">Input ⓘ</th>
                            <th class="px-4 py-2 text-right font-medium">Output</th>
                            <th class="px-4 py-2 text-right font-medium" title="Tokens relus depuis le cache Anthropic">Cache read ⓘ</th>
                            <th class="px-4 py-2 text-right font-medium" title="Contexte total = input + cache read + cache write">Contexte ⓘ</th>
                            <th class="px-4 py-2 text-right font-medium">Coût USD</th>
                            <th class="px-4 py-2 text-right font-medium">Msgs</th>
                        </tr>
                    </thead>
                    <tbody id="sessions-tbody"></tbody>
                </table>
            </div>
        </div>

    </div><!-- /dashboard -->
</div>

<script src="assets/app.js"></script>
</body>
</html>
