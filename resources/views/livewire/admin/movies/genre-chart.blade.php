<div class="bg-white rounded-2xl shadow-md p-5 mt-6"
     wire:ignore
     x-data
     x-init="renderGenreChart()">

    <h3 class="text-lg font-bold text-blue-900 mb-4">
        📊 Genre Terbanyak (Admin Input)
    </h3>

    <div class="h-72">
        <canvas id="genreChartCanvas"></canvas>
    </div>

    <script>
        function renderGenreChart() {
            const el = document.getElementById('genreChartCanvas');
            if (!el) return;

            const data = @json($chartData);

            if (!data.length) {
                console.warn('Genre chart kosong');
                return;
            }

            if (window.genreChart) {
                window.genreChart.destroy();
            }

            window.genreChart = new Chart(el, {
                type: 'bar',
                data: {
                    labels: data.map(i => i.label),
                    datasets: [{
                        data: data.map(i => i.value),
                        backgroundColor: [
                            '#fde68a','#bbf7d0','#bfdbfe',
                            '#fbcfe8','#fecaca','#ddd6fe',
                            '#fed7aa','#a7f3d0'
                        ],
                        borderRadius: 12,
                        barThickness: 22
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { beginAtZero: true }
                    }
                }
            });
        }
    </script>
</div>
