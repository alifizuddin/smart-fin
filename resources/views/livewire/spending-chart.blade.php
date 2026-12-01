<div class="h-64 w-full relative">
    <canvas id="spendingChartCanvas"></canvas>

    @if(empty($data))
        <div class="absolute inset-0 flex items-center justify-center bg-white/50 dark:bg-gray-800/50 backdrop-blur-sm z-10">
            <p class="text-sm text-gray-500 dark:text-gray-400 italic">No approved data available.</p>
        </div>
    @endif

    <script>
        function initSpendingChart(labels, data) {
            const ctx = document.getElementById('spendingChartCanvas');
            if (!ctx) return;

            // Destroy existing chart to prevent overlap on re-init
            if (window.spendingChartInstance) {
                window.spendingChartInstance.destroy();
            }

            window.spendingChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Spending ($)',
                        data: data,
                        backgroundColor: 'rgba(99, 102, 241, 0.6)',
                        borderColor: 'rgba(99, 102, 241, 1)',
                        borderWidth: 1,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: document.documentElement.classList.contains('dark') ? '#9CA3AF' : '#6B7280' }
                        },
                        x: {
                            ticks: { color: document.documentElement.classList.contains('dark') ? '#9CA3AF' : '#6B7280' }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }

        function drawSpendingChart() {
            if (typeof Chart === 'undefined') {
                console.error('Chart.js not loaded');
                return;
            }
            initSpendingChart(@js($labels), @js($data));
        }

        // Draw on every script execution (the pushed script re-runs on each
        // wire:navigate to this page) and on first load.
        if (document.readyState !== 'loading') {
            drawSpendingChart();
        } else {
            document.addEventListener('DOMContentLoaded', drawSpendingChart);
        }

        // Bind navigation + data-update listeners only once. drawSpendingChart is
        // idempotent (destroys the window-held instance before recreating).
        if (!window.__spendingChartBound) {
            window.__spendingChartBound = true;

            document.addEventListener('livewire:navigated', drawSpendingChart);

            // Update the existing chart when Livewire dispatches fresh data
            window.addEventListener('chart-data-updated', function (event) {
                if (window.spendingChartInstance) {
                    window.spendingChartInstance.data.labels = event.detail.labels;
                    window.spendingChartInstance.data.datasets[0].data = event.detail.data;
                    window.spendingChartInstance.update();
                }
            });
        }
    </script>
</div>