document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart === 'undefined') return;

    const ctx = document.getElementById('pipelineChart');
    if (!ctx) return;

    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 200);
    gradient.addColorStop(0, 'rgba(13, 110, 253, 0.65)');
    gradient.addColorStop(1, 'rgba(102, 16, 242, 0.2)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Array.isArray(STAGE_LABELS) ? STAGE_LABELS : [],
            datasets: [{
                label: 'Deal value',
                data: Array.isArray(STAGE_VALUES) ? STAGE_VALUES : [],
                borderRadius: 8,
                backgroundColor: gradient,
                barThickness: 32,
            }],
        },
        options: {
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => `$${context.parsed.toLocaleString()}`,
                    },
                },
            },
            responsive: true,
            scales: {
                x: {
                    grid: { display: false },
                },
                y: {
                    ticks: {
                        callback: (value) => '$' + value / 1000 + 'k',
                    },
                },
            },
        },
    });
});
