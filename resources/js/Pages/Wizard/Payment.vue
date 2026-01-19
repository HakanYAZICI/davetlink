<script setup>
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    package: Object,
    wizardData: Object,
    paymentToken: String,
    paymentMethod: String, // from session
});

const bankDetails = {
    bank: 'Ziraat Bankası',
    recipient: 'Davetlink Teknoloji A.Ş.',
    iban: 'TR12 3456 7890 1234 5678 9012 34',
    desc: 'Lütfen açıklama kısmına telefon numaranızı yazınız.'
};
</script>

<template>
    <Head title="Ödeme" />

    <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white">
        <!-- Progress Bar -->
        <div class="bg-white shadow-sm">
            <div class="max-w-4xl mx-auto px-4 py-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-sm font-medium text-gray-600">Ödeme</span>
                </div>
                <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full w-[85%] bg-gradient-to-r from-rose-500 to-pink-500 rounded-full"></div>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 py-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Ödemeyi Tamamlayın</h1>
                <p class="text-gray-600">{{ paymentMethod === 'bank_transfer' ? 'Havale bilgileri' : 'Güvenli ödeme altyapısı' }}</p>
            </div>

            <!-- Order Summary -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h3 class="font-bold text-gray-900 mb-4">Sipariş Özeti</h3>
                
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div>
                        <p class="font-medium text-gray-900">{{ package?.name }} Paketi</p>
                        <p class="text-sm text-gray-500">{{ package?.description }}</p>
                    </div>
                    <div class="text-right">
                        <p v-if="package?.original_price && package.original_price > package.price" class="text-sm text-gray-400 line-through">₺{{ package.original_price }}</p>
                        <p class="text-xl font-bold text-gray-900">₺{{ package?.price }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between py-3 font-bold text-lg">
                    <span>Toplam Tutar</span>
                    <span class="text-rose-600">₺{{ package?.price }}</span>
                </div>
            </div>

            <!-- PayTR Iframe (Credit Card) -->
            <div v-if="paymentMethod === 'paytr' && paymentToken" class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
                <div class="p-4 bg-gradient-to-r from-rose-500 to-pink-500">
                    <h3 class="font-bold text-white text-center">💳 Güvenli Ödeme</h3>
                </div>
                <div class="relative w-full overflow-y-auto" style="height: 80vh; min-height: 600px;">
                    <iframe 
                        :src="`https://www.paytr.com/odeme/guvenli/${paymentToken}`"
                        class="w-full h-full"
                        frameborder="0"
                        scrolling="yes"
                    ></iframe>
                </div>
            </div>

            <!-- Bank Transfer Details -->
            <div v-else-if="paymentMethod === 'bank_transfer'" class="space-y-6">
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
                    <div class="flex gap-3 mb-4">
                        <div class="text-3xl">🏦</div>
                        <div>
                            <h3 class="font-bold text-blue-900 mb-1">Havale / EFT Bilgileri</h3>
                            <p class="text-blue-700 text-sm">Aşağıdaki hesaba ödemenizi yapın ve bildirin</p>
                        </div>
                    </div>

                    <div class="space-y-3 bg-white rounded-xl p-4">
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600">Banka:</span>
                            <span class="font-bold text-gray-900">{{ bankDetails.bank }}</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600">Alıcı:</span>
                            <span class="font-bold text-gray-900">{{ bankDetails.recipient }}</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600">IBAN:</span>
                            <span class="font-mono font-bold text-gray-900">{{ bankDetails.iban }}</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600">Tutar:</span>
                            <span class="font-bold text-rose-600">₺{{ package?.price }}</span>
                        </div>
                        <div class="bg-amber-50 p-3 rounded-lg">
                            <p class="text-sm text-amber-900"><strong>Önemli:</strong> {{ bankDetails.desc }}</p>
                        </div>
                    </div>
                </div>

                <!-- Continue Button for Bank Transfer -->
                <Link 
                    :href="route('wizard.register')" 
                    class="block w-full py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-bold text-center hover:shadow-lg transition-all"
                >
                    Havale Yaptım, Devam Et →
                </Link>
            </div>

            <!-- Help Text -->
            <div class="text-center text-sm text-gray-500 mt-6">
                <p>🔒 256-bit SSL şifreleme ile güvenli ödeme</p>
            </div>
        </div>
    </div>
</template>
