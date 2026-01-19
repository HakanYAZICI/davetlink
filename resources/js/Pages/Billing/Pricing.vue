<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    packages: Array
});

const form = useForm({});

const subscribe = (packageId) => {
    if (confirm('Bu paketi satın almak istediğinize emin misiniz? (Demo: Ödeme başarılı sayılacaktır)')) {
        form.post(route('billing.checkout', packageId));
    }
};
</script>

<template>
    <Head title="Paketler ve Fiyatlandırma" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Paket Yükselt
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">
                        İhtiyacınıza Uygun Paket Seçin
                    </h3>
                    <p class="mt-4 text-xl text-gray-600 dark:text-gray-300">
                        Temel'den başlayın, ihtiyaçlarınıza göre yükseltin. Tüm paketler tek seferlik ödemedir.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Dynamic Package Cards -->
                    <div v-for="pkg in packages" :key="pkg.id" 
                         :class="`relative p-8 rounded-3xl bg-white dark:bg-gray-800 border-2 transition-all hover:-translate-y-2
                            ${pkg.is_popular ? 'border-rose-500 shadow-xl shadow-rose-100 dark:shadow-rose-900/20' : 'border-gray-200 dark:border-gray-700 hover:shadow-xl hover:border-gray-300 dark:hover:border-gray-600'}`">
                        
                        <!-- Popular Badge -->
                        <div v-if="pkg.is_popular" class="absolute -top-4 left-1/2 -translate-x-1/2">
                            <span class="px-4 py-1.5 rounded-full bg-gradient-to-r from-rose-500 to-orange-500 text-white text-sm font-bold shadow-lg">
                                ⭐ En Popüler
                            </span>
                        </div>

                        <div class="text-center">
                            <!-- Icon -->
                            <div class="text-4xl mb-4">{{ pkg.icon }}</div>
                            
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ pkg.name }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-sm mb-6">{{ pkg.description }}</p>
                            
                            <!-- Price -->
                            <div class="mb-8">
                                <span v-if="pkg.original_price" class="text-lg text-gray-400 line-through mr-2">₺{{ pkg.original_price }}</span>
                                <span class="text-5xl font-bold text-gray-900 dark:text-white">₺{{ pkg.price }}</span>
                                <span class="text-gray-500 dark:text-gray-400 text-sm block mt-1">/etkinlik başına</span>
                            </div>

                            <!-- Features List -->
                            <ul class="space-y-4 text-left mb-8">
                                <li v-for="(feature, fIndex) in pkg.features" :key="fIndex" class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-600 dark:text-gray-300">{{ feature }}</span>
                                </li>
                            </ul>

                            <!-- CTA Button -->
                            <button 
                                v-if="pkg.price > 0"
                                @click="subscribe(pkg.id)" 
                                :disabled="form.processing" 
                                :class="`w-full px-6 py-3 rounded-full font-semibold text-lg transition-all
                                    ${pkg.is_popular 
                                        ? 'bg-gradient-to-r from-rose-500 to-orange-500 text-white hover:shadow-xl hover:shadow-rose-200 dark:hover:shadow-rose-900/20' 
                                        : 'bg-gray-900 dark:bg-gray-700 text-white hover:bg-gray-800 dark:hover:bg-gray-600'}`">
                                {{ form.processing ? 'İşleniyor...' : 'Hemen Yükselt' }}
                            </button>
                            <button 
                                v-else
                                disabled 
                                class="w-full px-6 py-3 rounded-full font-medium text-gray-500 bg-gray-100 dark:bg-gray-700 dark:text-gray-400 cursor-not-allowed">
                                Mevcut Paketiniz
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="mt-12 text-center text-gray-500 dark:text-gray-400 text-sm">
                    Ödemeleriniz 256-bit SSL sertifikası ile korunmaktadır.
                </div>

                <!-- Guarantee Section -->
                <div class="mt-16 max-w-4xl mx-auto">
                    <div class="p-8 rounded-3xl bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border border-green-100 dark:border-green-800">
                        <div class="w-16 h-16 rounded-full bg-green-100 dark:bg-green-900/50 flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 text-center">14 Gün Para İade Garantisi</h3>
                        <p class="text-gray-600 dark:text-gray-300 max-w-xl mx-auto text-center">
                            Satın aldığınız paketten memnun kalmazsanız, 14 gün içinde koşulsuz para iade garantisi sunuyoruz.
                            Hiçbir risk almadan deneyin!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
