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
                        ? ['#A491D3', '#C5DCA0', '#818AA3', '#232838', '#F9DAD0', 'rgba(164, 145, 211, 0.65)', 'rgba(197, 220, 160, 0.7)']
                        : ['rgba(129, 138, 163, 0.25)'],
                    borderWidth: 1,
                    borderColor: '#F5F2B8',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#232838',
                            boxWidth: 12,
                            padding: 12,
                        },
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
                        backgroundColor: '#C5DCA0',
                        borderColor: '#818AA3',
                        borderWidth: 1,
                        borderRadius: 4,
                    },
                    {
                        label: 'Pengeluaran',
                        data: bar.expense || [],
                        backgroundColor: '#A491D3',
                        borderColor: '#818AA3',
                        borderWidth: 1,
                        borderRadius: 4,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#232838' },
                    },
                },
                scales: {
                    x: {
                        ticks: { color: '#232838' },
                        grid: { color: 'rgba(129, 138, 163, 0.25)' },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { color: '#232838' },
                        grid: { color: 'rgba(129, 138, 163, 0.25)' },
                    },
                },
            },
        });
    }
};

window.addEventListener('dashboard-charts-updated', (event) => {
    const { donut, bar } = event.detail;
    requestAnimationFrame(() => window.renderDashboardCharts(donut, bar));
});
