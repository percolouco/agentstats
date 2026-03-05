<?php
/**
 * AgentStats API
 * Lit et parse les fichiers JSONL des sessions OpenClaw.
 * Retourne du JSON exploitable par le dashboard.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

// ─── Configuration ──────────────────────────────────────────────────────────

define('AGENTS_BASE_DIR', '/home/perco/.openclaw/agents');

// Agents à afficher avec leur nom lisible
const AGENTS = [
    'assistant' => 'Albert',
    'luca'      => 'Luca',
    'clara'     => 'Clara',
    'qwen'      => 'Qwen',
];

// ─── Fonctions ───────────────────────────────────────────────────────────────

/**
 * Parse un fichier JSONL et retourne les stats d'une session.
 */
function parseSession(string $filepath): ?array {
    $lines = @file($filepath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!$lines) return null;

    $sessionInfo  = null;
    $model        = null;
    $provider     = null;
    $totalInput      = 0;
    $totalOutput     = 0;
    $totalCacheRead  = 0;
    $totalCacheWrite = 0;
    $totalCost       = 0.0;
    $messageCount    = 0;
    $lastTimestamp   = null;

    foreach ($lines as $line) {
        $obj = json_decode($line, true);
        if (!$obj || !isset($obj['type'])) continue;

        switch ($obj['type']) {
            case 'session':
                $sessionInfo = $obj;
                break;

            case 'model_change':
                // Garde le dernier modèle utilisé
                $model    = $obj['modelId'] ?? $model;
                $provider = $obj['provider'] ?? $provider;
                break;

            case 'message':
                $msg = $obj['message'] ?? [];
                if (($msg['role'] ?? '') === 'assistant' && isset($msg['usage'])) {
                    $usage = $msg['usage'];
                    $totalInput      += $usage['input']      ?? 0;
                    $totalOutput     += $usage['output']     ?? 0;
                    $totalCacheRead  += $usage['cacheRead']  ?? 0;
                    $totalCacheWrite += $usage['cacheWrite'] ?? 0;
                    $totalCost       += $usage['cost']['total'] ?? 0.0;
                    $messageCount++;

                    // Récupère le modèle depuis le message si dispo
                    if (!empty($msg['model']))    $model    = $msg['model'];
                    if (!empty($msg['provider'])) $provider = $msg['provider'];

                    // Timestamp du dernier message
                    if (!empty($obj['timestamp'])) {
                        $lastTimestamp = $obj['timestamp'];
                    }
                }
                break;
        }
    }

    if (!$sessionInfo) return null;

    $startTs = $sessionInfo['timestamp'] ?? null;
    $duration = null;
    if ($startTs && $lastTimestamp) {
        $start = strtotime($startTs);
        $end   = strtotime($lastTimestamp);
        if ($start && $end && $end >= $start) {
            $duration = $end - $start; // secondes
        }
    }

    return [
        'id'           => $sessionInfo['id'] ?? basename($filepath, '.jsonl'),
        'timestamp'    => $startTs,
        'lastActivity' => $lastTimestamp,
        'duration'     => $duration,
        'model'        => $model,
        'provider'     => $provider,
        'tokens'       => [
            'input'      => $totalInput,
            'output'     => $totalOutput,
            'cacheRead'  => $totalCacheRead,
            'cacheWrite' => $totalCacheWrite,
            'cache'      => $totalCacheRead + $totalCacheWrite,
            // context = tout ce qui a été envoyé au modèle (nouveau + depuis cache)
            'context'    => $totalInput + $totalCacheRead + $totalCacheWrite,
            'total'      => $totalInput + $totalOutput,
        ],
        'cost'         => round($totalCost, 6),
        'messages'     => $messageCount,
    ];
}

/**
 * Retourne toutes les stats pour un agent donné.
 */
function getAgentStats(string $agentId, string $agentName): array {
    $sessionsDir = AGENTS_BASE_DIR . '/' . $agentId . '/sessions';
    $files = glob($sessionsDir . '/*.jsonl');

    $sessions        = [];
    $totalInput      = 0;
    $totalOutput     = 0;
    $totalCacheRead  = 0;
    $totalCacheWrite = 0;
    $totalCost       = 0.0;
    $totalMessages   = 0;
    $models          = [];

    if ($files) {
        // Trie par date de modification (plus récent en premier)
        usort($files, fn($a, $b) => filemtime($b) - filemtime($a));

        foreach ($files as $file) {
            // Ignore les fichiers .lock
            if (str_ends_with($file, '.lock')) continue;

            $session = parseSession($file);
            if (!$session) continue;

            $sessions[]      = $session;
            $totalInput      += $session['tokens']['input'];
            $totalOutput     += $session['tokens']['output'];
            $totalCacheRead  += $session['tokens']['cacheRead'];
            $totalCacheWrite += $session['tokens']['cacheWrite'];
            $totalCost       += $session['cost'];
            $totalMessages   += $session['messages'];

            if ($session['model']) {
                $models[$session['model']] = ($models[$session['model']] ?? 0) + 1;
            }
        }
    }

    // Modèle le plus utilisé
    arsort($models);
    $primaryModel = array_key_first($models);

    return [
        'id'       => $agentId,
        'name'     => $agentName,
        'model'    => $primaryModel,
        'models'   => $models,
        'totals'   => [
            'input'      => $totalInput,
            'output'     => $totalOutput,
            'cacheRead'  => $totalCacheRead,
            'cacheWrite' => $totalCacheWrite,
            'cache'      => $totalCacheRead + $totalCacheWrite,
            'context'    => $totalInput + $totalCacheRead + $totalCacheWrite,
            'total'      => $totalInput + $totalOutput,
            'cost'     => round($totalCost, 4),
            'messages' => $totalMessages,
            'sessions' => count($sessions),
        ],
        'sessions' => $sessions,
    ];
}

// ─── Routage ─────────────────────────────────────────────────────────────────

$action = $_GET['action'] ?? 'all';

try {
    switch ($action) {
        case 'agent':
            $id = $_GET['id'] ?? '';
            if (!isset(AGENTS[$id])) {
                http_response_code(404);
                echo json_encode(['error' => 'Agent introuvable']);
                exit;
            }
            echo json_encode(getAgentStats($id, AGENTS[$id]), JSON_PRETTY_PRINT);
            break;

        case 'all':
        default:
            $agents = [];
            foreach (AGENTS as $id => $name) {
                $agents[] = getAgentStats($id, $name);
            }
            echo json_encode(['agents' => $agents], JSON_PRETTY_PRINT);
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
