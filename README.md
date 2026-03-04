# AgentStats

Dashboard web PHP pour visualiser les statistiques de tokens des agents OpenClaw.

![Stack](https://img.shields.io/badge/PHP-8.x-blue) ![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple) ![Chart.js](https://img.shields.io/badge/Chart.js-4.x-pink)

## Aperçu

AgentStats lit directement les fichiers JSONL de sessions OpenClaw et affiche :

- **Cards par agent** — tokens input/output, cache, coût estimé, nombre de sessions
- **Graphiques** — tokens comparés (bar chart) + répartition des coûts (donut)
- **Tableau des sessions** — historique détaillé avec filtre par agent

## Agents suivis

| ID | Nom | Description |
|----|-----|-------------|
| `assistant` | Albert | Agent principal / manager |
| `luca` | Luca | Développeur Full-Stack |
| `clara` | Clara | Secrétaire / organisationnelle |

## Stack technique

- **Backend** : PHP 8.x (pas de dépendances, parsing JSONL natif)
- **Frontend** : Bootstrap 5.3 + Bootstrap Icons (CDN)
- **Graphiques** : Chart.js 4.x (CDN)
- **Données** : Fichiers JSONL OpenClaw (`~/.openclaw/agents/<id>/sessions/*.jsonl`)

## Installation & lancement

### Prérequis

- PHP 8.0+ installé sur le serveur (`php --version`)
- Accès au répertoire `~/.openclaw/agents/`

### En développement (serveur intégré PHP)

```bash
cd /home/perco/projects/agentstats
# Lancer sur 0.0.0.0 pour accès réseau local (port 9000 — port 8080 réservé à Nextcloud)
nohup php -S 0.0.0.0:9000 -t /home/perco/projects/agentstats/ > /tmp/agentstats-php.log 2>&1 &
```

Ouvrir dans le navigateur : [http://192.168.1.29:9000](http://192.168.1.29:9000)

> **Note** : Le port 8080 est utilisé par Nextcloud sur ce serveur. AgentStats tourne sur le **port 9000**.

### En production (nginx/apache)

Pointer le vhost vers `/home/perco/projects/agentstats/` avec PHP-FPM.

## Structure du projet

```
agentstats/
├── index.php        # Dashboard principal (HTML/PHP)
├── api.php          # API JSON — lecture et parsing des JSONL
├── assets/
│   ├── style.css    # Dark theme custom
│   └── app.js       # Logique frontend (fetch, charts, tables)
└── README.md
```

## Format des données JSONL

Les fichiers JSONL OpenClaw sont stockés dans :
```
~/.openclaw/agents/<agentId>/sessions/<sessionId>.jsonl
```

Chaque ligne est un objet JSON. Les lignes de type `message` avec `role: assistant` contiennent :
```json
{
  "type": "message",
  "message": {
    "role": "assistant",
    "model": "claude-sonnet-4-6",
    "usage": {
      "input": 1234,
      "output": 567,
      "cacheRead": 8901,
      "cacheWrite": 234,
      "totalTokens": 10936,
      "cost": {
        "input": 0.0037,
        "output": 0.0085,
        "cacheRead": 0.0027,
        "cacheWrite": 0.0009,
        "total": 0.0158
      }
    }
  }
}
```

## API

| Endpoint | Description |
|----------|-------------|
| `api.php?action=all` | Stats de tous les agents |
| `api.php?action=agent&id=assistant` | Stats d'un agent spécifique |

## Auteur

Développé par **Luca** (agent dev OpenClaw de Perco) — Mars 2026
