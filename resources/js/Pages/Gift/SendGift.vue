<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    event: Object,
    giftTemplates: Object,
});

const selectedCategory = ref('all');

const categories = computed(() => {
    return props.giftTemplates ? Object.keys(props.giftTemplates) : [];
});

const filteredGifts = computed(() => {
    if (selectedCategory.value === 'all' && props.giftTemplates) {
        return Object.values(props.giftTemplates).flat();
    }
    return props.giftTemplates?.[selectedCategory.value] || [];
});

const copyIban = async () => {
    if (props.event.gift_settings?.iban) {
        await navigator.clipboard.writeText(props.event.gift_settings.iban);
        alert('IBAN kopyalandı!');
    }
};
</script>

<template>
    <Head :title="`Hediye Gönder - ${event.title}`" />

    <div class="min-h-screen bg-gradient-to-br from-amber-50 via-rose-50 to-purple-50 relative overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-gradient-to-br from-rose-200 to-amber-200 rounded-full opacity-20 blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-gradient-to-br from-purple-200 to-pink-200 rounded-full opacity-20 blur-3xl animate-pulse" style="animation-delay: 2s"></div>
        </div>

        <!-- Header with Glassmorphism -->
        <div class="relative backdrop-blur-md bg-white/70 border-b border-white/20 shadow-lg">
            <div class="max-w-7xl mx-auto px-6 py-8">
                <a :href="`/davet/${event.slug}`" class="group inline-flex items-center gap-2 text-gray-600 hover:text-rose-600 transition-all duration-300 mb-6">
                    <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="font-medium">Davetiyeye Dön</span>
                </a>
                <div class="flex items-center gap-4">
                    <div class="text-6xl">🎁</div>
                    <div>
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-rose-600 to-amber-600 bg-clip-text text-transparent">Hediye Gönder</h1>
                        <p class="text-gray-600 mt-2 text-lg">{{ event.title }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="relative max-w-7xl mx-auto px-6 py-12 space-y-8">
            <!-- IBAN Card with Premium Design -->
            <div v-if="event.gift_settings?.iban" 
                 class="group relative backdrop-blur-xl bg-gradient-to-br from-white/90 to-white/70 rounded-3xl shadow-2xl p-8 border border-white/50 hover:shadow-rose-200/50 transition-all duration-500 hover:-translate-y-1">
                <div class="absolute inset-0 bg-gradient-to-br from-amber-400/10 to-rose-400/10 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="relative flex items-start gap-6">
                    <div class="text-7xl animate-bounce">💰</div>
                    <div class="flex-1">
                        <h2 class="text-3xl font-bold text-gray-900 mb-6">Banka Transferi</h2>
                        <div class="space-y-4 bg-white/80 backdrop-blur-sm rounded-2xl p-6 border border-gray-100/50 shadow-inner">
                            <div v-if="event.gift_settings.bank_name" class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Banka</span>
                                <span class="text-gray-900 font-bold text-lg">{{ event.gift_settings.bank_name }}</span>
                            </div>
                            <div v-if="event.gift_settings.account_holder" class="flex justify-between items-center">
                                <span class="text-gray-600 font-medium">Hesap Sahibi</span>
                                <span class="text-gray-900 font-bold text-lg">{{ event.gift_settings.account_holder }}</span>
                            </div>
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex-1">
                                        <span class="text-xs text-gray-500 uppercase tracking-wider block mb-2">IBAN</span>
                                        <span class="text-gray-900 font-mono font-bold text-lg tracking-wide">{{ event.gift_settings.iban }}</span>
                                    </div>
                                    <button 
                                        @click="copyIban"
                                        class="px-6 py-3 bg-gradient-to-r from-amber-500 to-rose-500 text-white rounded-xl hover:from-amber-600 hover:to-rose-600 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl hover:scale-105"
                                    >
                                        <span class="flex items-center gap-2">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                            </svg>
                                            Kopyala
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gift Suggestions Modern Card -->
            <div v-if="giftTemplates && Object.keys(giftTemplates).length > 0" 
                 class="backdrop-blur-xl bg-white/90 rounded-3xl shadow-2xl p-8 border border-white/50">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-rose-600 to-purple-600 bg-clip-text text-transparent mb-2">Hediye Önerileri</h2>
                    <p class="text-gray-600 text-lg">Sizin için özenle seçilmiş hediye fikirleri</p>
                </div>
                
                <!-- Category Pills with Modern Design -->
                <div class="flex flex-wrap gap-3 mb-10 pb-8 border-b border-gray-200/50">
                    <button 
                        @click="selectedCategory = 'all'"
                        :class="selectedCategory === 'all' 
                            ? 'bg-gradient-to-r from-rose-500 to-amber-500 text-white shadow-lg shadow-rose-500/30' 
                            : 'bg-white/80 text-gray-700 hover:bg-white border border-gray-200'"
                        class="px-6 py-3 rounded-full font-semibold transition-all duration-300 hover:scale-105 hover:shadow-lg"
                    >
                        <span class="flex items-center gap-2">
                            <span>Tümü</span>
                            <span class="text-sm opacity-80">({{ Object.values(giftTemplates).flat().length }})</span>
                        </span>
                    </button>
                    <button 
                        v-for="category in categories" 
                        :key="category"
                        @click="selectedCategory = category"
                        :class="selectedCategory === category 
                            ? 'bg-gradient-to-r from-rose-500 to-amber-500 text-white shadow-lg shadow-rose-500/30' 
                            : 'bg-white/80 text-gray-700 hover:bg-white border border-gray-200'"
                        class="px-6 py-3 rounded-full font-semibold transition-all duration-300 hover:scale-105 hover:shadow-lg"
                    >
                        <span class="flex items-center gap-2">
                            <span>{{ category }}</span>
                            <span class="text-sm opacity-80">({{ giftTemplates[category].length }})</span>
                        </span>
                    </button>
                </div>
                
                <!-- Premium Gift Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <a 
                        v-for="gift in filteredGifts" 
                        :key="gift.id"
                        :href="gift.link || '#'"
                        :target="gift.link ? '_blank' : '_self'"
                        class="group relative backdrop-blur-sm bg-white/90 rounded-2xl overflow-hidden border border-gray-100/50 hover:shadow-2xl hover:shadow-rose-200/30 transition-all duration-500 hover:-translate-y-2"
                    >
                        <!-- Image with Overlay -->
                        <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-gray-100 to-gray-50">
                            <img v-if="gift.image_url" :src="gift.image_url" :alt="gift.name" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div v-else class="w-full h-full flex items-center justify-center bg-gradient-to-br from-amber-100 via-rose-100 to-purple-100">
                                <span class="text-8xl opacity-80">🎁</span>
                            </div>
                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="font-bold text-xl text-gray-900 group-hover:text-rose-600 transition-colors duration-300 mb-2">
                                {{ gift.name }}
                            </h3>
                            
                            <p v-if="gift.description" class="text-sm text-gray-600 mb-4 line-clamp-2">
                                {{ gift.description }}
                            </p>

                            <!-- Price Badge -->
                            <div v-if="gift.suggested_price" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-500 to-rose-500 text-white rounded-full font-bold text-lg mb-4 shadow-lg">
                                ~{{ gift.suggested_price }}₺
                            </div>

                            <!-- Link Button -->
                            <div v-if="gift.link" class="flex items-center gap-2 text-rose-600 font-semibold group-hover:gap-3 transition-all">
                                <span>Satın Al</span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Empty State -->
                <div v-if="filteredGifts.length === 0" class="text-center py-20">
                    <div class="text-8xl mb-6 opacity-30">🎁</div>
                    <p class="text-gray-500 text-xl font-medium">Bu kategoride henüz hediye bulunmuyor</p>
                </div>
            </div>

            <!-- No Gifts Message -->
            <div v-else class="backdrop-blur-xl bg-white/90 rounded-3xl shadow-2xl p-16 text-center border border-white/50">
                <div class="text-9xl mb-6 opacity-20">🎁</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Henüz Hediye Eklenmemiş</h3>
                <p class="text-gray-600">Yakında harika hediye önerileri eklenecek!</p>
            </div>
        </div>
    </div>
</template>
