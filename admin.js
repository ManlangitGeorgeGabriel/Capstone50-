const navLinks = document.querySelectorAll('#sidebar nav a');
        const sections = document.querySelectorAll('main section');
        

        navLinks.forEach(link => {
    link.addEventListener('click', e => {
        // Skip overriding if the link is external (no data-section)
        const target = link.getAttribute('data-section');
        if (!target) return;

        e.preventDefault();  // Only prevent default for in-page nav
        navLinks.forEach(l => l.classList.remove('active'));
        link.classList.add('active');

        sections.forEach(section => {
            section.style.display = (section.id === target) ? 'block' : 'none';
        });
    });
});


        const playerPerformanceData = {
            "Falcons": {
                "Alice": [2, 3, 5, 4, 6, 7],
                "Bob": [1, 2, 3, 3, 4, 5]
            },
            "Tigers": {
                "Charlie": [1, 3, 2, 4, 3, 4],
                "David": [0, 1, 2, 3, 3, 2]
            },
            "Sharks": {
                "Eve": [3, 4, 4, 5, 6, 8],
                "Frank": [1, 1, 2, 2, 2, 3]
            },
            "Wolves": {
                "Grace": [2, 2, 3, 3, 4, 5],
                "Heidi": [1, 2, 2, 3, 4, 4]
            },
            "Eagles": {
                "Ivan": [0, 1, 1, 2, 3, 4],
                "Judy": [2, 3, 3, 4, 5, 5]
            }
        };

        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
        const teamSelect = document.getElementById('teamSelect');
        const playerSelect = document.getElementById('playerSelect');
        const playerCtx = document.getElementById('playerChart').getContext('2d');

        // Create Chart instance
        let currentChart;

        // Populate players dropdown based on team
        function populatePlayers(team) {
            playerSelect.innerHTML = '';
            const players = Object.keys(playerPerformanceData[team] || {});
            players.forEach(player => {
                const option = document.createElement('option');
                option.value = player;
                option.textContent = player;
                playerSelect.appendChild(option);
            });
            // Select the first player by default
            if(players.length > 0) {
                playerSelect.value = players[0];
            }
        }

        // Update chart for selected player
        function updateChart(team, player) {
            const data = playerPerformanceData[team] && playerPerformanceData[team][player] ? playerPerformanceData[team][player] : [];
            const chartData = {
                labels: months,
                datasets: [{
                    label: `${player} (${team}) Goals`,
                    data: data,
                    borderColor: '#4ee1a7',
                    backgroundColor: '#4ee1a7',
                    fill: false,
                    tension: 0.3,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            };

            const chartConfig = {
                type: 'line',
                data: chartData,
                options: {
                    responsive: true,
                    plugins: {
                        legend: { labels: { color: '#b4f0d5' } },
                        title: {
                            display: true,
                            text: 'Player Performance Over Time',
                            color: '#4ee1a7',
                            font: { size: 20 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#a0e0c8' }
                        },
                        x: { ticks: { color: '#a0e0c8' } }
                    }
                }
            };

            if(currentChart) {
                currentChart.destroy();
            }
            currentChart = new Chart(playerCtx, chartConfig);
        }

        // On team selection change, update players dropdown and chart
        teamSelect.addEventListener('change', () => {
            const selectedTeam = teamSelect.value;
            populatePlayers(selectedTeam);
            const firstPlayer = playerSelect.value;
            updateChart(selectedTeam, firstPlayer);
        });

        // On player selection change, update chart
        playerSelect.addEventListener('change', () => {
            const selectedTeam = teamSelect.value;
            const selectedPlayer = playerSelect.value;
            updateChart(selectedTeam, selectedPlayer);
        });

        // Initial load: populate players and chart for first team and its first player
        document.addEventListener('DOMContentLoaded', () => {
            const initTeam = teamSelect.value;
            populatePlayers(initTeam);
            const initPlayer = playerSelect.value;
            updateChart(initTeam, initPlayer);
        });