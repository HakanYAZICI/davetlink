<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const steps = [
    {
        number: '01',
        title: 'Ücretsiz Kayıt Olun',
        description: 'E-posta adresiniz ve şifrenizle sadece 30 saniyede kayıt olun. Kredi kartı gerekmez.',
        icon: '👤',
        color: 'rose'
    },
    {
        number: '02',
        title: 'Etkinlik Oluşturun',
        description: 'Düğün, nişan, kına veya doğum günü etkinliğinizin bilgilerini girin. Tarih, saat, mekan ve detayları ekleyin.',
        icon: '📝',
        color: 'orange'
    },
    {
        number: '03',
        title: 'Şablonunuzu Seçin',
        description: 'Onlarca profesyonelce tasarlanmış şablon arasından tarzınıza uygun olanı seçin. İsterseniz kişiselleştirin.',
        icon: '🎨',
        color: 'pink'
    },
    {
        number: '04',
        title: 'Paylaşın',
        description: 'Davetiyenizin unique linkini veya QR kodunu WhatsApp, SMS veya e-posta ile misafirlerinize gönderin.',
        icon: '📤',
        color: 'blue'
    },
    {
        number: '05',
        title: 'Takip Edin',
        description: 'Misafirlerinizin LCV yanıtlarını anlık olarak panelinizden takip edin. Kimler geliyor, kimler gelemiyor görün.',
        icon: '📊',
        color: 'green'
    }
];
</script>

<template>
    <Head title="Nasıl Çalışır? - Davetlink" />

    <PublicLayout>
        <!-- Hero Section -->
        <section class="pt-16 pb-12 bg-gradient-to-b from-gray-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-orange-50 text-orange-600 font-medium text-sm mb-4">
                    Nasıl Çalışır?
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    5 Kolay Adımda <br class="hidden sm:block"/>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-rose-600 to-orange-500">
                        Profesyonel Davetiye
                    </span>
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Dakikalar içinde etkileyici dijital davetiyenizi oluşturun ve paylaşın.
                </p>
            </div>
        </section>

        <!-- Steps Section -->
        <section class="py-20 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="space-y-12">
                    <div v-for="(step, index) in steps" :key="index" 
                         class="flex items-start gap-6 group">
                        <!-- Step Number -->
                        <div class="flex-shrink-0">
                            <div :class="`w-16 h-16 rounded-2xl flex items-center justify-center text-2xl font-bold text-white shadow-lg
                                ${step.color === 'rose' ? 'bg-gradient-to-br from-rose-500 to-rose-600' : ''}
                                ${step.color === 'orange' ? 'bg-gradient-to-br from-orange-500 to-orange-600' : ''}
                                ${step.color === 'pink' ? 'bg-gradient-to-br from-pink-500 to-pink-600' : ''}
                                ${step.color === 'blue' ? 'bg-gradient-to-br from-blue-500 to-blue-600' : ''}
                                ${step.color === 'green' ? 'bg-gradient-to-br from-green-500 to-green-600' : ''}
                                group-hover:scale-110 transition-transform`">
                                {{ step.icon }}
                            </div>
                        </div>
                        
                        <!-- Step Content -->
                        <div class="flex-1 pt-2">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-sm font-bold text-gray-400">ADIM {{ step.number }}</span>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ step.title }}</h3>
                            <p class="text-gray-600 leading-relaxed text-lg">{{ step.description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Video Placeholder Section -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Görsel Anlatım</h2>
                <div class="aspect-video rounded-3xl bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center overflow-hidden">
                    <div class="text-center">
                        <div class="w-20 h-20 rounded-full bg-white/80 flex items-center justify-center mx-auto mb-4 shadow-xl">
                            <svg class="w-10 h-10 text-rose-600 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </div>
                        <p class="text-gray-600 font-medium">Tanıtım videosu yakında...</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gray-900">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-white mb-6">Hazır mısınız?</h2>
                <p class="text-gray-400 text-lg mb-8">Sadece 5 dakikanızı ayırın, harika bir davetiye oluşturun.</p>
                <Link :href="route('register')" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-white text-gray-900 font-bold text-lg hover:bg-gray-100 transition-colors">
                    <span>Hemen Başla — Ücretsiz</span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </Link>
            </div>
        </section>
    </PublicLayout>
</template>
