<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    event: Object,
    design: Object,
    hasExistingDesign: Boolean,
});

const steps = [
    { name: 'Tema', icon: '🎨', route: 'builder.themes', description: 'Davetiyenizin genel görünümünü seçin' },
    { name: 'Renkler', icon: '🌈', route: 'builder.colors', description: 'Renk paleti ve yazı tipini belirleyin' },
    { name: 'Medya', icon: '📸', route: 'builder.media', description: 'Fotoğraf ve müzik ekleyin' },
    { name: 'Önizleme', icon: '👀', route: 'builder.preview', description: 'Son halini görün ve tamamlayın' },
];
</script>

<template>
    <Head :title="`${event.title} - Davetiye Builder`" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white py-8">
            <div class="max-w-4xl mx-auto px-4">
                <!-- Header -->
                <div class="text-center mb-12">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-rose-100 text-rose-600 font-medium text-sm mb-4">
                        ✨ Özel Tasarım Builder
                    </span>
                    <h1 class="text-4xl font-bold text-gray-900 mb-3">{{ event.title }}</h1>
                    <p class="text-gray-600 text-lg">
                        Davetiyenizi adım adım özelleştirin ve benzersiz bir tasarım oluşturun
                    </p>
                </div>

                <!-- Steps Grid -->
                <div class="grid gap-4 mb-8">
                    <Link
                        v-for="(step, index) in steps"
                        :key="step.route"
                        :href="route(step.route, event.id)"
                        class="group flex items-center gap-4 p-6 bg-white rounded-2xl border-2 border-gray-100 hover:border-rose-200 hover:shadow-lg transition-all"
                    >
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-rose-100 to-pink-100 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                            {{ step.icon }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-rose-500">Adım {{ index + 1 }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">{{ step.name }}</h3>
                            <p class="text-gray-500 text-sm">{{ step.description }}</p>
                        </div>
                        <svg class="w-6 h-6 text-gray-300 group-hover:text-rose-400 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>

                <!-- Quick Start -->
                <div class="text-center">
                    <Link
                        :href="route('builder.themes', event.id)"
                        class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-full font-bold text-lg hover:shadow-xl hover:shadow-rose-200 active:scale-[0.98] transition-all"
                    >
                        <span>{{ hasExistingDesign ? 'Tasarıma Devam Et' : 'Tasarıma Başla' }}</span>
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>

                <!-- Info Box -->
                <div class="mt-12 p-6 bg-amber-50 rounded-2xl border border-amber-100">
                    <div class="flex items-start gap-4">
                        <div class="text-3xl">💡</div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">İpucu</h4>
                            <p class="text-gray-600 text-sm">
                                Her adımda yaptığınız değişiklikler otomatik olarak kaydedilir. 
                                İstediğiniz zaman geri dönüp düzenleme yapabilirsiniz. 
                                Önizleme adımında davetiyenizin son halini görebilirsiniz.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
