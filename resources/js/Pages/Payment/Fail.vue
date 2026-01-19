<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    message: {
        type: String,
        default: 'Ödeme işlemi tamamlanamadı.'
    }
});
</script>

<template>
    <Head title="Ödeme Başarısız" />

    <PublicLayout>
        <div class="min-h-screen bg-gradient-to-b from-red-50 to-white flex items-center justify-center px-4">
            <div class="max-w-md w-full">
                <div class="bg-white rounded-3xl shadow-2xl p-8 text-center">
                    <!-- Error Icon -->
                    <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-4">Ödeme Başarısız</h1>
                    <p class="text-gray-600 mb-8">{{ message }}</p>

                    <div class="space-y-3">
                        <Link 
                            :href="route('wizard.payment')" 
                            class="block w-full px-8 py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold hover:from-rose-600 hover:to-pink-600 transition-all"
                        >
                            Tekrar Dene
                        </Link>
                        <Link 
                            :href="route('home')" 
                            class="block w-full px-8 py-4 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition-all"
                        >
                            Ana Sayfaya Dön
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
