<template>
  <div class="p-6">
    <h1 class="text-3xl font-bold mb-4">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
      <div class="bg-white shadow rounded p-4">
        <h2 class="text-xl font-semibold mb-2">Active Streams</h2>
        <p class="text-2xl font-bold text-blue-600">128</p>
      </div>
      <div class="bg-white shadow rounded p-4">
        <h2 class="text-xl font-semibold mb-2">Online Users</h2>
        <p class="text-2xl font-bold text-green-600">54</p>
      </div>
      <div class="bg-white shadow rounded p-4">
        <h2 class="text-xl font-semibold mb-2">EPG Updates</h2>
        <p class="text-2xl font-bold text-purple-600">3 Today</p>
      </div>
    </div>

    <div class="bg-white shadow rounded p-4 mb-6">
      <h2 class="text-xl font-semibold mb-4">System Logs</h2>
      <ul class="text-sm text-gray-700 space-y-2">
        <li>[12:10] User admin logged in.</li>
        <li>[12:15] Stream 192.168.1.5 restarted.</li>
        <li>[12:20] EPG auto-update triggered.</li>
        <li>[12:40] Reseller xyz added new user.</li>
      </ul>
    </div>

    <div class="bg-white shadow rounded p-4">
      <h2 class="text-xl font-semibold mb-4">User Activity</h2>
      <canvas id="userChart" height="150"></canvas>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import Chart from 'chart.js/auto'

onMounted(() => {
  const ctx = document.getElementById('userChart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
      datasets: [{
        label: 'User Sessions',
        data: [10, 12, 9, 14, 20, 18, 24],
        backgroundColor: 'rgba(59, 130, 246, 0.3)',
        borderColor: 'rgba(59, 130, 246, 1)',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: true }
      }
    }
  });
});
</script>

<style scoped>
canvas {
  max-width: 100%;
}
</style>
