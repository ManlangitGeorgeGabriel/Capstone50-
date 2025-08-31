<?php
session_start();

header('Content-Type: text/html; charset=utf-8');

const DATA_FILE = __DIR__ . '/data.json';

if (!file_exists(DATA_FILE)) {
    $initialData = [
        'teams' => [],
        'players' => [],
        'matches' => [],
        'leagues' => ['Premier League', 'Championship', 'Cup Tournament'],
    ];
    file_put_contents(DATA_FILE, json_encode($initialData, JSON_PRETTY_PRINT));
}

if (php_sapi_name() !== 'cli' && isset($_SERVER['REQUEST_METHOD']) && isset($_GET['api'])) {
    header('Content-Type: application/json; charset=utf-8');
    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            apiGetData();
            break;
        case 'POST':
            if (isset($_GET['updateMatch'])) {
                apiUpdateMatchResult();
            } else {
                apiAddEntity();
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            break;
    }
    exit;
}

function readData(): array {
    $json = file_get_contents(DATA_FILE);
    if ($json === false) {
        return ['teams' => [], 'players' => [], 'matches' => [], 'leagues' => []];
    }
    return json_decode($json, true) ?: ['teams' => [], 'players' => [], 'matches' => [], 'leagues' => []];
}

function saveData(array $data): bool {
    $jsonData = json_encode($data, JSON_PRETTY_PRINT);
    if ($jsonData === false) return false;
    return file_put_contents(DATA_FILE, $jsonData, LOCK_EX) !== false;
}

function sanitizeInput($data) {
    return trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
}

function calcTeamStandings(&$data) {
    foreach ($data['teams'] as &$team) {
        $team['matchesPlayed'] = 0;
        $team['wins'] = 0;
        $team['draws'] = 0;
        $team['losses'] = 0;
        $team['points'] = 0;
    }
    unset($team);

    foreach ($data['matches'] as $match) {
        $homeIndex = findTeamIndexByName($data['teams'], $match['home']);
        $awayIndex = findTeamIndexByName($data['teams'], $match['away']);
        if ($homeIndex === null || $awayIndex === null) continue;

        $home = &$data['teams'][$homeIndex];
        $away = &$data['teams'][$awayIndex];

        $home['matchesPlayed']++;
        $away['matchesPlayed']++;

        if (isset($match['homeGoals']) && isset($match['awayGoals']) && $match['homeGoals'] !== null && $match['awayGoals'] !== null) {
            $hg = intval($match['homeGoals']);
            $ag = intval($match['awayGoals']);
            if ($hg > $ag) {
                $home['wins']++;
                $away['losses']++;
                $home['points'] += 3;
            } elseif ($hg < $ag) {
                $away['wins']++;
                $home['losses']++;
                $away['points'] += 3;
            } else {
                $home['draws']++;
                $away['draws']++;
                $home['points'] += 1;
                $away['points'] += 1;
            }
        }
    }
}

function findTeamIndexByName($teams, $name) {
    foreach ($teams as $i => $team) {
        if (strcasecmp($team['name'], $name) === 0) return $i;
    }
    return null;
}

function recalcPlayerStats(&$data) {
    foreach ($data['players'] as &$player) {
        $player['goals'] = 0;
        $player['matchesPlayed'] = 0;
        $player['averageGoals'] = 0.0;
        if (!isset($player['fitness'])) $player['fitness'] = 0;
        if (!isset($player['injuryRisk'])) $player['injuryRisk'] = 0;
        if (!isset($player['readiness'])) $player['readiness'] = 0;
    }
    unset($player);

    foreach ($data['matches'] as $match) {
        if (!isset($match['homeGoals']) || !isset($match['awayGoals']) || $match['homeGoals'] === null || $match['awayGoals'] === null) continue;

        $homeGoals = intval($match['homeGoals']);
        $awayGoals = intval($match['awayGoals']);

        $homePlayersIdx = [];
        $awayPlayersIdx = [];
        foreach ($data['players'] as $i => $p) {
            if (strcasecmp($p['team'], $match['home']) === 0) $homePlayersIdx[] = $i;
            if (strcasecmp($p['team'], $match['away']) === 0) $awayPlayersIdx[] = $i;
        }

        for ($i = 0; $i < $homeGoals; $i++) {
            if (count($homePlayersIdx) === 0) break;
            $rndKey = $homePlayersIdx[array_rand($homePlayersIdx)];
            $data['players'][$rndKey]['goals']++;
            $data['players'][$rndKey]['matchesPlayed']++;
        }

        foreach ($homePlayersIdx as $idx) {
            if ($data['players'][$idx]['matchesPlayed'] === 0) {
                $data['players'][$idx]['matchesPlayed'] = 1;
            }
        }

        for ($i = 0; $i < $awayGoals; $i++) {
            if (count($awayPlayersIdx) === 0) break;
            $rndKey = $awayPlayersIdx[array_rand($awayPlayersIdx)];
            $data['players'][$rndKey]['goals']++;
            $data['players'][$rndKey]['matchesPlayed']++;
        }

        foreach ($awayPlayersIdx as $idx) {
            if ($data['players'][$idx]['matchesPlayed'] === 0) {
                $data['players'][$idx]['matchesPlayed'] = 1;
            }
        }
    }

    foreach ($data['players'] as &$player) {
        if ($player['matchesPlayed'] > 0) {
            $player['averageGoals'] = round($player['goals'] / $player['matchesPlayed'], 2);
        } else {
            $player['averageGoals'] = 0.0;
        }
    }
    unset($player);
}

function apiGetData() {
    $data = readData();
    calcTeamStandings($data);
    recalcPlayerStats($data);

    $leagueTeamsMap = [];
    foreach($data['leagues'] as $league) {
        $leagueTeamsMap[$league] = [];
    }
    if (count($data['leagues']) > 0) {
        $leagueTeamsMap[$data['leagues'][0]] = array_map(fn($team) => $team['name'], $data['teams']);
    }

    $dataFile = DATA_FILE;
    clearstatcache(true, $dataFile);
    $data['systemHealth'] = [
        'dataFileSizeBytes' => filesize($dataFile),
        'dataFileLastModified' => filemtime($dataFile),
        'phpVersion' => phpversion(),
        'serverOS' => PHP_OS,
        'freeDiskSpaceBytes' => disk_free_space(__DIR__),
    ];

    $data['leagueTeamsMap'] = $leagueTeamsMap;

    echo json_encode($data);
}

function apiAddEntity() {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['entity']) || !isset($input['data'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request payload']);
        return;
    }
    $entity = $input['entity'];
    $dataIn = $input['data'];

    if ($entity === 'playerHealth') {
        $playerName = sanitizeInput($dataIn['name'] ?? '');
        if (!$playerName) {
            http_response_code(400);
            echo json_encode(['error' => 'Player name is required']);
            return;
        }
        $fitness = is_numeric($dataIn['fitness']) ? max(0, min(100, intval($dataIn['fitness']))) : null;
        $injuryRisk = is_numeric($dataIn['injuryRisk']) ? max(0, min(100, intval($dataIn['injuryRisk']))) : null;
        $readiness = is_numeric($dataIn['readiness']) ? max(0, min(100, intval($dataIn['readiness']))) : null;

        if ($fitness === null || $injuryRisk === null || $readiness === null) {
            http_response_code(400);
            echo json_encode(['error' => 'All health metrics (fitness, injuryRisk, readiness) are required']);
            return;
        }

        $data = readData();
        $found = false;
        foreach($data['players'] as &$player) {
            if (strcasecmp($player['name'], $playerName) === 0) {
                $player['fitness'] = $fitness;
                $player['injuryRisk'] = $injuryRisk;
                $player['readiness'] = $readiness;
                $found = true;
                break;
            }
        }
        unset($player);

        if (!$found) {
            http_response_code(404);
            echo json_encode(['error' => 'Player not found']);
            return;
        }

        if (saveData($data)) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update player health data']);
        }
        return;
    }

    $data = readData();

    switch ($entity) {
        case 'team':
            $name = sanitizeInput($dataIn['name'] ?? '');
            if (!$name) {
                http_response_code(400);
                echo json_encode(['error' => 'Team name is required']);
                return;
            }
            foreach ($data['teams'] as $t) {
                if (strcasecmp($t['name'], $name) === 0) {
                    http_response_code(409);
                    echo json_encode(['error' => 'Team already exists']);
                    return;
                }
            }
            $data['teams'][] = ['name' => $name, 'matchesPlayed' => 0, 'wins' => 0, 'draws' => 0, 'losses' => 0, 'points' => 0];
            break;

        case 'player':
            $name = sanitizeInput($dataIn['name'] ?? '');
            $team = sanitizeInput($dataIn['team'] ?? '');
            if (!$name || !$team) {
                http_response_code(400);
                echo json_encode(['error' => 'Player name and team are required']);
                return;
            }
            $teamExists = false;
            foreach ($data['teams'] as $t) {
                if (strcasecmp($t['name'], $team) === 0) {
                    $teamExists = true;
                    break;
                }
            }
            if (!$teamExists) {
                http_response_code(400);
                echo json_encode(['error' => 'Team does not exist']);
                return;
            }
            foreach ($data['players'] as $p) {
                if (strcasecmp($p['name'], $name) === 0) {
                    http_response_code(409);
                    echo json_encode(['error' => 'Player already exists']);
                    return;
                }
            }
            $data['players'][] = ['name' => $name, 'team' => $team, 'goals' => 0, 'matchesPlayed' => 0, 'averageGoals' => 0.0, 'fitness' => 0, 'injuryRisk' => 0, 'readiness' => 0];
            break;

        case 'match':
            $home = sanitizeInput($dataIn['home'] ?? '');
            $away = sanitizeInput($dataIn['away'] ?? '');
            $date = sanitizeInput($dataIn['date'] ?? '');
            if (!$home || !$away || !$date) {
                http_response_code(400);
                echo json_encode(['error' => 'Home team, away team, and date are required']);
                return;
            }
            if ($home === $away) {
                http_response_code(400);
                echo json_encode(['error' => 'Home and away teams must be different']);
                return;
            }
            $teamNames = array_map(fn($t) => strtolower($t['name']), $data['teams']);
            if (!in_array(strtolower($home), $teamNames) || !in_array(strtolower($away), $teamNames)) {
                http_response_code(400);
                echo json_encode(['error' => 'One or both teams do not exist']);
                return;
            }
            $data['matches'][] = ['home' => $home, 'away' => $away, 'date' => $date, 'homeGoals' => null, 'awayGoals' => null];
            break;

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid entity type']);
            return;
    }

    calcTeamStandings($data);
    recalcPlayerStats($data);

    if (saveData($data)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to save data']);
    }
}

function apiUpdateMatchResult() {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['matchIndex']) || !isset($input['homeGoals']) || !isset($input['awayGoals'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request payload']);
        return;
    }

    $matchIndex = intval($input['matchIndex']);
    $homeGoals = intval($input['homeGoals']);
    $awayGoals = intval($input['awayGoals']);
    if ($homeGoals < 0 || $awayGoals < 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Goals cannot be negative']);
        return;
    }

    $data = readData();
    if (!isset($data['matches'][$matchIndex])) {
        http_response_code(404);
        echo json_encode(['error' => 'Match not found']);
        return;
    }

    $data['matches'][$matchIndex]['homeGoals'] = $homeGoals;
    $data['matches'][$matchIndex]['awayGoals'] = $awayGoals;

    calcTeamStandings($data);
    recalcPlayerStats($data);

    if (saveData($data)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update match result']);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Sports Management & Analytics Admin</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');
* {
  box-sizing: border-box;
}
body {
  margin: 0;
  font-family: 'Montserrat', sans-serif;
  background: #f4f8fb;
  color: #333;
  display: flex;
  height: 100vh;
  overflow: hidden;
}
.sr-only {
  position: absolute !important;
  width: 1px !important;
  height: 1px !important;
  padding: 0 !important;
  margin: -1px !important;
  overflow: hidden !important;
  clip: rect(0,0,0,0) !important;
  border: 0 !important;
}
.sidebar {
  width: 240px;
  background: #1e3a8a;
  color: #e0e7ff;
  display: flex;
  flex-direction: column;
  padding: 20px 0;
  flex-shrink: 0;
}
.sidebar h2 {
  font-weight: 700;
  font-size: 1.8rem;
  text-align: center;
  margin-bottom: 1.5rem;
  letter-spacing: 1px;
  user-select: none;
}
.nav-links {
  list-style: none;
  padding: 0;
  margin: 0;
  flex-grow: 1;
}
.nav-links li {
  margin: 1rem 0;
}
.nav-links a {
  color: #e0e7ff;
  text-decoration: none;
  display: flex;
  align-items: center;
  font-weight: 600;
  padding: 10px 24px;
  transition: background 0.3s, transform 0.15s;
  border-radius: 6px;
}
.nav-links a:hover, .nav-links a.active {
  background: #3b60d3;
  transform: translateX(4px);
  box-shadow: 0 4px 10px -3px rgba(59, 96, 211, 0.75);
}
.nav-links a svg {
  margin-right: 12px;
  fill: #cbd5e1;
}
.main-content {
  flex-grow: 1;
  padding: 20px 30px;
  overflow-y: auto;
  background: #fff;
  display: flex;
  flex-direction: column;
  gap: 24px;
}
header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 2px solid #e2e8f0;
  padding-bottom: 10px;
}
header h1 {
  font-weight: 700;
  font-size: 1.6rem;
  color: #1e293b;
}
header .profile {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  user-select: none;
}
header .profile img {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 2px solid #3b82f6;
  object-fit: cover;
}
header .profile span {
  font-weight: 600;
  color: #1e293b;
}
.cards {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}
.card {
  background: #f9fafb;
  border-radius: 12px;
  padding: 20px 24px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  flex: 1 1 220px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}
.card h3 {
  margin: 0 0 10px;
  font-weight: 600;
  font-size: 1.1rem;
  color: #4b5563;
}
.card .value {
  font-size: 2.4rem;
  font-weight: 700;
  color: #1e3a8a;
  user-select: text;
}
.tabs {
  display: flex;
  gap: 24px;
  border-bottom: 2px solid #e2e8f0;
}
.tab {
  padding: 12px 24px;
  font-weight: 600;
  cursor: pointer;
  user-select: none;
  color: #475569;
  border-bottom: 3px solid transparent;
  transition: color 0.3s, border-color 0.3s;
}
.tab.active {
  color: #1e40af;
  border-color: #1e40af;
}
.tab-content {
  display: none;
  flex-direction: column;
  gap: 24px;
}
.tab-content.active {
  display: flex;
}
.analytics-section {
  background: #f9fafb;
  border-radius: 12px;
  padding: 20px 24px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  flex-grow: 1;
  display: flex;
  flex-direction: column;
}
.analytics-section h2 {
  margin: 0 0 16px;
  font-weight: 700;
  color: #1e293b;
}
.charts {
  display: flex;
  gap: 40px;
  flex-wrap: wrap;
}
.chart-container {
  background: white;
  border-radius: 12px;
  padding: 16px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  flex: 1 1 400px;
}
form {
  display: flex;
  flex-direction: column;
  gap: 12px;
  max-width: 320px;
}
label {
  font-weight: 600;
  margin-bottom: 4px;
  color: #374151;
}
input, select, button {
  font-family: inherit;
}
input, select {
  padding: 8px 12px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 1rem;
  transition: border-color 0.3s;
}
input:focus, select:focus {
  border-color: #3b82f6;
  outline: none;
  box-shadow: 0 0 5px rgba(59, 130, 246, 0.5);
}
button {
  background: #3b82f6;
  border: none;
  color: white;
  padding: 10px 18px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.3s;
  user-select: none;
}
button:hover {
  background: #2563eb;
}
table {
  border-collapse: collapse;
  width: 100%;
}
th, td {
  border-bottom: 1px solid #e2e8f0;
  padding: 8px 12px;
  text-align: left;
  font-size: 0.95rem;
}
th {
  background: #f3f4f6;
  font-weight: 600;
  color: #374151;
}
td input[type=number] {
  width: 60px;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
  padding: 4px 6px;
  font-size: 1rem;
}
td input[type=number]:focus {
  border-color: #3b82f6;
  outline: none;
  box-shadow: 0 0 5px rgba(59, 130, 246, 0.5);
}
.admin-cards {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}
.admin-card {
  background: #eef2ff;
  border-radius: 12px;
  padding: 20px 24px;
  box-shadow: 0 2px 8px rgb(99 102 241 / 0.3);
  flex: 1 1 320px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  color: #3730a3;
}
.admin-card h3 {
  margin: 0 0 10px;
  font-weight: 700;
  font-size: 1.2rem;
}
.admin-card p {
  margin: 6px 0;
  font-size: 1rem;
  word-break: break-word;
}
.health-stats {
  display: flex;
  flex-wrap: wrap;
  gap: 16px;
  margin-top: 8px;
}
.health-stat-card {
  background: white;
  border-radius: 12px;
  flex: 1 1 220px;
  padding: 16px;
  box-shadow: 0 0 10px rgb(100 116 139 / 0.2);
  text-align: center;
  color: #1e293b;
  user-select: none;
}
.health-stat-card h4 {
  margin: 10px 0 6px;
  font-weight: 600;
}
.health-stat-card .value {
  font-size: 1.5rem;
  font-weight: 700;
  color: #2563eb;
}
.health-chart-container {
  margin-top: 24px;
  max-width: 700px;
  background: white;
  padding: 16px;
  border-radius: 12px;
  box-shadow: 0 0 10px rgba(59, 130, 246, 0.2);
}
@media (max-width: 900px) {
  .cards {
    flex-direction: column;
  }
  .charts {
    flex-direction: column;
  }
  .sidebar {
    display: none;
  }
  body {
    overflow: auto;
  }
  table, th, td {
    font-size: 0.85rem;
  }
  .admin-cards {
    flex-direction: column;
  }
}
</style>
</head>
<body>
<nav class="sidebar" aria-label="Main navigation">
  <h2>League Admin</h2>
  <ul class="nav-links" role="tablist">
    <li><a href="#" class="active tab" id="tab-dashboard" role="tab" aria-controls="content-dashboard" aria-selected="true">
      <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8v-10h-8v10zm0-18v6h8V3h-8z"/></svg>
      Dashboard
    </a></li>
    <li><a href="#" id="tab-teams" class="tab" role="tab" aria-controls="content-teams" aria-selected="false">
      <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2 0-6 1-6 3v3h12v-3c0-2-4-3-6-3zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 2.07 1.97 3.45v3h6v-3c0-2-4-3-6-3z"/></svg>
      Teams
    </a></li>
    <li><a href="#" id="tab-players" class="tab" role="tab" aria-controls="content-players" aria-selected="false">
      <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
      Players
    </a></li>
    <li><a href="#" id="tab-player-health" class="tab" role="tab" aria-controls="content-player-health" aria-selected="false">
      <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" fill="none" stroke="#475569" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 21c-2-3-8-5-8-10a6 6 0 0 1 12 0c0 5-6 7-6 10z"/></svg>
      Player Health
    </a></li>
    <li><a href="#" id="tab-matches" class="tab" role="tab" aria-controls="content-matches" aria-selected="false">
      <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 0 24 24"><path d="M21 3H3c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 19H5v-2h4v2zm10-6h-8V7h8v6z"/></svg>
      Matches
    </a></li>
    <li><a href="#" id="tab-analytics" class="tab" role="tab" aria-controls="content-analytics" aria-selected="false">
      <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 0 24 24"><path d="M3 17h3v-7H3v7zM10 17h3v-4h-3v4zM17 17h3v-10h-3v10z"/></svg>
      Analytics
    </a></li>
    <li><a href="#" id="tab-admin" class="tab" role="tab" aria-controls="content-admin" aria-selected="false">
      <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" fill="none" stroke="#e0e7ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-settings" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/></svg>
      Admin
    </a></li>
  </ul>
  <div style="padding: 20px; font-size: 0.85rem; color: #a5b4fc; user-select: none;">© 2024 League Admin</div>
</nav>

<main class="main-content" role="main">
  <header>
    <h1>Dashboard</h1>
    <div class="profile" tabindex="0" aria-label="Admin profile">
      <img src="https://avatars.dicebear.com/api/male/admin.svg" alt="Admin avatar" />
      <span>Admin</span>
    </div>
  </header>

  <section id="content-dashboard" class="tab-content active" role="tabpanel" aria-labelledby="tab-dashboard">
    <section class="cards" aria-label="Summary statistics">
      <article class="card" aria-live="polite">
        <h3>Total Teams</h3>
        <div class="value" id="total-teams">0</div>
      </article>
      <article class="card" aria-live="polite">
        <h3>Total Players</h3>
        <div class="value" id="total-players">0</div>
      </article>
      <article class="card" aria-live="polite">
        <h3>Upcoming Matches</h3>
        <div class="value" id="upcoming-matches">0</div>
      </article>
      <article class="card" aria-live="polite">
        <h3>Active Leagues</h3>
        <div class="value" id="active-leagues">0</div>
      </article>
    </section>
  </section>

  <section id="content-teams" class="tab-content" role="tabpanel" aria-labelledby="tab-teams">
    <h2>Team Standings</h2>
    <table id="standings-table" aria-label="League standings table" style="margin-bottom: 24px;">
      <thead>
        <tr>
          <th>Rank</th>
          <th>Team</th>
          <th>Played</th>
          <th>Wins</th>
          <th>Draws</th>
          <th>Losses</th>
          <th>Points</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    <div class="chart-container" style="max-width: 700px;">
      <canvas id="teams-points-chart" aria-label="Bar chart of team points standings" role="img"></canvas>
    </div>
    <form id="team-form" aria-label="Add new team form" style="margin-top: 24px;">
      <h3>Add New Team</h3>
      <label for="team-name">Team Name</label>
      <input type="text" id="team-name" name="teamName" required autocomplete="off" />
      <button type="submit">Add Team</button>
    </form>
  </section>

  <section id="content-players" class="tab-content" role="tabpanel" aria-labelledby="tab-players">
    <h2>Players by Team</h2>
    <label for="player-team-select">Select Team</label>
    <select id="player-team-select" aria-controls="players-table" aria-label="Select team to view players">
      <option value="" disabled selected>Select a team</option>
    </select>
    <table id="players-table" aria-label="Players list for selected team" style="margin-top: 16px; display:none;">
      <thead>
        <tr>
          <th>Player Name</th>
          <th>Goals</th>
          <th>Matches Played</th>
          <th>Avg. Goals</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    <form id="player-form" aria-label="Add new player form" style="margin-top: 24px;">
      <h3>Add New Player</h3>
      <label for="player-name">Player Name</label>
      <input type="text" id="player-name" name="playerName" required autocomplete="off" />
      <label for="player-team">Team</label>
      <select id="player-team" name="playerTeam" required>
        <option value="" disabled selected>Select team</option>
      </select>
      <button type="submit">Add Player</button>
    </form>
  </section>

  <section id="content-player-health" class="tab-content" role="tabpanel" aria-labelledby="tab-player-health" style="max-width: 400px;">
    <h2>Player Health Management</h2>
    <form id="player-health-form" aria-label="Update player health form" style="margin-top: 24px;">
      <label for="health-player-select">Select Player</label>
      <select id="health-player-select" required>
        <option value="" disabled selected>Select a player</option>
      </select>
      <label for="health-fitness">Fitness (0-100)</label>
      <input type="number" id="health-fitness" min="0" max="100" required />
      <label for="health-injury-risk">Injury Risk (0-100)</label>
      <input type="number" id="health-injury-risk" min="0" max="100" required />
      <label for="health-readiness">Readiness (0-100)</label>
      <input type="number" id="health-readiness" min="0" max="100" required />
      <button type="submit">Update Health</button>
    </form>
  </section>

  <section id="content-matches" class="tab-content" role="tabpanel" aria-labelledby="tab-matches" style="max-width: 700px;">
    <h2>Matches</h2>
    <table id="matches-table" aria-label="List of matches with results" style="margin-bottom:24px;">
      <thead>
        <tr>
          <th>Date</th>
          <th>Home Team</th>
          <th>Home Goals</th>
          <th>Away Team</th>
          <th>Away Goals</th>
          <th>Update</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    <form id="match-form" aria-label="Add new match form">
      <h3>Add New Match</h3>
      <label for="match-home">Home Team</label>
      <select id="match-home" name="matchHome" required>
        <option value="" disabled selected>Select team</option>
      </select>
      <label for="match-away">Away Team</label>
      <select id="match-away" name="matchAway" required>
        <option value="" disabled selected>Select team</option>
      </select>
      <label for="match-date">Match Date</label>
      <input type="date" id="match-date" name="matchDate" required />
      <button type="submit">Add Match</button>
    </form>
  </section>

  <section id="content-analytics" class="tab-content" role="tabpanel" aria-labelledby="tab-analytics">
    <h2>Player Performance Analytics</h2>
    <div class="charts">
      <div class="chart-container" style="max-width: 600px;">
        <canvas id="player-goals-chart" aria-label="Bar chart displaying goals scored by top players" role="img"></canvas>
        <div id="player-goals-stats" style="margin-top: 12px; font-size: 1rem; color: #1e293b;"></div>
      </div>
      <div class="chart-container" style="max-width: 600px;">
        <canvas id="teams-matches-chart" aria-label="Pie chart showing distribution of matches played among teams" role="img"></canvas>
      </div>
    </div>
  </section>

  <section id="content-admin" class="tab-content" role="tabpanel" aria-labelledby="tab-admin">
    <h2>Admin Overview</h2>

    <section aria-label="League Overview" class="admin-cards">
      <article class="admin-card" aria-live="polite">
        <h3>Leagues Summary</h3>
        <p><strong>Total Leagues:</strong> <span id="league-total">0</span></p>
        <ul id="league-list" style="margin:0; padding-left: 1.2rem; color: #4b5563;"></ul>
      </article>

      <article class="admin-card" aria-live="polite">
        <h3>Teams per League</h3>
        <div id="teams-per-league-list" style="margin-top:8px; color: #4b5563;"></div>
      </article>
    </section>

    <section aria-label="Athlete Health Analytics" style="margin-top: 32px;">
      <h3>Athlete Health Analytics</h3>
      <div class="health-stats" id="athlete-health-cards"></div>
      <div class="health-chart-container">
        <canvas id="athlete-health-chart" aria-label="Connected scatterplot showing athlete health metrics" role="img"></canvas>
      </div>
    </section>
  </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
"use strict";

const tabs = document.querySelectorAll('.tab');
const tabContents = document.querySelectorAll('.tab-content');
const headerTitle = document.querySelector('header h1');

let teams = [];
let players = [];
let matches = [];
let leagues = [];
let systemHealth = null;
let leagueTeamsMap = {};

const totalTeamsEl = document.getElementById('total-teams');
const totalPlayersEl = document.getElementById('total-players');
const upcomingMatchesEl = document.getElementById('upcoming-matches');
const activeLeaguesEl = document.getElementById('active-leagues');

const standingsTableBody = document.querySelector('#standings-table tbody');
const teamsPointsChartCtx = document.getElementById('teams-points-chart').getContext('2d');
const teamForm = document.getElementById('team-form');

const playerTeamSelect = document.getElementById('player-team-select');
const playersTable = document.getElementById('players-table');
const playersTableBody = playersTable.querySelector('tbody');
const addPlayerForm = document.getElementById('player-form');
const addPlayerTeamSelect = document.getElementById('player-team');

const matchesTableBody = document.getElementById('matches-table').querySelector('tbody');
const addMatchForm = document.getElementById('match-form');
const matchHomeSelect = document.getElementById('match-home');
const matchAwaySelect = document.getElementById('match-away');

const playerGoalsCtx = document.getElementById('player-goals-chart').getContext('2d');
const playerGoalsStatsDiv = document.getElementById('player-goals-stats');
const teamsMatchesCtx = document.getElementById('teams-matches-chart').getContext('2d');

const leagueTotalEl = document.getElementById('league-total');
const leagueListEl = document.getElementById('league-list');
const teamsPerLeagueList = document.getElementById('teams-per-league-list');
const athleteHealthCardsDiv = document.getElementById('athlete-health-cards');
const athleteHealthChartCtx = document.getElementById('athlete-health-chart').getContext('2d');

const healthPlayerSelect = document.getElementById('health-player-select');
const healthFitnessInput = document.getElementById('health-fitness');
const healthInjuryRiskInput = document.getElementById('health-injury-risk');
const healthReadinessInput = document.getElementById('health-readiness');
const playerHealthForm = document.getElementById('player-health-form');

let teamsPointsChart, playerGoalsChart, teamsMatchesChart, athleteHealthChart;

init();

async function init() {
    setupTabs();
    await fetchData();
    updateDashboard();
    populateTeamsSelectors();
    populateHealthPlayerSelect();
    setupEventListeners();
    renderStandingsTable();
    renderTeamsPointsChart();
    renderMatchesTable();
    renderPlayersList();
    renderAnalyticsCharts();
    renderAdminView();
}

function setupTabs() {
    tabs.forEach(tab => {
        tab.addEventListener('click', e => {
            e.preventDefault();
            const targetId = tab.id.replace('tab-', 'content-');

            tabs.forEach(t => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('active');
            tab.setAttribute('aria-selected', 'true');

            tabContents.forEach(tc => {
                tc.classList.remove('active');
            });
            const activeContent = document.getElementById(targetId);
            if (activeContent) activeContent.classList.add('active');

            headerTitle.textContent = tab.textContent.trim();
        });
    });
}

async function fetchData() {
    try {
        const res = await fetch('?api=1');
        if (!res.ok) throw new Error('Network response not ok');
        const data = await res.json();
        teams = data.teams || [];
        players = data.players || [];
        matches = data.matches || [];
        leagues = data.leagues || [];
        systemHealth = data.systemHealth || null;
        leagueTeamsMap = data.leagueTeamsMap || {};
    } catch (error) {
        alert('Failed to load data from server: ' + error.message);
    }
}

function updateDashboard() {
    totalTeamsEl.textContent = teams.length;
    totalPlayersEl.textContent = players.length;
    const today = new Date().setHours(0, 0, 0, 0);
    const upcomingCount = matches.filter(m => new Date(m.date).setHours(0, 0, 0, 0) >= today).length;
    upcomingMatchesEl.textContent = upcomingCount;
    activeLeaguesEl.textContent = leagues.length;
}

function populateTeamsSelectors() {
    [playerTeamSelect, addPlayerTeamSelect, matchHomeSelect, matchAwaySelect].forEach(sel => {
        sel.innerHTML = '<option value="" disabled selected>Select team</option>';
    });

    teams.forEach(team => {
        const opt1 = document.createElement('option');
        opt1.value = team.name;
        opt1.textContent = team.name;
        playerTeamSelect.appendChild(opt1);

        const opt2 = document.createElement('option');
        opt2.value = team.name;
        opt2.textContent = team.name;
        addPlayerTeamSelect.appendChild(opt2);

        const opt3 = document.createElement('option');
        opt3.value = team.name;
        opt3.textContent = team.name;
        matchHomeSelect.appendChild(opt3);

        const opt4 = document.createElement('option');
        opt4.value = team.name;
        opt4.textContent = team.name;
        matchAwaySelect.appendChild(opt4);
    });
}

function populateHealthPlayerSelect() {
    healthPlayerSelect.innerHTML = '<option value="" disabled selected>Select a player</option>';
    players.forEach(p => {
        const opt = document.createElement('option');
        opt.value = p.name;
        opt.textContent = p.name + ' (' + p.team + ')';
        healthPlayerSelect.appendChild(opt);
    });
}

function setupEventListeners() {
    teamForm.addEventListener('submit', async e => {
        e.preventDefault();
        const name = teamForm.teamName.value.trim();
        if (!name) return alert('Please enter a team name.');
        const success = await addEntity('team', { name });
        if (success) {
            alert(`Team "${name}" added!`);
            teamForm.reset();
            await refreshDataAndUI();
        }
    });

    playerTeamSelect.addEventListener('change', e => {
        renderPlayersList(e.target.value);
    });

    addPlayerForm.addEventListener('submit', async e => {
        e.preventDefault();
        const name = addPlayerForm.playerName.value.trim();
        const team = addPlayerForm.playerTeam.value;
        if (!name || !team) return alert('Please enter player name and select a team.');
        const success = await addEntity('player', { name, team });
        if (success) {
            alert(`Player "${name}" added to team "${team}"!`);
            addPlayerForm.reset();
            await refreshDataAndUI();
            if (playerTeamSelect.value === team) {
                renderPlayersList(team);
            }
        }
    });

    addMatchForm.addEventListener('submit', async e => {
        e.preventDefault();
        const home = addMatchForm.matchHome.value;
        const away = addMatchForm.matchAway.value;
        const date = addMatchForm.matchDate.value;
        if (!home || !away || !date) return alert('Please fill all match details.');
        if (home === away) return alert('Home and away teams must be different.');
        const success = await addEntity('match', { home, away, date });
        if (success) {
            alert(`Match added: ${home} vs ${away} on ${date}`);
            addMatchForm.reset();
            await refreshDataAndUI();
        }
    });

    matchesTableBody.addEventListener('click', async e => {
        if (e.target && e.target.matches('button.update-match-btn')) {
            const tr = e.target.closest('tr');
            const idx = parseInt(tr.dataset.index, 10);
            const homeGoalsInput = tr.querySelector('.home-goals-input');
            const awayGoalsInput = tr.querySelector('.away-goals-input');
            const homeGoals = parseInt(homeGoalsInput.value);
            const awayGoals = parseInt(awayGoalsInput.value);
            if (isNaN(homeGoals) || homeGoals < 0 || isNaN(awayGoals) || awayGoals < 0) {
                return alert('Please enter valid non-negative goals.');
            }
            await updateMatchResult(idx, homeGoals, awayGoals);
            await refreshDataAndUI();
        }
    });

    playerHealthForm.addEventListener('submit', async e => {
        e.preventDefault();
        const playerName = healthPlayerSelect.value;
        const fitness = parseInt(healthFitnessInput.value, 10);
        const injuryRisk = parseInt(healthInjuryRiskInput.value, 10);
        const readiness = parseInt(healthReadinessInput.value, 10);

        if (!playerName || isNaN(fitness) || isNaN(injuryRisk) || isNaN(readiness)) {
            return alert('Please fill all health fields correctly');
        }

        const success = await fetch('?api=1', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                entity: 'playerHealth',
                data: { name: playerName, fitness, injuryRisk, readiness }
            })
        }).then(res => res.json())
        .then(resp => {
            if (resp.success) {
                alert('Player health data updated successfully');
                return true;
            } else {
                alert('Error: ' + (resp.error || 'Unknown error'));
                return false;
            }
        }).catch(() => {
            alert('Error updating player health data');
            return false;
        });

        if (success) {
            await refreshDataAndUI();
            playerHealthForm.reset();
        }
    });
}

async function addEntity(entity, data) {
    try {
        const res = await fetch('?api=1', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ entity, data })
        });
        const resp = await res.json();
        if (!res.ok) throw new Error(resp.error || 'Error adding ' + entity);
        return true;
    } catch (error) {
        alert(error.message);
        return false;
    }
}

async function updateMatchResult(matchIndex, homeGoals, awayGoals) {
    try {
        const res = await fetch('?api=1&updateMatch=1', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ matchIndex, homeGoals, awayGoals })
        });
        const resp = await res.json();
        if (!res.ok) throw new Error(resp.error || 'Error updating match');
        alert('Match result updated successfully!');
    } catch (error) {
        alert(error.message);
    }
}

function renderStandingsTable() {
    const sortedTeams = [...teams].sort((a, b) => {
        if (b.points !== a.points) return b.points - a.points;
        return b.wins - a.wins;
    });
    standingsTableBody.innerHTML = '';
    sortedTeams.forEach((team, idx) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${idx + 1}</td>
            <td>${team.name}</td>
            <td>${team.matchesPlayed}</td>
            <td>${team.wins}</td>
            <td>${team.draws}</td>
            <td>${team.losses}</td>
            <td>${team.points}</td>
        `;
        standingsTableBody.appendChild(tr);
    });
}

function renderTeamsPointsChart() {
    if (teamsPointsChart) {
        teamsPointsChart.destroy();
    }
    const sorted = [...teams].sort((a, b) => b.points - a.points);
    const labels = sorted.map(t => t.name);
    const points = sorted.map(t => t.points);
    teamsPointsChart = new Chart(teamsPointsChartCtx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Points',
                data: points,
                backgroundColor: '#3b82f6',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            },
            plugins: { legend: { display: false } },
        }
    });
}

function renderPlayersList(selectedTeam) {
    const team = selectedTeam || playerTeamSelect.value;
    if (!team) {
        playersTable.style.display = 'none';
        return;
    }
    const filteredPlayers = players.filter(p => p.team === team);
    playersTableBody.innerHTML = '';
    filteredPlayers.forEach(player => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${player.name}</td>
            <td>${player.goals || 0}</td>
            <td>${player.matchesPlayed || 0}</td>
            <td>${player.averageGoals.toFixed(2)}</td>
        `;
        playersTableBody.appendChild(tr);
    });
    playersTable.style.display = filteredPlayers.length ? 'table' : 'none';
}

function renderMatchesTable() {
    matchesTableBody.innerHTML = '';
    matches.forEach((match, index) => {
        const tr = document.createElement('tr');
        tr.dataset.index = index;

        tr.innerHTML = `
            <td>${match.date}</td>
            <td>${match.home}</td>
            <td><input type="number" min="0" aria-label="Goals scored by home team ${match.home}" class="home-goals-input" value="${match.homeGoals !== null && match.homeGoals !== undefined ? match.homeGoals : ''}"></td>
            <td>${match.away}</td>
            <td><input type="number" min="0" aria-label="Goals scored by away team ${match.away}" class="away-goals-input" value="${match.awayGoals !== null && match.awayGoals !== undefined ? match.awayGoals : ''}"></td>
            <td><button class="update-match-btn" aria-label="Update result for match ${match.home} vs ${match.away} on ${match.date}">Update</button></td>
        `;
        matchesTableBody.appendChild(tr);
    });
}

function renderAnalyticsCharts() {
    if (playerGoalsChart) playerGoalsChart.destroy();
    const sortedPlayers = [...players].sort((a,b) => (b.goals || 0) - (a.goals || 0)).slice(0, 10);
    const pLabels = sortedPlayers.map(p => p.name);
    const pGoals = sortedPlayers.map(p => p.goals || 0);
    playerGoalsChart = new Chart(playerGoalsCtx, {
        type: 'bar',
        data: {
            labels: pLabels,
            datasets: [{
                label: 'Goals Scored',
                data: pGoals,
                backgroundColor: '#3b82f6',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    let totalGoals = pGoals.reduce((acc, val) => acc + val, 0);
    let avgGoals = (totalGoals / (players.length || 1)).toFixed(2);
    playerGoalsStatsDiv.textContent = `Total Goals by Top 10 Players: ${totalGoals} | Average Goals per Player: ${avgGoals}`;

    if (teamsMatchesChart) teamsMatchesChart.destroy();
    const tLabels = teams.map(t => t.name);
    const tMatches = teams.map(t => t.matchesPlayed);
    const colors = ['#3b82f6','#6366f1','#8b5cf6','#ec4899','#f43f5e','#fb7185','#f59e0b','#10b981','#fbbf24','#db2777'];
    const tColors = tLabels.map((_, i) => colors[i % colors.length]);
    teamsMatchesChart = new Chart(teamsMatchesCtx, {
        type: 'pie',
        data: {
            labels: tLabels,
            datasets: [{
                data: tMatches,
                backgroundColor: tColors,
                borderWidth: 1
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'right' } } }
    });
}

function renderAdminView() {
    leagueTotalEl.textContent = leagues.length;
    leagueListEl.innerHTML = '';
    leagues.forEach(league => {
        const li = document.createElement('li');
        li.textContent = league;
        leagueListEl.appendChild(li);
    });
    teamsPerLeagueList.innerHTML = '';
    Object.keys(leagueTeamsMap).forEach(league => {
        const div = document.createElement('div');
        div.style.marginBottom = '12px';
        const teamsCount = leagueTeamsMap[league].length;
        div.innerHTML = `<strong>${league}:</strong> ${teamsCount} team${teamsCount !== 1 ? 's' : ''}`;
        teamsPerLeagueList.appendChild(div);
    });

    athleteHealthCardsDiv.innerHTML = '';
    if (players.length === 0) {
        athleteHealthCardsDiv.innerHTML = '<p>No player data available for health analytics.</p>';
        if(athleteHealthChart) athleteHealthChart.destroy();
        return;
    }

    const healedPlayers = players.filter(p => 'fitness' in p && 'injuryRisk' in p && 'readiness' in p);
    if (healedPlayers.length === 0) {
        athleteHealthCardsDiv.innerHTML = '<p>No player health data available. Use the form below to add.</p>';
        if(athleteHealthChart) athleteHealthChart.destroy();
        return;
    }

    const avgFitness = Math.round(healedPlayers.reduce((acc, p) => acc + p.fitness, 0) / healedPlayers.length);
    const avgInjuryRisk = Math.round(healedPlayers.reduce((acc, p) => acc + p.injuryRisk, 0) / healedPlayers.length);
    const avgReadiness = Math.round(healedPlayers.reduce((acc, p) => acc + p.readiness, 0) / healedPlayers.length);

    const cardData = [
        { label: 'Average Fitness', value: avgFitness + '%', color: '#10b981' },
        { label: 'Average Injury Risk', value: avgInjuryRisk + '%', color: '#ef4444' },
        { label: 'Average Readiness', value: avgReadiness + '%', color: '#3b82f6' },
        { label: 'Athletes with Health Data', value: healedPlayers.length, color: '#6366f1' }
    ];

    cardData.forEach(cd => {
        const card = document.createElement('div');
        card.className = 'health-stat-card';
        card.innerHTML = `<h4>${cd.label}</h4><div class="value" style="color:${cd.color}">${cd.value}</div>`;
        athleteHealthCardsDiv.appendChild(card);
    });

    if (athleteHealthChart) athleteHealthChart.destroy();

    const sortedPlayers = healedPlayers.slice().sort((a,b) => a.name.localeCompare(b.name));
    const dataPoints = sortedPlayers.map(p => ({
        x: p.fitness,
        y: p.readiness,
        playerName: p.name,
        injuryRisk: p.injuryRisk
    }));

    function injuryRiskColor(risk) {
        const r = Math.round((risk / 100) * (220 - 34) + 34);
        const g = Math.round((risk / 100) * (20 - 139) + 139);
        const b = Math.round((risk / 100) * (60 - 34) + 34);
        return `rgb(${r},${g},${b})`;
    }

    athleteHealthChart = new Chart(athleteHealthChartCtx, {
        type: 'scatter',
        data: {
            datasets: [{
                label: 'Players',
                data: dataPoints,
                showLine: true,
                fill: false,
                borderColor: '#3b82f6',
                backgroundColor: dataPoints.map(p => injuryRiskColor(p.injuryRisk)),
                pointRadius: 8,
                pointHoverRadius: 12,
                borderWidth: 2,
                lineTension: 0
            }]
        },
        options: {
            responsive: true,
            parsing: false,
            scales: {
                x: {
                    type: 'linear',
                    position: 'bottom',
                    title: {
                        display: true,
                        text: 'Fitness (0-100)'
                    },
                    min: 0,
                    max: 100
                },
                y: {
                    title: {
                        display: true,
                        text: 'Readiness (0-100)'
                    },
                    min: 0,
                    max: 100
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: ctx => {
                            const p = ctx.raw;
                            return `${p.playerName}: Fitness ${p.x}, Readiness ${p.y}, Injury Risk ${p.injuryRisk}%`;
                        }
                    }
                }
            },
            interaction: {
                mode: 'nearest',
                intersect: true
            }
        }
    });
}

async function refreshDataAndUI() {
    await fetchData();
    updateDashboard();
    populateTeamsSelectors();
    populateHealthPlayerSelect();
    renderStandingsTable();
    renderTeamsPointsChart();
    renderMatchesTable();
    renderPlayersList(playerTeamSelect.value);
    renderAnalyticsCharts();
    renderAdminView();
}

</script>
</body>
</html>
