<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Section -->
            <div class="bg-white p-6 rounded-2xl shadow">
                <h1 class="text-2xl font-bold text-gray-800">Welcome back,  👋 {{ auth()->user()->name }}</h1>
                <p class="text-gray-500 mt-1">Here’s an overview of your account today.</p>
                <p>
                    <div>{{ auth()->user()->email }}</div>
                </p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                    <p class="text-sm text-gray-500">Users</p>
                    <h2 class="text-2xl font-bold">1,234</h2>
                </div>
                <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                    <p class="text-sm text-gray-500">Revenue</p>
                    <h2 class="text-2xl font-bold">$12,450</h2>
                </div>
                <div class="p-6 bg-white rounded-2xl shadow hover:shadow-lg transition">
                    <p class="text-sm text-gray-500">Tasks</p>
                    <h2 class="text-2xl font-bold">45</h2>
                </div>
         
              <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" 
        class="inline-flex items-center rounded-md border border-transparent bg-gray-900 
               px-3 py-1.5 text-sm font-medium text-white shadow-sm hover:bg-gray-800 
               focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2">
        Logout
    </button>
</form>


</div>
               

            <!-- Chart + Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Chart -->
                <div class="p-6 bg-white rounded-2xl shadow">
                    <h2 class="text-lg font-semibold mb-4">User Growth</h2>
                    <canvas id="userGrowthChart" class="h-56"></canvas>
                </div>

                <!-- Recent Activity -->
                <div class="p-6 bg-white rounded-2xl shadow">
                    <h2 class="text-lg font-semibold mb-4">Recent Activity</h2>
                    <ul class="space-y-3">
                        <li class="flex items-center space-x-2">
                            <span class="text-green-500">✔</span>
                            <span>User A logged in</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-blue-500">💳</span>
                            <span>Payment received</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <span class="text-yellow-500">📌</span>
                            <span>New Task created</span>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('userGrowthChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Users',
                    data: [50, 120, 180, 250, 400, 600],
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: true } }
            }
        });
    </script>
    @endpush
</x-app-layout>