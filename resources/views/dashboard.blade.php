<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Coconut Nursery Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-emerald-800 text-white px-6 py-4 shadow">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-lg font-bold">Smart Coconut Seedling IoT Monitor</h1>
            <span class="text-xs bg-emerald-700 px-3 py-1 rounded-full">UI Prototype Mode</span>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6 space-y-6">
        <livewire:nursery-monitor />
        <livewire:actuator-override />
        <livewire:alert-log-table />
    </main>

    @livewireScripts

    <script>
        const ctx = document.getElementById('microclimateChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['08:00', '10:00', '12:00', '14:00', '16:00', '18:00'],
                    datasets: [
                        { label: 'Soil Moisture (%)', data: [62, 58, 45, 31, 55, 58], borderColor: '#2563eb', tension: 0.3 },
                        { label: 'Temperature (°C)', data: [26, 29, 34, 35, 30, 28], borderColor: '#d97706', tension: 0.3 },
                        { label: 'Humidity (%)', data: [75, 68, 52, 42, 64, 68], borderColor: '#0891b2', tension: 0.3 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: false } }
                }
            });
        }
    </script>
</body>
</html>