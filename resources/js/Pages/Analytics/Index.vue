<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { Line, Doughnut } from 'vue-chartjs';
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  ArcElement
} from 'chart.js';

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  ArcElement
);

const props = defineProps({
    event: Object,
    stats: Object,
    days: Number,
});

// Visitor Chart Data
const chartData = computed(() => {
    return {
        labels: props.stats.daily_visits.map(d => d.date),
        datasets: [{
            label: 'Ziyaretçiler',
            backgroundColor: '#f43f5e',
            borderColor: '#f43f5e',
            data: props.stats.daily_visits.map(d => d.count),
            tension: 0.4,
            fill: true
        }]
    };
});

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            ticks: {
                stepSize: 1
            }
        }
    }
};

// Device Chart Data
const deviceData = computed(() => {
    return {
        labels: ['Mobil', 'Masaüstü'],
        datasets: [{
            backgroundColor: ['#f43f5e', '#ec4899'],
            data: [props.stats.devices?.mobile || 0, props.stats.devices?.desktop || 0]
        }]
    };
});

const deviceOptions = {
    responsive: true,
    maintainAspectRatio: false,
};

// RSVP Stats
const totalRsvp = computed(() => {
    return props.stats.rsvp_stats.reduce((acc, curr) => acc + parseInt(curr.count), 0);
});

const totalGuests = computed(() => {
    return props.stats.rsvp_stats.reduce((acc, curr) => acc + parseInt(curr.total_guests), 0);
});
</script>

<template>
    <Head title="Etkinlik Analitiği" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">📊 Analitik: {{ event.name }}</h2>
                    <p class="text-gray-500 text-sm mt-1">Son {{ days }} günlük performans verileri</p>
                </div>
                <Link :href="route('events.index')" class="text-gray-500 hover:text-gray-700 font-medium text-sm">
                    &larr; Etkinliklere Dön
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <!-- Total Views -->
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-rose-100 rounded-lg text-rose-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Toplam Görüntülenme</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.total_views }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Total RSVP -->
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-purple-100 rounded-lg text-purple-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Toplam Cevap</p>
                                <p class="text-2xl font-bold text-gray-900">{{ totalRsvp }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Total Guests -->
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-pink-100 rounded-lg text-pink-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Gelecek Misafir</p>
                                <p class="text-2xl font-bold text-gray-900">{{ totalGuests }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Ratio -->
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-blue-100 rounded-lg text-blue-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Mobil Trafik</p>
                                <p class="text-2xl font-bold text-gray-900">%{{ stats.total_views > 0 ? Math.round((stats.devices?.mobile / stats.total_views) * 100) : 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Chart -->
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">Ziyaretçi Grafiği</h3>
                    <div class="h-80">
                        <Line :data="chartData" :options="chartOptions" />
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Device Stats -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-6">Cihaz Dağılımı</h3>
                        <div class="h-64 flex justify-center">
                            <Doughnut :data="deviceData" :options="deviceOptions" />
                        </div>
                    </div>

                    <!-- RSVP Breakdown -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-6">Lcv Durumu</h3>
                        <div class="space-y-4">
                            <div v-for="status in stats.rsvp_stats" :key="status.status" class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                                <div class="flex items-center gap-3">
                                    <span class="w-3 h-3 rounded-full" :class="{
                                        'bg-green-500': status.status === 'attending',
                                        'bg-red-500': status.status === 'not_attending',
                                        'bg-yellow-500': status.status === 'maybe'
                                    }"></span>
                                    <span class="font-medium text-gray-700 capitalize">
                                        {{ status.status === 'attending' ? 'Katılıyor' : (status.status === 'not_attending' ? 'Katılmıyor' : 'Belirsiz') }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="block font-bold text-gray-900">{{ status.count }} Cevap</span>
                                    <span class="text-xs text-gray-500">{{ status.total_guests }} Kişi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
