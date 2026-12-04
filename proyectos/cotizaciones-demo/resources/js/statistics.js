import Chart from 'chart.js/auto';
Chart.defaults.color = '#9B95A3';
    const ctx = document.getElementById('chartMensual').getContext('2d');
    const meses = JSON.parse(document.getElementById('monthly-data').textContent);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: meses.map(m => m.label),
            datasets: [
                {
                    label: 'Ingresos USD',
                    data: meses.map(m => m.ingresos),
                    backgroundColor: '#34D399',
                    borderRadius: 8,
                    borderSkipped: false,
                },
                {
                    label: 'Inversiones USD',
                    data: meses.map(m => m.inversiones),
                    backgroundColor: '#9E7B9F',
                    borderRadius: 8,
                    borderSkipped: false,
                },
                {
                    label: 'Ventas Perdidas USD',
                    data: meses.map(m => m.perdidas),
                    backgroundColor: '#F87171',
                    borderRadius: 8,
                    borderSkipped: false,
                },
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { font: { weight: 'bold' }, padding: 20 }
                },
                tooltip: {
                    callbacks: {
                        label: ctx => `$ ${ctx.parsed.y.toLocaleString('es-VE', {minimumFractionDigits: 2})}`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: v => '$ ' + v.toLocaleString() },
                    grid: { color: 'rgba(255,255,255,0.04)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

