<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    payments: Object,
    stats: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const status = ref(props.filters?.status || '');
const provider = ref(props.filters?.provider || '');

const applyFilters = () => {
    router.get(route('admin.payments.index'), {
        search: search.value,
        status: status.value,
        provider: provider.value,
    }, { preserveState: true });
};

const statusLabels = {
    paid: { label: 'Ödendi', class: 'bg-green-100 text-green-800' },
    pending: { label: 'Bekliyor', class: 'bg-yellow-100 text-yellow-800' },
    failed: { label: 'Başarısız', class: 'bg-red-100 text-red-800' },
    refunded: { label: 'İade Edildi', class: 'bg-purple-100 text-purple-800' },
};

const showPaytrIframe = ref(false);
const paytrToken = ref(null);

const createTestPayment = () => {
    if (confirm('PayTR test ödemesi oluşturulsun mu?')) {
        router.post(route('admin.payments.create-test'), {}, {
            onSuccess: (page) => {
                console.log('📦 Full Page Props:', page.props);
                
                // Log PayTR response to console
                if (page.props.flash?.paytr_response) {
                    console.log('✅ PayTR Response:', page.props.flash.paytr_response);
                    
                    if (page.props.flash.paytr_response.success) {
                        console.log('🎫 PayTR Token:', page.props.flash.paytr_response.token);
                        console.log('🔑 Merchant OID:', page.props.flash.paytr_response.merchant_oid);
                        
                        // Show PayTR iframe
                        paytrToken.value = page.props.flash.paytr_response.token;
                        showPaytrIframe.value = true;
                    } else {
                        console.error('❌ PayTR Error:', page.props.flash.paytr_response.error);
                        alert('PayTR Hatası: ' + page.props.flash.paytr_response.error);
                    }
                } else {
                    console.warn('⚠️ No PayTR response in flash');
                }
                
                if (page.props.flash?.payment_id) {
                    console.log('💳 Payment ID:', page.props.flash.payment_id);
                }
                
                if (page.props.flash?.success) {
                    console.log('✅ Success Message:', page.props.flash.success);
                }
                
                if (page.props.flash?.error) {
                    console.error('❌ Error:', page.props.flash.error);
                    alert(page.props.flash.error);
                }
            },
            onError: (errors) => {
                console.error('📦 Full Errors:', errors);
                
                // Log PayTR error to console
                if (errors?.paytr_error) {
                    console.error('❌ PayTR Error:', errors.paytr_error);
                }
                
                if (errors?.paytr_response) {
                    console.error('❌ PayTR Response:', errors.paytr_response);
                }
                
                if (errors?.error) {
                    console.error('❌ Error Message:', errors.error);
                }
                
                alert(errors?.error || 'Hata oluştu!');
            }
        });
    }
};
</script>

<template>
    <Head title="Ödeme Yönetimi" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Ödemeler 💳</h2>
                    <p class="text-gray-500 text-sm mt-1">Tüm ödemeleri görüntüleyin ve takip edin</p>
                </div>
                <div class="flex gap-3">
                    <button 
                        @click="createTestPayment"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors">
                        🧪 Test Ödemesi
                    </button>
                    <Link :href="route('admin.dashboard')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                        ← Dashboard'a Dön
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl p-6 text-white">
                        <p class="text-sm opacity-80">Toplam Gelir</p>
                        <p class="text-3xl font-bold mt-1">₺{{ stats.total_revenue?.toLocaleString('tr-TR') || '0' }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <p class="text-sm text-gray-500">Bu Ay</p>
                        <p class="text-2xl font-bold text-emerald-600">₺{{ stats.this_month_revenue?.toLocaleString('tr-TR') || '0' }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <p class="text-sm text-gray-500">Ödenen</p>
                        <p class="text-2xl font-bold text-green-600">{{ stats.paid_count || 0 }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <p class="text-sm text-gray-500">Bekleyen</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ stats.pending_count || 0 }}</p>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <p class="text-sm text-gray-500">Başarısız</p>
                        <p class="text-2xl font-bold text-red-600">{{ stats.failed_count || 0 }}</p>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-xl shadow border border-gray-100 p-4">
                    <div class="flex flex-wrap gap-4">
                        <div class="flex-1 min-w-[200px]">
                            <input 
                                v-model="search"
                                type="text" 
                                placeholder="Referans veya kullanıcı ara..." 
                                class="w-full rounded-lg border-gray-200 text-sm focus:border-emerald-500 focus:ring-emerald-500"
                                @keyup.enter="applyFilters"
                            />
                        </div>
                        <select v-model="status" @change="applyFilters" class="rounded-lg border-gray-200 text-sm">
                            <option value="">Tüm Durumlar</option>
                            <option value="paid">Ödendi</option>
                            <option value="pending">Bekliyor</option>
                            <option value="failed">Başarısız</option>
                            <option value="refunded">İade Edildi</option>
                        </select>
                        <select v-model="provider" @change="applyFilters" class="rounded-lg border-gray-200 text-sm">
                            <option value="">Tüm Sağlayıcılar</option>
                            <option value="paytr">PayTR</option>
                            <option value="iyzico">Iyzico</option>
                            <option value="manual">Manuel</option>
                        </select>
                        <button @click="applyFilters" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition-colors">
                            Filtrele
                        </button>
                    </div>
                </div>

                <!-- Payments Table -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kullanıcı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tutar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sağlayıcı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Referans</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarih</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="payment in payments.data" :key="payment.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #{{ payment.id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ payment.user?.name || 'N/A' }}</div>
                                    <div class="text-xs text-gray-500">{{ payment.user?.email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">₺{{ payment.amount }}</div>
                                    <div class="text-xs text-gray-500">{{ payment.currency }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ payment.provider }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">
                                    {{ payment.provider_reference || '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="statusLabels[payment.status]?.class || 'bg-gray-100 text-gray-800'" class="px-2 py-1 text-xs font-medium rounded-full">
                                        {{ statusLabels[payment.status]?.label || payment.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ new Date(payment.created_at).toLocaleString('tr-TR') }}
                                </td>
                            </tr>
                            <tr v-if="!payments.data?.length">
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    Henüz ödeme bulunmuyor.
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div v-if="payments.links && payments.links.length > 3" class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500">
                                {{ payments.from }} - {{ payments.to }} / {{ payments.total }} ödeme
                            </p>
                            <div class="flex gap-2">
                                <Link 
                                    v-for="link in payments.links" 
                                    :key="link.label"
                                    :href="link.url || '#'"
                                    :class="[
                                        'px-3 py-1 rounded text-sm',
                                        link.active ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100',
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

    <!-- PayTR Payment iframe Modal -->
    <div v-if="showPaytrIframe" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-gray-900">💳 PayTR Test Ödemesi</h3>
                    <button @click="showPaytrIframe = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <p class="text-sm text-gray-500 mt-2">Test kredi kartı bilgileriyle ödeme yapabilirsiniz</p>
            </div>
            <div class="p-6">
                <!-- PayTR iframe -->
                <iframe 
                    :src="'https://www.paytr.com/odeme/guvenli/' + paytrToken" 
                    id="paytriframe" 
                    frameborder="0" 
                    scrolling="no" 
                    style="width: 100%; height: 600px;"
                    class="rounded-lg"
                ></iframe>
            </div>
            <div class="p-6 bg-gray-50 border-t border-gray-200">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm font-medium text-blue-900 mb-2">🧪 Test Kredi Kartı Bilgileri:</p>
                    <div class="text-xs text-blue-800 space-y-1">
                        <p>Kart No: <span class="font-mono font-semibold">4508 0345 0803 4509</span></p>
                        <p>Son Kullanma: <span class="font-mono font-semibold">12/26</span></p>
                        <p>CVV: <span class="font-mono font-semibold">123</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
