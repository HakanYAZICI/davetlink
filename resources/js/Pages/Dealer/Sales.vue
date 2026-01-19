<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    commissions: Object,
    filters: Object,
    eventTypes: Object,
});

const getStatusBadge = (status) => {
    const badges = {
        pending: 'bg-yellow-100 text-yellow-700',
        approved: 'bg-green-100 text-green-700',
        paid: 'bg-blue-100 text-blue-700',
        cancelled: 'bg-red-100 text-red-700',
    };
    return badges[status] || 'bg-gray-100 text-gray-700';
};

const getStatusLabel = (status) => {
    const labels = { pending: 'Bekliyor', approved: 'Onaylı', paid: 'Ödendi', cancelled: 'İptal' };
    return labels[status] || status;
};
</script>

<template>
    <Head title="Satışlarım - Bayi Paneli" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Satışlarım</h2>
                    <p class="text-gray-500 text-sm mt-1">Kaydettiğiniz tüm satışlar</p>
                </div>
                <Link :href="route('dealer.sales.create')" class="px-6 py-3 bg-rose-500 text-white rounded-xl font-medium hover:bg-rose-600 transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Yeni Satış Kaydet
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Müşteri</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Etkinlik</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Satış Tutarı</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Komisyon</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Durum</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tarih</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="commission in commissions.data" :key="commission.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ commission.customer_name }}</div>
                                    <div class="text-sm text-gray-500">{{ commission.customer_phone }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-700">{{ eventTypes[commission.event_type] || commission.event_type }}</span>
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ parseFloat(commission.sale_amount).toLocaleString('tr-TR') }} ₺
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-green-600 font-bold">{{ parseFloat(commission.commission_amount).toLocaleString('tr-TR') }} ₺</span>
                                    <span class="text-gray-400 text-sm ml-1">({{ commission.commission_rate }}%)</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="getStatusBadge(commission.status)" class="px-3 py-1 rounded-full text-sm font-medium">
                                        {{ getStatusLabel(commission.status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ new Date(commission.created_at).toLocaleDateString('tr-TR') }}
                                </td>
                            </tr>
                            <tr v-if="!commissions.data?.length">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <div class="text-4xl mb-4">📋</div>
                                    <p>Henüz satış kaydınız bulunmuyor.</p>
                                    <Link :href="route('dealer.sales.create')" class="inline-block mt-4 px-6 py-2 bg-rose-500 text-white rounded-xl hover:bg-rose-600 transition-colors">
                                        İlk Satışınızı Kaydedin
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div v-if="commissions.links?.length > 3" class="px-6 py-4 border-t border-gray-100 flex justify-center gap-2">
                        <template v-for="link in commissions.links" :key="link.label">
                            <Link v-if="link.url" 
                                :href="link.url" 
                                class="px-3 py-1 rounded-lg text-sm"
                                :class="link.active ? 'bg-rose-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                v-html="link.label"
                            />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
