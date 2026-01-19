<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    event: Object,
    order: Object,
    paymentToken: String, // Token from backend
});

const form = useForm({
    payment_method: 'paytr', // paytr, bank_transfer
});

const showPayTRIframe = ref(!!props.paymentToken);
const isProcessing = ref(false);

// Watch for token changes
watch(() => props.paymentToken, (token) => {
    if (token) {
        showPayTRIframe.value = true;
    }
});

const processPayment = () => {
    if (form.payment_method === 'paytr' && props.order?.total_amount > 0) {
        isProcessing.value = true;
        form.post(route('flower.payment', props.event.slug), {
            preserveScroll: true,
            onSuccess: () => {
                // Page will reload with token
                isProcessing.value = false;
            },
            onError: () => {
                isProcessing.value = false;
            }
        });
    } else {
        // For bank transfer, just post
        form.post(route('flower.payment', props.event.slug));
    }
};

const bankDetails = {
    bank: 'Ziraat Bankası',
    recipient: 'Davetlink Teknoloji A.Ş.',
    iban: 'TR12 3456 7890 1234 5678 9012 34',
    desc: 'Lütfen açıklama kısmına telefon numaranızı yazınız.'
};
</script>

<template>
    <Head :title="`Çiçek Siparişi Ödeme - ${event.title}`" />

    <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white">
        <!-- Progress Bar -->
        <div class="bg-white shadow-sm">
            <div class="max-w-lg mx-auto px-4 py-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-sm font-medium text-gray-600">Ödeme</span>
                </div>
                <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full w-[85%] bg-gradient-to-r from-rose-500 to-pink-500 rounded-full"></div>
                </div>
            </div>
        </div>

        <div class="max-w-lg mx-auto px-4 py-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">🌸 Çiçek Siparişi Ödemesi</h1>
                <p class="text-gray-600">{{ event.title }} için çiçek siparişinizi tamamlayın</p>
            </div>

            <!-- Order Summary -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h3 class="font-bold text-gray-900 mb-4">Sipariş Özeti</h3>
                
                <div class="space-y-2 mb-4">
                    <div v-for="item in order?.items" :key="item.id" class="flex justify-between text-sm py-2 border-b border-gray-100">
                        <div>
                            <p class="font-medium text-gray-900">{{ item.product.name }}</p>
                            <p class="text-gray-500">{{ item.quantity }} adet × ₺{{ item.price_per_item }}</p>
                        </div>
                        <p class="font-bold text-gray-900">₺{{ item.subtotal }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between py-3 font-bold text-lg border-t">
                    <span>Toplam Tutar</span>
                    <span class="text-rose-600">₺{{ order?.total_amount }}</span>
                </div>
            </div>

            <!-- Payment Method Selection -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
                <div class="flex border-b border-gray-100">
                    <button 
                        @click="form.payment_method = 'paytr'"
                        :class="`flex-1 py-4 text-sm font-bold text-center transition-colors
                            ${form.payment_method === 'paytr' ? 'bg-rose-50 text-rose-600 border-b-2 border-rose-500' : 'text-gray-500 hover:bg-gray-50'}`">
                        💳 Kredi Kartı (PayTR)
                    </button>
                    <button 
                        @click="form.payment_method = 'bank_transfer'"
                        :class="`flex-1 py-4 text-sm font-bold text-center transition-colors
                            ${form.payment_method === 'bank_transfer' ? 'bg-rose-50 text-rose-600 border-b-2 border-rose-500' : 'text-gray-500 hover:bg-gray-50'}`">
                        🏦 Havale / EFT
                    </button>
                </div>

                <div class="p-6">
                    <!-- PayTR Iframe -->
                    <div v-if="form.payment_method === 'paytr'" class="space-y-4">
                        <!-- PayTR Iframe Container -->
                        <div v-if="showPayTRIframe && paymentToken" class="paytr-iframe-container">
                            <iframe 
                                :src="`https://www.paytr.com/odeme/guvenli/${paymentToken}`" 
                                id="paytriframe" 
                                frameborder="0" 
                                scrolling="no"
                                style="width: 100%; min-height: 600px;"
                            ></iframe>
                        </div>
                        
                        <!-- Before PayTR loads -->
                        <div v-else class="text-center py-8">
                            <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </div>
                            <p class="text-gray-600 font-medium">Güvenli ödeme sayfasını hazırlıyoruz...</p>
                            <p class="text-sm text-gray-500 mt-2">Lütfen aşağıdaki butona tıklayın</p>
                        </div>
                        
                        <div class="flex items-center gap-2 text-xs text-gray-500 bg-gray-50 p-3 rounded-lg">
                            <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <span>PayTR güvenli ödeme altyapısı ile korunmaktadır. Kart bilgileriniz hiç bir zaman sistemimizde saklanmaz.</span>
                        </div>
                    </div>

                    <!-- Bank Transfer Info -->
                    <div v-else class="space-y-6">
                        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                            <div class="flex gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 text-blue-600">
                                    ℹ️
                                </div>
                                <p class="text-sm text-blue-800">
                                    Lütfen ödemeyi yaparken açıklama kısmına <strong>telefon numaranızı</strong> yazmayı unutmayın. Ödemeniz kontrol edildikten sonra hesabınız aktif edilecektir.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="p-4 rounded-xl border border-gray-100 bg-gray-50">
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Banka Adı</p>
                                <p class="font-bold text-gray-900">{{ bankDetails.bank }}</p>
                            </div>
                            <div class="p-4 rounded-xl border border-gray-100 bg-gray-50">
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Alıcı Adı</p>
                                <p class="font-bold text-gray-900">{{ bankDetails.recipient }}</p>
                            </div>
                            <div class="p-4 rounded-xl border border-gray-100 bg-gray-50 relative group cursor-pointer" @click="navigator.clipboard.writeText(bankDetails.iban)">
                                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">IBAN (Tıklayıp Kopyala)</p>
                                <p class="font-mono font-bold text-gray-900 break-all">{{ bankDetails.iban }}</p>
                                <div class="absolute top-4 right-4 text-gray-400 group-hover:text-rose-500 transition-colors">
                                    📋
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <button 
                    @click="processPayment"
                    :disabled="isProcessing"
                    :class="`w-full py-4 text-white rounded-xl font-bold text-lg disabled:opacity-50 hover:shadow-lg active:scale-[0.98] transition-all
                        ${form.payment_method === 'paytr' 
                            ? 'bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600' 
                            : 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700'}`"
                >
                    <span v-if="isProcessing">İşleniyor...</span>
                    <span v-else>
                        {{ form.payment_method === 'paytr' ? `₺${order?.total_amount} Güvenli Öde` : 'Ödemeyi Yaptım / Bildir' }}
                    </span>
                </button>

                <Link :href="route('flower.cart.view', event.slug)" class="block w-full py-4 bg-gray-100 text-gray-600 rounded-xl font-bold text-center hover:bg-gray-200 transition-colors">
                    ← Sepete Dön
                </Link>
            </div>
            
            <p class="text-center text-xs text-gray-400 mt-6">
                © 2024 Davetlink. Tüm hakları saklıdır.
            </p>
        </div>
    </div>
</template>
