import './bootstrap';
import Chart from 'chart.js/auto';

window.Chart = Chart;

let donutInstance = null;
let barInstance = null;

window.renderDashboardCharts = function (donut, bar) {
    const donutCanvas = document.getElementById('expenseDonutChart');
    if (donutCanvas) {
        if (donutInstance) {
            donutInstance.destroy();
        }
        const hasData = donut.values && donut.values.length > 0;
        donutInstance = new Chart(donutCanvas, {
            type: 'doughnut',
            data: {
                labels: hasData ? donut.labels : ['Belum ada pengeluaran'],
                datasets: [{
                    data: hasData ? donut.values : [1],
                    backgroundColor: hasData
                        ? ['#0f766e', '#2563eb', '#d97706', '#e11d48', '#7c3aed', '#0891b2', '#64748b']
                        : ['#e5e7eb'],
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 12 },
                    },
                },
            },
        });
    }

    const barCanvas = document.getElementById('sixMonthBarChart');
    if (barCanvas) {
        if (barInstance) {
            barInstance.destroy();
        }
        barInstance = new Chart(barCanvas, {
            type: 'bar',
            data: {
                labels: bar.labels || [],
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: bar.income || [],
                        backgroundColor: '#10b981',
                        borderRadius: 4,
                    },
                    {
                        label: 'Pengeluaran',
                        data: bar.expense || [],
                        backgroundColor: '#f43f5e',
                        borderRadius: 4,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                },
                scales: {
                    y: { beginAtZero: true },
                },
            },
        });
    }
};

window.addEventListener('dashboard-charts-updated', (event) => {
    const { donut, bar } = event.detail;
    requestAnimationFrame(() => window.renderDashboardCharts(donut, bar));
});
