<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    dealer: Object,
    salesData: Object,
    recentSales: Array,
});

const approveDealer = () => {
    router.post(route('admin.dealers.approve', props.dealer.id));
};

const suspendDealer = () => {
    if (confirm(`${props.dealer.name} bayisini askıya almak istediğinize emin misiniz?`)) {
        router.post(route('admin.dealers.suspend', props.dealer.id));
    }
};
</script>

<template>
    <Head :title="`Bayi: ${dealer.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ dealer.name }}</h2>
                    <p class="text-gray-500 text-sm mt-1">Bayi Detayları</p>
                </div>
                <Link :href="route('admin.dealers.index')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                    ← Bayilere Dön
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Dealer Info Card -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 bg-gradient-to-r from-amber-500 to-orange-600">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-6">
                                <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center text-white text-3xl font-bold">
                                    {{ dealer.name.charAt(0).toUpperCase() }}
                                </div>
                                <div class="text-white">
                                    <h3 class="text-2xl font-bold">{{ dealer.name }}</h3>
                                    <p class="opacity-80">{{ dealer.email }}</p>
                                    <span v-if="dealer.email_verified_at" class="inline-block mt-2 px-3 py-1 bg-white/20 rounded-full text-sm">
                                        ✓ Aktif Bayi
                                    </span>
                                    <span v-else class="inline-block mt-2 px-3 py-1 bg-yellow-400/30 rounded-full text-sm">
                                        Onay Bekliyor
                                    </span>
                                </div>
                            </div>
                            <div class="text-right text-white">
                                <p class="text-sm opacity-80">Komisyon Oranı</p>
                                <p class="text-3xl font-bold">%30</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sales Stats -->
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100 text-center">
                        <p class="text-3xl font-bold text-gray-900">{{ salesData.total_sales }}</p>
                        <p class="text-sm text-gray-500 mt-1">Toplam Satış</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100 text-center">
                        <p class="text-3xl font-bold text-emerald-600">₺{{ salesData.total_earnings.toLocaleString('tr-TR') }}</p>
                        <p class="text-sm text-gray-500 mt-1">Toplam Kazanç</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100 text-center">
                        <p class="text-3xl font-bold text-gray-900">{{ salesData.this_month_sales }}</p>
                        <p class="text-sm text-gray-500 mt-1">Bu Ay Satış</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100 text-center">
                        <p class="text-3xl font-bold text-emerald-600">₺{{ salesData.this_month_earnings.toLocaleString('tr-TR') }}</p>
                        <p class="text-sm text-gray-500 mt-1">Bu Ay Kazanç</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100 text-center">
                        <p class="text-3xl font-bold text-amber-600">₺{{ salesData.pending_payout.toLocaleString('tr-TR') }}</p>
                        <p class="text-sm text-gray-500 mt-1">Bekleyen Ödeme</p>
                    </div>
                </div>

                <!-- Recent Sales -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Son Satışlar</h3>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Müşteri</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ürün</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tutar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Komisyon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tarih</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="sale in recentSales" :key="sale.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ sale.customer }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ sale.product }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">₺{{ sale.amount }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-emerald-600">₺{{ sale.commission }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ sale.date }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Actions -->
                <div class="flex gap-4">
                    <button v-if="!dealer.email_verified_at" @click="approveDealer" class="px-6 py-3 bg-green-600 text-white rounded-xl font-medium hover:bg-green-700 transition-colors">
                        ✓ Bayiyi Onayla
                    </button>
                    <button v-else @click="suspendDealer" class="px-6 py-3 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition-colors">
                        Askıya Al
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
