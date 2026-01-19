<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    message: {
        type: String,
        default: 'Ödemeniz başarıyla alındı!'
    }
});

</script>

<template>
    <Head title="Ödeme Başarılı" />

    <PublicLayout>
        <div class="min-h-screen bg-gradient-to-b from-green-50 to-white flex items-center justify-center px-4">
            <div class="max-w-md w-full">
                <div class="bg-white rounded-3xl shadow-2xl p-8 text-center">
                    <!-- Success Icon -->
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-4">Ödeme Başarılı!</h1>
                    <p class="text-gray-600 mb-8">{{ message }}</p>

                    <Link 
                        :href="route('dashboard')" 
                        class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-bold hover:from-green-600 hover:to-emerald-600 transition-all"
                    >
                        Dashboard'a Git
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>
