<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    recentUsers: Array,
    recentEvents: Array,
    recentPayments: Array,
    pendingDealers: Number,
});
</script>

<template>
    <Head title="Admin Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Admin Panel 🛡️</h2>
                    <p class="text-gray-500 text-sm mt-1">Sistem durumunu ve kullanıcı aktivitelerini izleyin</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <!-- Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Total Users -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">Toplam Kullanıcı</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ stats?.total_users || 0 }}</p>
                                <div class="flex items-center gap-1 mt-2 text-sm">
                                    <span class="text-green-500">+{{ stats?.this_month_users || 0 }}</span>
                                    <span class="text-gray-400">bu ay</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Total Events -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">Toplam Davetiye</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ stats?.total_events || 0 }}</p>
                                <div class="flex items-center gap-1 mt-2 text-sm">
                                    <span class="text-green-500">+{{ stats?.this_month_events || 0 }}</span>
                                    <span class="text-gray-400">bu ay</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-rose-200">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Revenue -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">Toplam Gelir</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">₺{{ stats?.revenue || '0' }}</p>
                                <div class="flex items-center gap-1 mt-2 text-sm">
                                    <span class="text-green-500">₺{{ stats?.this_month_revenue || '0' }}</span>
                                    <span class="text-gray-400">bu ay</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-emerald-200">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Dealers -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">Aktif Bayiler</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ stats?.dealers || 0 }}</p>
                                <div class="flex items-center gap-1 mt-2 text-sm">
                                    <span class="text-amber-500">{{ pendingDealers || 0 }}</span>
                                    <span class="text-gray-400">onay bekliyor</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-amber-200">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-2 md:grid-cols-7 gap-4">
                    <Link :href="route('admin.users.index')" class="bg-white rounded-xl p-4 shadow border border-gray-100 hover:shadow-lg hover:border-blue-200 transition-all text-left group">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m12 5.197v-4m0 0V8m0 4h-4m4 0h4" />
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900">Kullanıcılar</span>
                    </Link>
                    <Link :href="route('admin.events.index')" class="bg-white rounded-xl p-4 shadow border border-gray-100 hover:shadow-lg hover:border-rose-200 transition-all text-left group">
                        <div class="w-10 h-10 bg-rose-100 rounded-lg flex items-center justify-center text-rose-600 group-hover:scale-110 transition-transform mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900">Davetiyeler</span>
                    </Link>
                    <Link :href="route('admin.payments.index')" class="bg-white rounded-xl p-4 shadow border border-gray-100 hover:shadow-lg hover:border-emerald-200 transition-all text-left group">
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900">Ödemeler</span>
                    </Link>
                    <Link :href="route('admin.dealers.index')" class="bg-white rounded-xl p-4 shadow border border-gray-100 hover:shadow-lg hover:border-amber-200 transition-all text-left group">
                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center text-amber-600 group-hover:scale-110 transition-transform mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900">Bayiler</span>
                    </Link>
                    <Link :href="route('admin.products.index')" class="bg-white rounded-xl p-4 shadow border border-gray-100 hover:shadow-lg hover:border-purple-200 transition-all text-left group">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center text-purple-600 group-hover:scale-110 transition-transform mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900">Ürünler & Fiyatlar</span>
                    </Link>
                    <Link :href="route('admin.leads.index')" class="bg-white rounded-xl p-4 shadow border border-gray-100 hover:shadow-lg hover:border-indigo-200 transition-all text-left group">
                        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900">Leadler</span>
                    </Link>
                    <Link :href="route('admin.seo-pages.index')" class="bg-white rounded-xl p-4 shadow border border-gray-100 hover:shadow-lg hover:border-fuchsia-200 transition-all text-left group">
                        <div class="w-10 h-10 bg-fuchsia-100 rounded-lg flex items-center justify-center text-fuchsia-600 group-hover:scale-110 transition-transform mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 12h2m-2 4h2m-2-8h2m-6 0a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H9a2 2 0 01-2-2V8z" />
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900">SEO & Slug</span>
                    </Link>
                    <Link :href="route('admin.settings.index')" class="bg-white rounded-xl p-4 shadow border border-gray-100 hover:shadow-lg hover:border-gray-300 transition-all text-left group">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-600 group-hover:scale-110 transition-transform mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <span class="font-medium text-gray-900">Ayarlar</span>
                    </Link>
                </div>

                <!-- Recent Activity & Pending -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Recent Users -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-900">Son Kayıt Olan Kullanıcılar</h3>
                            <Link :href="route('admin.users.index')" class="text-sm text-blue-600 hover:underline">Tümünü Gör →</Link>
                        </div>
                        <div class="divide-y divide-gray-50">
                            <div v-for="user in recentUsers" :key="user.id" class="p-4 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ user.name?.charAt(0).toUpperCase() }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">{{ user.name }}</p>
                                    <p class="text-xs text-gray-500">{{ user.email }}</p>
                                </div>
                                <span class="text-xs text-gray-400">{{ new Date(user.created_at).toLocaleDateString('tr-TR') }}</span>
                            </div>
                            <div v-if="!recentUsers?.length" class="p-8 text-center text-gray-500">
                                Henüz kullanıcı yok
                            </div>
                        </div>
                    </div>

                    <!-- Recent Events -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-900">Son Oluşturulan Davetiyeler</h3>
                            <Link :href="route('admin.events.index')" class="text-sm text-rose-600 hover:underline">Tümünü Gör →</Link>
                        </div>
                        <div class="divide-y divide-gray-50">
                            <div v-for="event in recentEvents" :key="event.id" class="p-4 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                                <div class="w-10 h-10 bg-gradient-to-br from-rose-500 to-pink-600 rounded-full flex items-center justify-center text-white">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">{{ event.title }}</p>
                                    <p class="text-xs text-gray-500">{{ event.user?.name }} • {{ event.type }}</p>
                                </div>
                                <span :class="{
                                    'bg-green-100 text-green-800': event.status === 'published',
                                    'bg-yellow-100 text-yellow-800': event.status === 'draft',
                                }" class="px-2 py-1 text-xs font-medium rounded-full">
                                    {{ event.status }}
                                </span>
                            </div>
                            <div v-if="!recentEvents?.length" class="p-8 text-center text-gray-500">
                                Henüz davetiye yok
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Payments -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900">💳 Son Ödemeler</h3>
                        <Link :href="route('admin.payments.index')" class="text-sm text-emerald-600 hover:underline">Tümünü Gör →</Link>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kullanıcı</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tutar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sağlayıcı</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tarih</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-for="payment in recentPayments" :key="payment.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ payment.user?.name || 'N/A' }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">₺{{ payment.amount }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ payment.provider }}</td>
                                    <td class="px-6 py-4">
                                        <span :class="{
                                            'bg-green-100 text-green-800': payment.status === 'paid',
                                            'bg-yellow-100 text-yellow-800': payment.status === 'pending',
                                            'bg-red-100 text-red-800': payment.status === 'failed',
                                        }" class="px-2 py-1 text-xs font-medium rounded-full">
                                            {{ payment.status === 'paid' ? 'Ödendi' : payment.status === 'pending' ? 'Bekliyor' : 'Başarısız' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ new Date(payment.created_at).toLocaleDateString('tr-TR') }}
                                    </td>
                                </tr>
                                <tr v-if="!recentPayments?.length">
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">Henüz ödeme yok</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
