<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Player Analytics & Team Management</title>
<link rel="stylesheet" href="athlete.css" />
</head>
<body>
  <aside id="sidebar" role="navigation" aria-label="Sidebar Navigation">
    <h2>TeamApp</h2>
    <nav>
      <button id="nav-team" class="active" aria-current="page" title="Team Management" aria-controls="team-management" role="tab" tabindex="0" aria-selected="true">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zM8 9.5C9.66 9.5 11 8.16 11 6.5S9.66 3.5 8 3.5 5 4.84 5 6.5 6.34 9.5 8 9.5zM8 13c-2.33 0-7 1.17-7 3.5V19h14v-2.5C15 14.17 10.33 13 8 13zM16.3 14c1.89 0 5.05.94 5.7 2.5V19h-6v-2.5c0-1.3 2.05-2.5 3.3-2.5z"/></svg>
        <span class="nav-text">Team Management</span>
      </button>
      <button id="nav-schedule" aria-controls="schedule-management" role="tab" tabindex="-1" aria-selected="false" title="Schedule Management">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 1.99-.9 1.99-2L21 6c0-1.1-.9-2-2-2zM5 20V9h14v11H5z"/></svg>
        <span class="nav-text">Schedule Management</span>
      </button>
      <button id="nav-player" aria-controls="player-details" role="tab" tabindex="-1" aria-selected="false" title="Player Details" disabled>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
        <span class="nav-text">Player Details</span>
      </button>
    </nav>
  </aside>
  <main>
    <!-- Team Management View -->
    <section id="team-management" class="active" role="tabpanel" aria-labelledby="nav-team" tabindex="0">
      <h1>Team Management <div class="profile-container" id="profile-container">
            <img src="../Photos/coach.jpg" alt="Profile" class="profile-img" id="profile-img">
                <div class="dropdown" id="dropdown">
                    <a href="../Sign_Up/Sign_Up.php">Logout</a>
                </div>
        </div></h1>
        

      <h2>Roster</h2>
      <table aria-label="Team roster" role="grid" id="roster-table">
        <thead>
          <tr>
            <th scope="col">Number</th>
            <th scope="col">Name</th>
            <th scope="col">Position</th>
            <th scope="col">Age</th>
            <th scope="col">Nationality</th>
          </tr>
        </thead>
        <tbody id="roster-table-body">
          <!-- Roster rows inserted by JS -->
        </tbody>
      </table>

      <h2>Team Stats</h2>
      <div class="stats-grid" id="team-stats" aria-live="polite" aria-atomic="true">
        <!-- Stats cards inserted by JS -->
      </div>

      <h2>Player Stats</h2>
      <table aria-label="Player statistics" role="grid" id="player-stats-table">
        <thead>
          <tr>
            <th scope="col">Name</th>
            <th scope="col">Games Played</th>
            <th scope="col">Points</th>
            <th scope="col">Assists</th>
            <th scope="col">Rebounds</th>
          </tr>
        </thead>
        <tbody id="player-stats-body">
          <!-- Player stats rows inserted by JS -->
        </tbody>
      </table>
      <p style="font-style:italic; color:#777;">* Click a player in roster above to see individual details.</p>
    </section>
    <!-- Schedule Management View -->
    <section id="schedule-management" role="tabpanel" aria-labelledby="nav-schedule" tabindex="0">
      <h1>Schedule Management</h1>
      <h2>Upcoming Games</h2>
      <ul class="schedule-list" id="games-list" aria-label="Upcoming games list">
        <!-- Games inserted by JS -->
      </ul>

      <h2>Upcoming Practices</h2>
      <ul class="schedule-list" id="practices-list" aria-label="Upcoming practices list">
        <!-- Practices inserted by JS -->
      </ul>
    </section>
    <!-- Player Details View -->
    <section id="player-details" role="tabpanel" aria-labelledby="nav-player" tabindex="0" aria-live="polite" aria-atomic="true">
      <h1>Player Details</h1>
      <div class="profile" aria-label="Selected player profile">
        <img src="" alt="Player photo" id="player-photo" />
        <div class="profile-info">
          <h2 id="player-name"></h2>
          <p><strong>Number:</strong> <span id="player-number"></span></p>
          <p><strong>Position:</strong> <span id="player-position"></span></p>
          <p><strong>Age:</strong> <span id="player-age"></span></p>
          <p><strong>Nationality:</strong> <span id="player-nationality"></span></p>
        </div>
      </div>

      <section id="profile-data" aria-label="Player profile data">
        <h3>Profile Data</h3>
        <ul id="profile-data-list">
          <!-- Profile data inserted by JS -->
        </ul>
      </section>

      <h2>Performance Stats</h2>
      <div class="stats-grid" id="player-performance-stats">
        <!-- Player performance stats cards inserted by JS -->
      </div>

      <h2>Training Insights</h2>
      <div class="charts-container" aria-label="Training insights charts">
        <canvas id="training-progress-chart" role="img" aria-label="Training progress chart"></canvas>
        <canvas id="performance-trend-chart" role="img" aria-label="Performance trend chart"></canvas>
      </div>

      <section id="training-recommendations" aria-label="Personalized training recommendations">
        <h3>Training Recommendations</h3>
        <ul id="training-recommendations-list">
          <!-- Recommendations inserted by JS -->
        </ul>
      </section>
    </section>
  </main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="athlete.js"></script>
</body>
</html>

