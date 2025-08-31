const profileImg = document.getElementById('profile-img');
const dropdown = document.getElementById('dropdown');

  // Toggle dropdown on click
  profileImg.addEventListener('click', () => {
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
  });

  // Close dropdown if clicked outside
  window.addEventListener('click', function(event) {
    if (!document.getElementById('profile-container').contains(event.target)) {
      dropdown.style.display = 'none';
    }
  });

// Sample data
const teamRoster = [
  { number: 7, name: "Michael Johnson", position: "Forward", age: 27, nationality: "USA", photo: "https://i.pravatar.cc/100?u=michael" },
  { number: 12, name: "Luis Hernandez", position: "Guard", age: 24, nationality: "Spain", photo: "https://i.pravatar.cc/100?u=luis" },
  { number: 3, name: "Kenta Matsui", position: "Center", age: 29, nationality: "Japan", photo: "https://i.pravatar.cc/100?u=kenta" },
  { number: 21, name: "Amar Singh", position: "Forward", age: 26, nationality: "India", photo: "https://i.pravatar.cc/100?u=amar" },
  { number: 9, name: "Olivia Brown", position: "Guard", age: 22, nationality: "Canada", photo: "https://i.pravatar.cc/100?u=olivia" }
];

// Adding some extra profile details
const playerProfiles = {
  "Michael Johnson": { height: "6'7\"", weight: "220 lbs", experience: "5 years", email: "michael.j@example.com", phone: "+1 555-1234" },
  "Luis Hernandez": { height: "6'1\"", weight: "185 lbs", experience: "3 years", email: "luis.h@example.com", phone: "+34 555-5678" },
  "Kenta Matsui": { height: "6'9\"", weight: "240 lbs", experience: "7 years", email: "kenta.m@example.com", phone: "+81 555-9012" },
  "Amar Singh": { height: "6'6\"", weight: "215 lbs", experience: "4 years", email: "amar.s@example.com", phone: "+91 555-3456" },
  "Olivia Brown": { height: "5'9\"", weight: "160 lbs", experience: "2 years", email: "olivia.b@example.com", phone: "+1 555-7890" }
};

const teamStats = [
  { label: "Wins", value: 18 },
  { label: "Losses", value: 7 },
  { label: "Win Percentage", value: "72%" },
  { label: "Points Per Game", value: 102.5 },
  { label: "Assists Per Game", value: 23.4 },
  { label: "Rebounds Per Game", value: 44.1 }
];

const playerStats = [
  { name: "Michael Johnson", gamesPlayed: 25, points: 456, assists: 89, rebounds: 123, trainingAttendance: 20, trainingScores: [60, 68, 70, 75, 80, 85, 90, 88, 92, 94], performanceTrend: [70, 72, 73, 75, 78, 80, 82, 85, 87, 90] },
  { name: "Luis Hernandez", gamesPlayed: 30, points: 534, assists: 101, rebounds: 87, trainingAttendance: 22, trainingScores: [55, 60, 64, 66, 70, 74, 78, 80, 85, 88], performanceTrend: [65, 67, 69, 70, 72, 75, 77, 79, 82, 85] },
  { name: "Kenta Matsui", gamesPlayed: 27, points: 412, assists: 75, rebounds: 150, trainingAttendance: 18, trainingScores: [58, 63, 69, 72, 76, 80, 85, 87, 91, 93], performanceTrend: [66, 68, 70, 72, 74, 77, 80, 83, 86, 89] },
  { name: "Amar Singh", gamesPlayed: 28, points: 390, assists: 60, rebounds: 140, trainingAttendance: 24, trainingScores: [60, 64, 67, 70, 74, 79, 82, 85, 88, 90], performanceTrend: [68, 69, 70, 72, 74, 76, 78, 80, 82, 85] },
  { name: "Olivia Brown", gamesPlayed: 30, points: 500, assists: 110, rebounds: 95, trainingAttendance: 23, trainingScores: [62, 66, 69, 72, 77, 81, 85, 87, 90, 93], performanceTrend: [69, 70, 72, 74, 77, 79, 81, 83, 86, 89] }
];

const gamesSchedule = [
  { title: "Season Opener vs Rangers", datetime: "2024-07-01T18:30", location: "Home Stadium", type: "Game" },
  { title: "Match vs Titans", datetime: "2024-07-08T20:00", location: "Away Stadium", type: "Game" },
  { title: "Playoffs Round 1 vs Warriors", datetime: "2024-07-20T19:00", location: "Home Stadium", type: "Game" }
];

const practicesSchedule = [
  { title: "Morning Practice", datetime: "2024-06-29T10:00", location: "Practice Court", type: "Practice" },
  { title: "Evening Drills", datetime: "2024-07-03T18:00", location: "Practice Court", type: "Practice" },
  { title: "Pre-game Practice", datetime: "2024-07-07T16:00", location: "Home Stadium", type: "Practice" }
];

// Date formatting helper
function formatDateTime(dt) {
  const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
  return new Date(dt).toLocaleString(undefined, options);
}

// Render roster table with clickable rows for player detail view
function renderRoster() {
  const tbody = document.getElementById('roster-table-body');
  if (!tbody) return;
  tbody.innerHTML = '';
  teamRoster.forEach(player => {
    const tr = document.createElement('tr');
    tr.setAttribute('tabindex', '0');
    tr.setAttribute('role', 'row');
    tr.innerHTML = `
      <td>${player.number}</td>
      <td>${player.name}</td>
      <td>${player.position}</td>
      <td>${player.age}</td>
      <td>${player.nationality}</td>
    `;
    tr.addEventListener('click', () => selectPlayer(player.name));
    tr.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        selectPlayer(player.name);
      }
    });
    tbody.appendChild(tr);
  });
}

// Render team stats cards
function renderTeamStats() {
  const container = document.getElementById('team-stats');
  if (!container) return;
  container.innerHTML = '';
  teamStats.forEach(stat => {
    const card = document.createElement('div');
    card.className = 'stat-card';
    card.innerHTML = `
      <h3>${stat.label}</h3>
      <div class="value">${stat.value}</div>
    `;
    container.appendChild(card);
  });
}

// Render player stats table
function renderPlayerStats() {
  const tbody = document.getElementById('player-stats-body');
  if (!tbody) return;
  tbody.innerHTML = '';
  playerStats.forEach(p => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${p.name}</td>
      <td>${p.gamesPlayed}</td>
      <td>${p.points}</td>
      <td>${p.assists}</td>
      <td>${p.rebounds}</td>
    `;
    tbody.appendChild(tr);
  });
}

// Render schedule lists for games and practices
function renderSchedules() {
  const gamesList = document.getElementById('games-list');
  const practicesList = document.getElementById('practices-list');
  if (!gamesList || !practicesList) return;

  gamesList.innerHTML = '';
  practicesList.innerHTML = '';

  gamesSchedule.forEach(event => {
    const li = document.createElement('li');
    li.innerHTML = `
      <div class="event-type">${event.type}</div>
      <div class="event-title">${event.title}</div>
      <div class="event-date">${formatDateTime(event.datetime)} - ${event.location}</div>
    `;
    gamesList.appendChild(li);
  });

  practicesSchedule.forEach(event => {
    const li = document.createElement('li');
    li.innerHTML = `
      <div class="event-type">${event.type}</div>
      <div class="event-title">${event.title}</div>
      <div class="event-date">${formatDateTime(event.datetime)} - ${event.location}</div>
    `;
    practicesList.appendChild(li);
  });
}

// Sidebar nav button toggle handler & player view enable/disable
function setupNavigation() {
  const navTeam = document.getElementById('nav-team');
  const navSchedule = document.getElementById('nav-schedule');
  const navPlayer = document.getElementById('nav-player');

  const teamSection = document.getElementById('team-management');
  const scheduleSection = document.getElementById('schedule-management');
  const playerSection = document.getElementById('player-details');

  function activateTeam() {
    navTeam.classList.add('active');
    navTeam.setAttribute('aria-selected','true');
    navTeam.setAttribute('tabindex','0');
    navTeam.setAttribute('aria-current', 'page');
    navSchedule.classList.remove('active');
    navSchedule.setAttribute('aria-selected','false');
    navSchedule.setAttribute('tabindex','-1');
    navSchedule.removeAttribute('aria-current');
    navPlayer.classList.remove('active');
    navPlayer.setAttribute('aria-selected','false');
    navPlayer.setAttribute('tabindex','-1');
    navPlayer.removeAttribute('aria-current');
    teamSection.classList.add('active');
    scheduleSection.classList.remove('active');
    playerSection.classList.remove('active');
    teamSection.focus();
  }
  function activateSchedule() {
    navSchedule.classList.add('active');
    navSchedule.setAttribute('aria-selected','true');
    navSchedule.setAttribute('tabindex','0');
    navSchedule.setAttribute('aria-current', 'page');
    navTeam.classList.remove('active');
    navTeam.setAttribute('aria-selected','false');
    navTeam.setAttribute('tabindex','-1');
    navTeam.removeAttribute('aria-current');
    navPlayer.classList.remove('active');
    navPlayer.setAttribute('aria-selected','false');
    navPlayer.setAttribute('tabindex','-1');
    navPlayer.removeAttribute('aria-current');
    scheduleSection.classList.add('active');
    teamSection.classList.remove('active');
    playerSection.classList.remove('active');
    scheduleSection.focus();
  }

  function activatePlayer() {
    if (navPlayer.disabled) return;
    navPlayer.classList.add('active');
    navPlayer.setAttribute('aria-selected','true');
    navPlayer.setAttribute('tabindex','0');
    navPlayer.setAttribute('aria-current', 'page');
    navTeam.classList.remove('active');
    navTeam.setAttribute('aria-selected','false');
    navTeam.setAttribute('tabindex','-1');
    navTeam.removeAttribute('aria-current');
    navSchedule.classList.remove('active');
    navSchedule.setAttribute('aria-selected','false');
    navSchedule.setAttribute('tabindex','-1');
    navSchedule.removeAttribute('aria-current');
    playerSection.classList.add('active');
    teamSection.classList.remove('active');
    scheduleSection.classList.remove('active');
    playerSection.focus();
  }

  navTeam.addEventListener('click', activateTeam);
  navSchedule.addEventListener('click', activateSchedule);
  navPlayer.addEventListener('click', activatePlayer);

  // Keyboard support for buttons
  navTeam.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      activateTeam();
    }
  });
  navSchedule.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      activateSchedule();
    }
  });
  navPlayer.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      activatePlayer();
    }
  });
}

// Player details rendering, profile data, training recommendations and charting
let trainingChart = null;
let performanceChart = null;

function selectPlayer(name) {
  // Enable and switch to player details tab
  const navPlayer = document.getElementById('nav-player');
  if (navPlayer.disabled) navPlayer.disabled = false; // enable if previously disabled
  navPlayer.setAttribute('tabindex', '0');
  navPlayer.focus();
  navPlayer.click();

  // Find player and stats
  const player = teamRoster.find(p => p.name === name);
  const stats = playerStats.find(s => s.name === name);
  const profileExtra = playerProfiles[name] || {};

  if (!player || !stats) return;

  // Fill profile
  document.getElementById('player-photo').src = player.photo || "https://via.placeholder.com/90";
  document.getElementById('player-photo').alt = `Photo of ${player.name}`;
  document.getElementById('player-name').textContent = player.name;
  document.getElementById('player-number').textContent = player.number;
  document.getElementById('player-position').textContent = player.position;
  document.getElementById('player-age').textContent = player.age;
  document.getElementById('player-nationality').textContent = player.nationality;

  // Fill profile data section
  const profileDataList = document.getElementById('profile-data-list');
  if (profileDataList) {
    profileDataList.innerHTML = '';
    for (const [key, val] of Object.entries(profileExtra)) {
      const li = document.createElement('li');
      li.textContent = `${capitalizeWord(key)}: ${val}`;
      profileDataList.appendChild(li);
    }
  }

  // Fill performance stats cards
  const perfStatsContainer = document.getElementById('player-performance-stats');
  if (perfStatsContainer) {
    perfStatsContainer.innerHTML = '';
    const statsToShow = [
      { label: "Games Played", value: stats.gamesPlayed },
      { label: "Points", value: stats.points },
      { label: "Assists", value: stats.assists },
      { label: "Rebounds", value: stats.rebounds },
      { label: "Training Attendance", value: `${stats.trainingAttendance} sessions` }
    ];
    statsToShow.forEach(stat => {
      const card = document.createElement('div');
      card.className = 'stat-card';
      card.innerHTML = `
        <h3>${stat.label}</h3>
        <div class="value">${stat.value}</div>
      `;
      perfStatsContainer.appendChild(card);
    });
  }

  // Render charts
  const trainingCtx = document.getElementById('training-progress-chart')?.getContext('2d');
  const performanceCtx = document.getElementById('performance-trend-chart')?.getContext('2d');

  // Destroy old charts if exist
  if (trainingChart) trainingChart.destroy();
  if (performanceChart) performanceChart.destroy();

  const labels = Array.from({length: stats.trainingScores.length}, (_,i) => `Session ${i+1}`);

  if (trainingCtx) {
    trainingChart = new Chart(trainingCtx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: 'Training Scores',
          data: stats.trainingScores,
          borderColor: '#42a5f5',
          backgroundColor: 'rgba(66,165,245,0.2)',
          fill: true,
          tension: 0.3,
          pointRadius: 4,
          pointHoverRadius: 6,
          borderWidth: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            labels: {color: '#1e1e2f', font: {weight: '600'}}
          },
        },
        scales: {
          y: { beginAtZero: true, max: 100, ticks: {color: '#333'} },
          x: { ticks: {color: '#333'} }
        }
      }
    });
  }

  if (performanceCtx) {
    performanceChart = new Chart(performanceCtx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Performance Trend',
          data: stats.performanceTrend,
          backgroundColor: '#1e88e5cc',
          borderColor: '#1565c0',
          borderWidth: 2,
          borderRadius: 5,
          barPercentage: 0.6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        scales: {
          y: { beginAtZero: true, max: 100, ticks: {color: '#333'} },
          x: { ticks: {color: '#333'} }
        }
      }
    });
  }

  // Generate training recommendations
  generateTrainingRecommendations(stats);
}

// Helper to capitalise profile data keys
function capitalizeWord(s) {
  return s.charAt(0).toUpperCase() + s.slice(1).replace(/([A-Z])/g, ' $1').toLowerCase();
}

// Simple logic for training recommendations based on stats data
function generateTrainingRecommendations(stats) {
  const recList = document.getElementById('training-recommendations-list');
  if (!recList) return;
  recList.innerHTML = '';

  // Recommendation logic
  const recommendations = [];

  const avgTrainingScore = stats.trainingScores.reduce((a,b) => a+b, 0) / stats.trainingScores.length;
  const latestScore = stats.trainingScores[stats.trainingScores.length - 1];
  const latestTrend = stats.performanceTrend[stats.performanceTrend.length - 1];

  if (stats.trainingAttendance < 20) {
    recommendations.push("Increase training session attendance for consistent improvement.");
  } else {
    recommendations.push("Good attendance, maintain your consistent training schedule.");
  }

  if (avgTrainingScore < 70) {
    recommendations.push("Focus on fundamentals and drills to improve your training scores.");
  } else if (avgTrainingScore < 85) {
    recommendations.push("Your training scores are improving; consider challenging drills.");
  } else {
    recommendations.push("Excellent training scores! Maintain your current regimen.");
  }

  if (latestTrend > avgTrainingScore) {
    recommendations.push("Performance is trending upward, keep pushing forward!");
  } else if (latestTrend < avgTrainingScore - 10) {
    recommendations.push("Recent performance dipped, analyze potential causes and adapt.");
  } else {
    recommendations.push("Stable performance, focus on fine-tuning your skills.");
  }

  if (recommendations.length === 0) {
    recommendations.push("Keep up the good work!");
  }

  recommendations.forEach(rec => {
    const li = document.createElement('li');
    li.textContent = rec;
    recList.appendChild(li);
  });
}

// Initialize app
function init() {
  renderRoster();
  renderTeamStats();
  renderPlayerStats();
  renderSchedules();
  setupNavigation();

  // Initially disable player details nav because no player selected yet
  const navPlayer = document.getElementById('nav-player');
  if (navPlayer) navPlayer.disabled = true;
}

window.addEventListener('DOMContentLoaded', init);

