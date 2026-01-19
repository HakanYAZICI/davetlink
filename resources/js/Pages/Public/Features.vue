<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const features = [
    {
        icon: '📱',
        title: 'QR Kod Teknolojisi',
        description: 'Her davetiye için benzersiz QR kod oluşturulur. Basılı davetiyelere ekleyin veya dijital olarak paylaşın. Misafirleriniz tek tarama ile tüm detaylara ulaşır.',
        color: 'rose'
    },
    {
        icon: '✅',
        title: 'LCV Takip Sistemi',
        description: 'Misafirleriniz tek tıkla katılım durumlarını bildirir. Gelenler, gelemeyenler ve bekleyenler anlık olarak panelinizde güncellenir.',
        color: 'green'
    },
    {
        icon: '📸',
        title: 'Anı Albümü',
        description: 'Misafirleriniz etkinlik günü çektikleri fotoğrafları davetiye sayfasına yükleyebilir. Tüm anılar tek bir yerde, sizinle sonsuza dek kalır.',
        color: 'blue'
    },
    {
        icon: '💬',
        title: 'WhatsApp Entegrasyonu',
        description: 'Davetiyenizi tek tıkla WhatsApp üzerinden sınırsız kişiye gönderin. Kolay paylaşım, hızlı ulaşım.',
        color: 'green'
    },
    {
        icon: '📍',
        title: 'Konum & Navigasyon',
        description: 'Google Maps entegrasyonu ile mekan bilgileri otomatik eklenir. Misafirleriniz tek tıkla yol tarifi alabilir.',
        color: 'red'
    },
    {
        icon: '⏰',
        title: 'Geri Sayım Sayacı',
        description: 'Büyük güne kalan süreyi gösteren şık geri sayım sayacı. Heyecanı artırın, tarihi unutulmaz kılın.',
        color: 'purple'
    },
    {
        icon: '🎨',
        title: 'Modern Şablonlar',
        description: 'Klasik, modern, bohem ve daha birçok tarzda profesyonelce tasarlanmış şablonlar. Kendi stilinizi yansıtın.',
        color: 'pink'
    },
    {
        icon: '📊',
        title: 'Detaylı Raporlama',
        description: 'Kaç kişi geliyor, kaç kişi gelemiyor, toplam yetişkin ve çocuk sayısı gibi detaylı raporlara anında erişin.',
        color: 'indigo'
    },
    {
        icon: '💍',
        title: 'Hediye Takı & İstek Listesi',
        description: 'IBAN bilgilerinizi ve istek listenizi paylaşın. Misafirleriniz ne hediye alacağını kolayca görebilir.',
        color: 'yellow'
    },
    {
        icon: '🌸',
        title: 'Çiçek Siparişi',
        description: 'Misafirleriniz size çiçek gönderebilir. Çiçek siparişleri otomatik olarak size bildirilir.',
        color: 'pink'
    },
    {
        icon: '🔔',
        title: 'Bildirimler',
        description: 'Yeni LCV yanıtları, fotoğraf yüklemeleri ve çiçek siparişleri için anlık bildirimler alın.',
        color: 'orange'
    },
    {
        icon: '🔒',
        title: 'Güvenli Altyapı',
        description: 'SSL sertifikası ile korunan güvenli altyapı. Verileriniz şifreli olarak saklanır.',
        color: 'gray'
    }
];
</script>

<template>
    <Head title="Özellikler - Davetlink" />

    <PublicLayout>
        <!-- Hero Section -->
        <section class="pt-16 pb-12 bg-gradient-to-b from-gray-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-blue-50 text-blue-600 font-medium text-sm mb-4">
                    Özellikler
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    Etkileyici Davetiyeler İçin <br class="hidden sm:block"/>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-rose-600 to-orange-500">
                        Güçlü Özellikler
                    </span>
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Davetlink ile davetiyelerinizi bir üst seviyeye taşıyın. Her detay düşünüldü.
                </p>
            </div>
        </section>

        <!-- Features Grid -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="(feature, index) in features" :key="index" 
                         class="p-8 rounded-3xl bg-gray-50 hover:bg-white hover:shadow-xl transition-all border border-transparent hover:border-gray-100 group">
                        <div class="text-4xl mb-6 group-hover:scale-110 transition-transform">{{ feature.icon }}</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ feature.title }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gray-900">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-white mb-6">Tüm Bu Özellikler Sizin İçin</h2>
                <p class="text-gray-400 text-lg mb-8">Ücretsiz planla hemen başlayın ve farkı görün.</p>
                <Link :href="route('register')" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-white text-gray-900 font-bold text-lg hover:bg-gray-100 transition-colors">
                    <span>Ücretsiz Başla</span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </Link>
            </div>
        </section>
    </PublicLayout>
</template>
