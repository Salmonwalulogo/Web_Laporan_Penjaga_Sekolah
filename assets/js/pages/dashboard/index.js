(() => {
const chartElement = document.getElementById('myChart');
const chartLabels = ['Kejadian', 'Patroli', 'Tamu', 'Jadwal', 'Fasilitas', 'Lap. Harian', 'Lap. Bulanan'];
const chartColors = ['#fb7185', '#38bdf8', '#fbbf24', '#34d399', '#a78bfa', '#818cf8', '#f472b6'];
const dashboardCounts = [...document.querySelectorAll('.cards .card h2')]
    .map((element) => Number.parseInt(element.textContent.trim(), 10) || 0);
const fallbackStatistics = dashboardCounts.length >= 7
    ? [...dashboardCounts.slice(0, 5), ...dashboardCounts.slice(5, 7)]
    : [];
const chartStatistics = chartElement
    ? JSON.parse(chartElement.dataset.statistics || '[]')
    : [];
const statistics = chartStatistics.length >= chartLabels.length
    ? chartStatistics
    : fallbackStatistics;
const chartAlreadyRendered = chartElement
    && window.Chart
    && typeof Chart.getChart === 'function'
    && Chart.getChart(chartElement);

if (chartElement && window.Chart && !chartAlreadyRendered) {
    new Chart(chartElement, {
        type: 'doughnut',
        data: {
            labels: chartLabels,
            datasets: [{
                data: statistics,
                backgroundColor: chartColors,
                borderColor: '#171e30',
                borderWidth: 4,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            cutout: '72%',
            plugins: {
                legend: { labels: { color: '#ffffff' } }
            }
        }
    });
} else if (chartElement && !chartAlreadyRendered) {
    const total = statistics.reduce((sum, value) => sum + Number(value || 0), 0);
    let offset = 0;
    const segments = statistics.map((value, index) => {
        const start = offset;
        offset += total > 0 ? (Number(value) / total) * 100 : 0;
        return `${chartColors[index]} ${start}% ${offset}%`;
    });

    const fallback = document.createElement('div');
    fallback.className = 'chart-fallback';

    const ring = document.createElement('div');
    ring.className = 'chart-fallback-ring';
    ring.style.background = total > 0
        ? `conic-gradient(${segments.join(', ')})`
        : 'conic-gradient(#39445c 0% 100%)';

    const totalLabel = document.createElement('div');
    totalLabel.className = 'chart-fallback-total';
    totalLabel.innerHTML = `<strong>${total}</strong><span>Aktivitas</span>`;
    ring.append(totalLabel);
    fallback.append(ring);

    const legend = document.createElement('div');
    legend.className = 'chart-fallback-legend';
    chartLabels.forEach((label, index) => {
        const item = document.createElement('div');
        item.className = 'chart-fallback-item';

        const dot = document.createElement('span');
        dot.className = 'chart-fallback-dot';
        dot.style.backgroundColor = chartColors[index];

        const name = document.createElement('span');
        name.textContent = label;

        const value = document.createElement('strong');
        value.textContent = String(statistics[index] ?? 0);

        item.append(dot, name, value);
        legend.append(item);
    });

    fallback.append(legend);
    chartElement.replaceWith(fallback);
}

function updateClock() {
    const clock = document.getElementById('jam');
    if (clock) {
        clock.textContent = '🕒 ' + new Date().toLocaleTimeString('id-ID');
    }
}

updateClock();
setInterval(updateClock, 1000);
})();
