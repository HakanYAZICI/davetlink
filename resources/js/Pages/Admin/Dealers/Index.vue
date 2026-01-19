<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    dealers: Object,
    stats: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');

const applyFilters = () => {
    router.get(route('admin.dealers.index'), {
        search: search.value,
    }, { preserveState: true });
};

const approveDealer = (dealer) => {
    router.post(route('admin.dealers.approve', dealer.id));
};

const suspendDealer = (dealer) => {
    if (confirm(`${dealer.name} bayisini askıya almak istediğinize emin misiniz?`)) {
        router.post(route('admin.dealers.suspend', dealer.id));
    }
};
</script>

<template>
    <Head title="Bayi Yönetimi" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Bayiler 🏪</h2>
                    <p class="text-gray-500 text-sm mt-1">Tüm bayileri ve komisyonlarını yönetin</p>
                </div>
                <Link :href="route('admin.dashboard')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                    ← Dashboard'a Dön
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Toplam Bayi</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.total_dealers }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Aktif Bayiler</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.active_dealers }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Bu Ay Katılan</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.this_month }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commission Info -->
                <div class="bg-gradient-to-r from-emerald-500 to-green-600 rounded-xl p-6 text-white">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center text-2xl">
                            💰
                        </div>
                        <div>
                            <p class="text-lg font-bold">Bayi Komisyon Oranı: %30</p>
                            <p class="opacity-80">Tüm ürünlerde bayilere %30 komisyon uygulanmaktadır</p>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="bg-white rounded-xl shadow border border-gray-100 p-4">
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <input 
                                v-model="search"
                                type="text" 
                                placeholder="Bayi adı veya e-posta ara..." 
                                class="w-full rounded-lg border-gray-200 text-sm focus:border-amber-500 focus:ring-amber-500"
                                @keyup.enter="applyFilters"
                            />
                        </div>
                        <button @click="applyFilters" class="px-4 py-2 bg-amber-600 text-white rounded-lg text-sm font-medium hover:bg-amber-700 transition-colors">
                            Ara
                        </button>
                    </div>
                </div>

                <!-- Dealers Table -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bayi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Davetiye</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satış</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kazanç</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="dealer in dealers.data" :key="dealer.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-full flex items-center justify-center text-white font-bold">
                                            {{ dealer.name.charAt(0).toUpperCase() }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ dealer.name }}</div>
                                            <div class="text-sm text-gray-500">{{ dealer.email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ dealer.events_count || 0 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ dealer.total_sales || 0 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-emerald-600">
                                    ₺{{ dealer.total_earnings?.toLocaleString('tr-TR') || '0' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span v-if="dealer.email_verified_at" class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                        ✓ Aktif
                                    </span>
                                    <span v-else class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">
                                        Onay Bekliyor
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <Link :href="route('admin.dealers.show', dealer.id)" class="text-amber-600 hover:text-amber-900 mr-3">Detay</Link>
                                    <button v-if="!dealer.email_verified_at" @click="approveDealer(dealer)" class="text-green-600 hover:text-green-900 mr-3">Onayla</button>
                                    <button v-else @click="suspendDealer(dealer)" class="text-red-600 hover:text-red-900">Askıya Al</button>
                                </td>
                            </tr>
                            <tr v-if="!dealers.data?.length">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    Henüz bayi bulunmuyor.
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div v-if="dealers.links && dealers.links.length > 3" class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500">
                                {{ dealers.from }} - {{ dealers.to }} / {{ dealers.total }} bayi
                            </p>
                            <div class="flex gap-2">
                                <Link 
                                    v-for="link in dealers.links" 
                                    :key="link.label"
                                    :href="link.url || '#'"
                                    :class="[
                                        'px-3 py-1 rounded text-sm',
                                        link.active ? 'bg-amber-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100',
                                        !link.url && 'opacity-50 cursor-not-allowed'
                                    ]"
                                    v-html="link.label"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
