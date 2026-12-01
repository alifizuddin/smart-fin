<div class="grid grid-cols-1 gap-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                @hasanyrole('Admin|Finance Admin')
                Budget Distribution
            @else
                Spending By Category
            @endhasanyrole
            </h3>
            <div class="relative h-64">
                @hasanyrole('Admin|Finance Admin')
                    <canvas id="departmentPieChart" wire:ignore></canvas>
                @else
                    <canvas id="categoryDoughnutChart" wire:ignore></canvas>
                @endhasanyrole
            </div>
        </div>
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Spending vs Budget</h3>
            <div class="relative" style="height: 350px">
                <canvas id="departmentBarChart" wire:ignore></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function initBudgetCharts() {
            // Destroy existing charts (persisted on window) to prevent overlap
            if (window.__pieChart) {
                window.__pieChart.destroy();
                window.__pieChart = null;
            }
            if (window.__barChart) {
                window.__barChart.destroy();
                window.__barChart = null;
            }
            if (window.__doughnutChart) {
                window.__doughnutChart.destroy();
                window.__doughnutChart = null;
            }

            // Department Pie Chart
            @if(auth()->user()->hasAnyRole(['Admin', 'Finance Admin']))
            const pieCtx = document.getElementById('departmentPieChart')?.getContext('2d');
            if (pieCtx && @js($this->pieChartData) && Object.keys(@js($this->pieChartData)).length > 0) {
                const pieData = {
                    labels: Object.keys(@js($this->pieChartData) || {}),
                    datasets: [{
                        data: Object.values(@js($this->pieChartData) || {}),
                        backgroundColor: [
                            '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
                            '#EC4899', '#14B8A6', '#F97316', '#6366F1', '#F43F5E'
                        ],
                        borderWidth: 1
                    }]
                };

                window.__pieChart = new Chart(pieCtx, {
                    type: 'pie',
                    data: pieData,
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                        return `${label}: RM${value.toLocaleString()} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
            @endif

            // Category Doughnut Chart
            @if(!auth()->user()->hasAnyRole(['Admin', 'Finance Admin']))
            const doughnutCtx = document.getElementById('categoryDoughnutChart')?.getContext('2d');
            if (doughnutCtx && Object.keys(@js($this->categoryData) || {}).length > 0) {
                window.__doughnutChart = new Chart(doughnutCtx, {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(@js($this->categoryData) || {}),
                        datasets: [{
                            data: Object.values(@js($this->categoryData) || {}),
                            backgroundColor: [
                                '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
                                '#EC4899', '#14B8A6', '#F97316', '#6366F1', '#F43F5E'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = Math.round((value / total) * 100);
                                        return `${label}: RM${value.toLocaleString()} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
            @endif

            // Department Bar Chart
            const barCtx = document.getElementById('departmentBarChart')?.getContext('2d');
            if (barCtx && @js($this->departmentData) && @js($this->departmentData).budgets && Object.keys(@js($this->departmentData).budgets).length > 0) {
                const departmentData = @js($this->departmentData);
                const labels = @js($this->departmentLabels);
                const budgets = departmentData.budgets;
                const used = departmentData.used;

                window.__barChart = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Budget',
                                data: Object.values(budgets),
                                backgroundColor: '#3B82F6',
                                borderColor: '#2563EB',
                                borderWidth: 1,
                                barPercentage: 0.4,
                                categoryPercentage: 0.8
                            },
                            {
                                label: 'Spent',
                                data: Object.values(used),
                                backgroundColor: '#10B981',
                                borderColor: '#059669',
                                borderWidth: 1,
                                barPercentage: 0.4,
                                categoryPercentage: 0.8
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'RM' + value.toLocaleString();
                                    }
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'RM' + context.raw.toLocaleString();
                                    }
                                }
                            }
                        },
                        animation: {
                            duration: 1000,
                            easing: 'easeInOutQuart'
                        }
                    }
                });
            }
        }

        // Draw on every script execution (the pushed script re-runs on each
        // wire:navigate to this page) and on first load.
        if (document.readyState !== 'loading') {
            initBudgetCharts();
        } else {
            document.addEventListener('DOMContentLoaded', initBudgetCharts);
        }

        // Bind navigation + side-effect listeners only once. initBudgetCharts is
        // idempotent (destroys window-held instances before recreating), so
        // repeated calls are safe and never throw on stale component state.
        if (!window.__budgetChartsBound) {
            window.__budgetChartsBound = true;

            document.addEventListener('livewire:navigated', initBudgetCharts);

            let resizeTimer;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    if (window.__pieChart || window.__barChart || window.__doughnutChart) {
                        initBudgetCharts();
                    }
                }, 250);
            });

            Livewire.on('charts-data-loaded', () => {
                setTimeout(initBudgetCharts, 100);
            });
        }
    </script>
@endpush