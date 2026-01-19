<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    application: Object,
});
</script>

<template>
    <Head title="Başvuru Alındı - Davetlink" />

    <PublicLayout>
        <section class="min-h-[70vh] flex items-center justify-center py-20 bg-gradient-to-br from-green-50 to-emerald-50">
            <div class="max-w-xl mx-auto px-4 text-center">
                <!-- Success Animation -->
                <div class="w-24 h-24 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-8 shadow-xl shadow-green-200 animate-bounce">
                    <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                    Başvurunuz Alındı! 🎉
                </h1>
                
                <p class="text-lg text-gray-600 mb-8">
                    Partner başvurunuz başarıyla kaydedildi. Ekibimiz en kısa sürede sizinle iletişime geçecektir.
                </p>

                <div class="bg-white rounded-2xl p-6 shadow-lg mb-8">
                    <h3 class="font-bold text-gray-900 mb-4">Sonraki Adımlar</h3>
                    <ul class="text-left space-y-3 text-gray-600">
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center flex-shrink-0 text-sm font-bold">1</span>
                            <span>Başvurunuz inceleniyor (1-2 iş günü)</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center flex-shrink-0 text-sm font-bold">2</span>
                            <span>Onaylandığında e-posta ile bilgilendirileceksiniz</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center flex-shrink-0 text-sm font-bold">3</span>
                            <span>Partner panelinize giriş yapıp kazanmaya başlayabilirsiniz</span>
                        </li>
                    </ul>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('home')" class="px-8 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all">
                        Ana Sayfaya Dön
                    </Link>
                    <a href="mailto:info@davetlink.tr" class="px-8 py-3 bg-rose-500 text-white rounded-xl font-medium hover:bg-rose-600 transition-all">
                        Bize Ulaşın
                    </a>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
