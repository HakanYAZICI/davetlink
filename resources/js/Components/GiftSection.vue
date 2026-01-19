<script setup>
const props = defineProps({
    event: Object,
});

const copyIban = async () => {
    if (props.event.gift_settings?.iban) {
        await navigator.clipboard.writeText(props.event.gift_settings.iban);
        alert('IBAN kopyalandı!');
    }
};
</script>

<template>
    <section v-if="event.show_gift_section && (event.gift_settings?.iban || event.gift_items?.length)" 
             class="py-16 px-6 bg-white border-t border-gray-100">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-10">
                <div class="text-4xl mb-4">🎁</div>
                <h2 class="text-3xl font-serif text-gray-900 mb-2">Hediye</h2>
                <p class="text-gray-600">Mutluluğumuza ortak olun</p>
            </div>
            
            <!-- IBAN Section -->
            <div v-if="event.gift_settings?.iban" class="bg-gradient-to-br from-rose-50 to-amber-50 p-8 rounded-xl shadow-lg mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    Banka Bilgileri
                </h3>
                <div class="space-y-4">
                    <div v-if="event.gift_settings.bank_name" class="flex justify-between items-center">
                        <span class="text-gray-600 font-medium">Banka:</span>
                        <span class="text-gray-900 font-semibold">{{ event.gift_settings.bank_name }}</span>
                    </div>
                    <div v-if="event.gift_settings.account_holder" class="flex justify-between items-center">
                        <span class="text-gray-600 font-medium">Hesap Sahibi:</span>
                        <span class="text-gray-900 font-semibold">{{ event.gift_settings.account_holder }}</span>
                    </div>
                    <div class="border-t border-rose-200 pt-4">
                        <div class="flex items-center justify-between bg-white p-4 rounded-lg">
                            <div class="flex-1">
                                <span class="text-xs text-gray-500 block mb-1">IBAN</span>
                                <span class="text-gray-900 font-mono font-semibold tracking-wide">{{ event.gift_settings.iban }}</span>
                            </div>
                            <button 
                                @click="copyIban"
                                class="ml-4 px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors flex items-center gap-2"
                            >
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                Kopyala
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gift Registry -->
            <div v-if="event.gift_items && event.gift_items.length" class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                <h3 class="text-xl font-semibold text-gray-900 mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Hediye Listesi
                </h3>
                <div class="space-y-3">
                    <div 
                        v-for="item in event.gift_items" 
                        :key="item.id"
                        class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:shadow-md transition-shadow"
                        :class="{ 'opacity-60 bg-gray-50': item.is_taken }"
                    >
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900">{{ item.name }}</h4>
                            <p v-if="item.is_taken" class="text-sm text-green-600 mt-1 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                Alındı
                                <span v-if="item.taken_by_name" class="text-gray-500">({{ item.taken_by_name }})</span>
                            </p>
                        </div>
                        <a 
                            v-if="item.link && !item.is_taken" 
                            :href="item.link" 
                            target="_blank"
                            class="ml-4 px-5 py-2.5 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors flex items-center gap-2 font-medium"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Satın Al
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
