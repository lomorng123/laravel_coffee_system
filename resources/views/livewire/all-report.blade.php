<div class="p-6 space-y-6 overflow-auto">
    <h1 class="text-2xl font-bold text-gray-800">Reports</h1>

    <!-- Period Filters -->
    <div class="flex flex-wrap gap-3 mb-6">
        <button onclick="updateChart('daily')" wire:current="bg-teal-600"
                class="px-4 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-teal-700 transition">Daily</button>
        <button onclick="updateChart('weekly')"
                class="px-4 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300 transition">Weekly</button>
        <button onclick="updateChart('monthly')"
                class="px-4 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300 transition">Monthly</button>
        <button onclick="updateChart('yearly')"
                class="px-4 py-2 rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300 transition">Yearly</button>
    </div>

    <!-- Report Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
            <div class="text-gray-500 text-sm">Orders</div>
            <div id="ordersCount" class="text-2xl font-bold text-teal-600">0</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
            <div class="text-gray-500 text-sm">Sales</div>
            <div id="salesCount" class="text-2xl font-bold text-teal-600">$0</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
            <div class="text-gray-500 text-sm">New Customers</div>
            <div id="customersCount" class="text-2xl font-bold text-teal-600">0</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4 flex flex-col items-center">
            <div class="text-gray-500 text-sm">Products Sold</div>
            <div id="productsCount" class="text-2xl font-bold text-teal-600">0</div>
        </div>
    </div>

    <!-- Chart -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Sales Overview</h2>
        <canvas id="reportChart" class="w-full h-64"></canvas>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sample data
    const dataSets = {
        daily: [120, 150, 100, 170, 130, 190, 220],
        weekly: [800, 900, 700, 1000],
        monthly: [3500, 4000, 3200, 4500, 5000, 4200, 4800, 5300, 4700, 5100, 4900, 5500],
        yearly: [40000, 45000, 42000, 50000, 48000, 52000, 56000, 60000, 58000, 62000, 61000, 65000]
    };

    const labelsSets = {
        daily: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
        weekly: ['Week 1','Week 2','Week 3','Week 4'],
        monthly: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        yearly: ['2019','2020','2021','2022','2023','2024']
    };

    const ctx = document.getElementById('reportChart').getContext('2d');
    let reportChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labelsSets.daily,
            datasets: [{
                label: 'Sales',
                data: dataSets.daily,
                borderColor: 'rgba(16, 185, 129, 1)',
                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Update chart on period button click
    function updateChart(period) {
        reportChart.data.labels = labelsSets[period];
        reportChart.data.datasets[0].data = dataSets[period];
        reportChart.update();

        // Example: update stats cards (dummy data)
        document.getElementById('ordersCount').innerText = Math.floor(Math.random()*200);
        document.getElementById('salesCount').innerText = '$' + Math.floor(Math.random()*5000);
        document.getElementById('customersCount').innerText = Math.floor(Math.random()*100);
        document.getElementById('productsCount').innerText = Math.floor(Math.random()*300);

        // Update button styling
        document.querySelectorAll('.period-btn').forEach(btn => btn.classList.replace('bg-teal-600','bg-gray-200'));
        event.target.classList.replace('bg-gray-200','bg-teal-600');
    }
</script>
