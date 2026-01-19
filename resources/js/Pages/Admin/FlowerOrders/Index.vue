<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    orders: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const status = ref(props.filters?.status || '');
const paymentStatus = ref(props.filters?.payment_status || '');

const applyFilters = () => {
    router.get(route('admin.flower-orders.index'), {
        search: search.value,
        status: status.value,
        payment_status: paymentStatus.value,
    }, { preserveState: true });
};

const statusColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    confirmed: 'bg-blue-100 text-blue-800',
    preparing: 'bg-purple-100 text-purple-800',
    shipped: 'bg-indigo-100 text-indigo-800',
    delivered: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
};

const paymentColors = {
    pending: 'bg-yellow-100 text-yellow-800',
    paid: 'bg-green-100 text-green-800',
    failed: 'bg-red-100 text-red-800',
    refunded: 'bg-gray-100 text-gray-800',
};
</script>

<template>
    <Head title="Çiçek Siparişleri" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Çiçek Siparişleri 📦</h2>
                    <p class="text-gray-500 text-sm mt-1">Tüm çiçek siparişlerini görüntüleyin</p>
                </div>
                <Link :href="route('admin.dashboard')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200">
                    ← Dashboard
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- Filters -->
                <div class="bg-white rounded-lg shadow p-4 mb-6 border border-gray-100">
                    <div class="grid md:grid-cols-4 gap-4">
                        <input v-model="search" @keyup.enter="applyFilters" type="text" placeholder="Ara..." 
                               class="px-4 py-2 border border-gray-300 rounded-lg">
                        
                        <select v-model="status" @change="applyFilters" class="px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">Tüm Durumlar</option>
                            <option value="pending">Beklemede</option>
                            <option value="confirmed">Onaylandı</option>
                            <option value="preparing">Hazırlanıyor</option>
                            <option value="shipped">Kargoda</option>
                            <option value="delivered">Teslim Edildi</option>
                            <option value="cancelled">İptal</option>
                        </select>

                        <select v-model="paymentStatus" @change="applyFilters" class="px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="">Tüm Ödemeler</option>
                            <option value="pending">Bekliyor</option>
                            <option value="paid">Ödendi</option>
                            <option value="failed">Başarısız</option>
                        </select>

                        <button @click="applyFilters" class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700">
                            Filtrele
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sipariş No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Davetiye</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alıcı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tutar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ödeme</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">İşlem</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="order in orders.data" :key="order.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-sm">
                                    {{ order.order_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    {{ order.event?.title || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ order.recipient_name }}</div>
                                    <div class="text-xs text-gray-500">{{ order.recipient_phone }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                    {{ order.total_amount }}₺
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="paymentColors[order.payment_status]" 
                                          class="px-2 py-1 text-xs font-semibold rounded-full">
                                        {{ order.payment_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="statusColors[order.order_status]" 
                                          class="px-2 py-1 text-xs font-semibold rounded-full">
                                        {{ order.order_status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <Link :href="route('admin.flower-orders.show', order.id)" 
                                          class="text-blue-600 hover:text-blue-900">Detay</Link>
                                </td>
                            </tr>
                            <tr v-if="!orders.data.length">
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    Sipariş bulunamadı
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
