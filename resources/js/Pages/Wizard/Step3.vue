<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    packages: Array,
    wizardData: Object,
});

const form = useForm({
    package_id: props.wizardData?.step3?.package_id || '',
    payment_method: 'paytr', // Default credit card
});

const selectPackage = (pkg) => {
    form.package_id = pkg.id;
};

const selectedPackage = computed(() => {
    return props.packages?.find(p => p.id === form.package_id);
});

const submit = () => {
    form.post(route('wizard.step3'));
};
</script>

<template>
    <Head title="Davetiye Oluştur - Paket Seçimi" />

    <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white">
        <!-- Progress Bar -->
        <div class="bg-white shadow-sm">
            <div class="max-w-2xl mx-auto px-4 py-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-sm font-medium text-gray-600">Adım 3/4</span>
                </div>
                <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full w-3/4 bg-gradient-to-r from-rose-500 to-pink-500 rounded-full"></div>
                </div>
            </div>
        </div>

        <div class="max-w-2xl mx-auto px-4 py-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Paket Seçin</h1>
                <p class="text-gray-600">İhtiyacınıza uygun paketi seçin.</p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Package Cards -->
                <div class="space-y-4">
                    <div 
                        v-for="pkg in packages" 
                        :key="pkg.id"
                        @click="selectPackage(pkg)"
                        :class="[
                            'relative p-6 rounded-2xl border-2 cursor-pointer transition-all',
                            form.package_id === pkg.id 
                                ? 'border-rose-500 bg-rose-50 shadow-lg shadow-rose-100' 
                                : 'border-gray-200 hover:border-gray-300 bg-white'
                        ]"
                    >
                        <!-- Popular Badge -->
                        <div v-if="pkg.is_popular" class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-1 bg-gradient-to-r from-rose-500 to-pink-500 text-white text-xs font-bold rounded-full">
                            En Popüler
                        </div>

                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-2xl">{{ pkg.icon || '📦' }}</span>
                                    <h3 class="text-xl font-bold text-gray-900">{{ pkg.name }}</h3>
                                </div>
                                <p class="text-gray-600 text-sm mb-4">{{ pkg.description }}</p>
                                
                                <!-- Features -->
                                <ul v-if="pkg.features" class="space-y-2">
                                    <li v-for="(feature, i) in pkg.features" :key="i" class="flex items-center gap-2 text-sm text-gray-700">
                                        <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ feature }}
                                    </li>
                                </ul>
                            </div>

                            <!-- Price -->
                            <div class="text-right flex-shrink-0">
                                <div v-if="pkg.original_price && pkg.original_price > pkg.price" class="text-sm text-gray-400 line-through">
                                    ₺{{ pkg.original_price }}
                                </div>
                                <div class="text-3xl font-bold text-gray-900">
                                    {{ pkg.price > 0 ? '₺' + pkg.price : 'Ücretsiz' }}
                                </div>
                            </div>
                        </div>

                        <!-- Selection Indicator -->
                        <div v-if="form.package_id === pkg.id" class="absolute top-4 right-4 w-6 h-6 bg-rose-500 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Selection (only for paid packages) -->
                <div v-if="selectedPackage && selectedPackage.price > 0" class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Ödeme Yöntemi Seçin</h3>
                    
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-all" :class="form.payment_method === 'paytr' ? 'border-rose-500 bg-rose-50' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" v-model="form.payment_method" value="paytr" class="w-5 h-5 text-rose-600">
                            <div class="flex-1">
                                <div class="font-bold text-gray-900">💳 Kredi Kartı</div>
                                <div class="text-sm text-gray-600">Güvenli ödeme ile hemen başlayın</div>
                            </div>
                        </label>
                        
                        <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition-all" :class="form.payment_method === 'bank_transfer' ? 'border-rose-500 bg-rose-50' : 'border-gray-200 hover:border-gray-300'">
                            <input type="radio" v-model="form.payment_method" value="bank_transfer" class="w-5 h-5 text-rose-600">
                            <div class="flex-1">
                                <div class="font-bold text-gray-900">🏦 Havale / EFT</div>
                                <div class="text-sm text-gray-600">Banka havalesi ile ödeme yapın</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-4">
                    <Link :href="route('wizard.step2')" class="flex-1 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-center hover:bg-gray-300 transition-colors">
                        ← Geri
                    </Link>
                    <button 
                        type="submit" 
                        :disabled="form.processing || !form.package_id" 
                        class="flex-[2] py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold text-lg disabled:opacity-50 hover:shadow-lg active:scale-[0.98] transition-all"
                    >
                        {{ selectedPackage?.price > 0 ? 'Ödemeye Geç →' : 'Devam Et →' }}
                    </button>
                </div>

                <!-- Guarantee -->
                <div class="text-center text-sm text-gray-500">
                    <p>✓ 14 gün para iade garantisi</p>
                </div>
            </form>
        </div>
    </div>
</template>
