<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    stats: Object,
    recentSales: Array,
    packages: Array,
    addons: Array,
    eventTypes: Object,
});

const getEventIcon = (type) => {
    const icons = { 
        'dugun': '💑', 
        'nisan': '💍', 
        'kina': '💃', 
        'bekarliga-veda': '🥂' 
    };
    return icons[type] || '💕';
};

const formatCurrency = (amount) => {
    const value = Number(amount || 0);
    return value.toLocaleString('tr-TR', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
};

const commissionAmount = (price, rate) => {
    const p = Number(price || 0);
    const r = Number(rate || 0);
    return (p * (r / 100)).toFixed(0);
};

const statsSafe = computed(() => props.stats || {});
const packagesList = computed(() => props.packages || []);
const addonsList = computed(() => props.addons || []);
const recentSales = computed(() => props.recentSales || []);
const eventTypes = computed(() => props.eventTypes || {});

const referralUrl = computed(() => {
    const origin = typeof window !== 'undefined' ? window.location.origin : '';
    return `${origin}/?ref=bayi`;
});

const copied = ref(false);
const copyLink = async () => {
    try {
        await navigator.clipboard.writeText(referralUrl.value);
        copied.value = true;
        setTimeout(() => (copied.value = false), 1500);
    } catch (e) {
        copied.value = false;
    }
};
</script>


<template>
    <Head title="Bayi Paneli" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Bayi Paneli 🏪</h2>
                    <p class="text-gray-500 text-sm mt-1">Çiftlere satışlarınızı ve komisyonlarınızı takip edin</p>
                </div>
                <div class="flex items-center gap-2 bg-emerald-50 px-4 py-2 rounded-xl border border-emerald-200">
                    <span class="text-emerald-600 font-medium">Bayi Durumu:</span>
                    <span class="inline-flex items-center gap-1 text-emerald-700 font-bold">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                        Aktif
                    </span>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <!-- Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Total Sales -->
                    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 text-white shadow-xl shadow-blue-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm font-medium">Toplam Satış</p>
                                <p class="text-4xl font-bold mt-2">{{ statsSafe.total_sales || 0 }}</p>
                                <p class="text-blue-200 text-sm mt-1">Bu ay: {{ statsSafe.this_month_sales || 0 }}</p>
                            </div>
                            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-3xl">💳</span>
                            </div>
                        </div>
                    </div>

                    <!-- Commission Balance -->
                    <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl p-6 text-white shadow-xl shadow-emerald-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-emerald-100 text-sm font-medium">Komisyon Bakiyesi</p>
                                <p class="text-4xl font-bold mt-2">₺{{ formatCurrency(statsSafe.available_balance || 0) }}</p>
                                <p class="text-emerald-200 text-sm mt-1">Onaylanmış & çekilebilir</p>
                            </div>
                            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-3xl">💰</span>
                            </div>
                        </div>
                    </div>

                    <!-- Click Count -->
                    <div class="bg-gradient-to-br from-purple-500 to-violet-600 rounded-2xl p-6 text-white shadow-xl shadow-purple-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-sm font-medium">Bu Ay Kazanç</p>
                                <p class="text-4xl font-bold mt-2">₺{{ formatCurrency(statsSafe.this_month_earnings || 0) }}</p>
                                <p class="text-purple-200 text-sm mt-1">Toplam: ₺{{ formatCurrency(statsSafe.total_earnings || 0) }}</p>
                            </div>
                            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-3xl">📈</span>
                            </div>
                        </div>
                    </div>

                    <!-- Pending -->
                    <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-6 text-white shadow-xl shadow-amber-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-amber-100 text-sm font-medium">Bekleyen Komisyon</p>
                                <p class="text-4xl font-bold mt-2">₺{{ formatCurrency(statsSafe.pending_earnings || 0) }}</p>
                                <p class="text-amber-200 text-sm mt-1">Satış sonrası onay bekliyor</p>
                            </div>
                            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-3xl">⏳</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Referral Link Section -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="p-6 bg-gradient-to-r from-rose-500 to-pink-600">
                        <h3 class="text-xl font-bold text-white flex items-center gap-2">
                            <span>🔗</span> Referans Linkiniz
                        </h3>
                        <p class="text-rose-100 text-sm mt-1">Bu linki paylaşarak komisyon kazanın</p>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3">
                            <input 
                                type="text" 
                                readonly 
                                :value="referralUrl"
                                class="flex-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-rose-500"
                            >
                            <button 
                                @click="copyLink"
                                :class="copied ? 'bg-green-600' : 'bg-rose-600 hover:bg-rose-700'"
                                class="px-6 py-3 text-white rounded-xl transition-colors font-medium flex items-center gap-2"
                            >
                                <svg v-if="!copied" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                </svg>
                                <svg v-else class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ copied ? 'Kopyalandı!' : 'Kopyala' }}
                            </button>
                        </div>
                        <div class="mt-4 flex gap-3">
                            <button class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-green-500 text-white rounded-xl hover:bg-green-600 transition-colors font-medium">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                WhatsApp'ta Paylaş
                            </button>
                            <button class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition-colors font-medium">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                Facebook'ta Paylaş
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Recent Sales & Payout -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Recent Sales -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900">Son Satışlar</h3>
                        </div>
                        <div class="divide-y divide-gray-50">
                            <div
                                v-for="sale in recentSales"
                                :key="sale.id"
                                class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-rose-100 rounded-full flex items-center justify-center text-xl">
                                        {{ getEventIcon(sale.event_type) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">
                                            {{ sale.customer_name || 'Müşteri' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ eventTypes?.[sale.event_type] || sale.event_type }} • {{ new Date(sale.created_at).toLocaleDateString('tr-TR') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-gray-600 block text-xs">+%{{ sale.commission_rate }}</span>
                                    <span class="text-green-600 font-bold">+₺{{ formatCurrency(sale.commission_amount) }}</span>
                                </div>
                            </div>
                            <div v-if="!recentSales?.length" class="p-6 text-center text-gray-500 text-sm">
                                Henüz satış bulunmuyor
                            </div>
                        </div>
                        <div class="p-4 bg-gray-50 border-t border-gray-100">
                            <Link :href="route('dealer.sales')" class="text-rose-600 font-medium text-sm hover:text-rose-700">Tüm satışları görüntüle →</Link>
                        </div>
                    </div>

                    <!-- Payout Info -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900">Ödeme Bilgileri</h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm text-gray-600">Çekilebilir Bakiye</span>
                                    <span class="text-2xl font-bold text-emerald-600">₺{{ formatCurrency(statsSafe.available_balance || 0) }}</span>
                                </div>
                                <Link :href="route('dealer.payouts')" class="w-full inline-flex mt-3 px-4 py-2.5 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition-colors justify-center">
                                    Ödeme Talep Et
                                </Link>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-xl">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500">Onay Bekleyen</span>
                                    <span class="text-gray-900 font-medium">₺{{ formatCurrency(statsSafe.pending_earnings || 0) }}</span>
                                </div>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-xl">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500">Toplam Kazanç</span>
                                    <span class="text-gray-900 font-medium">₺{{ formatCurrency(statsSafe.total_earnings || 0) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Catalog Section -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-purple-600 to-indigo-700">
                        <h3 class="text-xl font-bold text-white flex items-center gap-2">
                            <span>💍</span> Düğün & Nişan Paketleri ile Komisyonlar
                        </h3>
                        <p class="text-purple-100 text-sm mt-1">Çiftlere sunabileceğiniz paketler ve kazançlarınız</p>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div
                                v-for="product in packagesList"
                                :key="product.id"
                                class="border border-gray-200 rounded-2xl overflow-hidden hover:shadow-lg transition-shadow"
                            >
                                <div class="h-32 bg-gradient-to-br from-rose-400 to-pink-500 flex items-center justify-center">
                                    <span class="text-6xl">{{ product.icon || '📦' }}</span>
                                </div>
                                <div class="p-4 space-y-2">
                                    <h4 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                                        {{ product.name }}
                                        <span v-if="product.is_popular" class="text-xs px-2 py-1 rounded-full bg-amber-100 text-amber-700">Popüler</span>
                                    </h4>
                                    <p class="text-sm text-gray-500">{{ product.description }}</p>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-gray-600">Satış fiyatı</span>
                                        <span class="text-gray-900 font-semibold">₺{{ formatCurrency(product.price) }}</span>
                                    </div>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-gray-600">Komisyon</span>
                                        <span class="text-green-600 font-semibold">+₺{{ commissionAmount(product.price, product.dealer_commission_rate) }} (%{{ product.dealer_commission_rate }})</span>
                                    </div>
                                    <div v-if="product.features?.length" class="pt-2 border-t border-gray-100">
                                        <p class="text-xs text-gray-500 mb-1">Öne çıkanlar:</p>
                                        <ul class="text-xs text-gray-700 space-y-1">
                                            <li v-for="(feat, idx) in product.features.slice(0,3)" :key="idx" class="flex items-center gap-1">
                                                <span>•</span> <span>{{ feat }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="!packagesList?.length" class="p-6 text-center text-gray-500">
                            Aktif paket bulunamadı.
                        </div>

                        <!-- Commission Info -->
                        <div class="mt-6 p-4 bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl border border-emerald-200">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-2xl">💡</div>
                                <div>
                                    <p class="font-medium text-emerald-800">Nasıl Kazanırsınız?</p>
                                    <p class="text-sm text-emerald-600 mt-1">Referans linkiniz üzerinden yapılan her satıştan, ürünün komisyon oranı kadar kazanç elde edersiniz. Komisyonlar onaylandığında bakiyenize eklenir.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add-on Products Section -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-teal-600 to-cyan-700">
                        <h3 class="text-xl font-bold text-white flex items-center gap-2">
                            <span>✨</span> Ek Özellik Ürünleri
                        </h3>
                        <p class="text-teal-100 text-sm mt-1">Her ek özellik satışından da komisyon kazanın</p>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div
                                v-for="addon in addonsList"
                                :key="addon.id"
                                class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition-shadow"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center text-2xl">
                                        {{ addon.icon || '✨' }}
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">{{ addon.name }}</h4>
                                        <div class="flex items-center justify-between mt-1 text-sm">
                                            <span class="text-gray-500">₺{{ formatCurrency(addon.price) }}</span>
                                            <span class="text-green-600 font-bold">+₺{{ commissionAmount(addon.price, addon.dealer_commission_rate) }}</span>
                                        </div>
                                        <p v-if="addon.description" class="text-xs text-gray-500 mt-1">{{ addon.description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="!addonsList?.length" class="p-6 text-center text-gray-500">
                            Aktif ek ürün bulunamadı.
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
