<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const stats = [
    { value: '2.000+', label: 'Mutlu Çift' },
    { value: '15.000+', label: 'Gönderilen Davetiye' },
    { value: '%98', label: 'Müşteri Memnuniyeti' },
    { value: '2024', label: 'Kuruluş Yılı' }
];

const values = [
    {
        icon: '❤️',
        title: 'Müşteri Odaklılık',
        description: 'Her kararımızda müşterilerimizin ihtiyaçlarını ön planda tutuyoruz.'
    },
    {
        icon: '🚀',
        title: 'Yenilikçilik',
        description: 'Teknolojiyi yakından takip ediyor, sürekli yeni özellikler geliştiriyoruz.'
    },
    {
        icon: '🤝',
        title: 'Güvenilirlik',
        description: 'Verilerinizi güvende tutmak ve söz verdiğimiz hizmeti sunmak önceliğimiz.'
    },
    {
        icon: '✨',
        title: 'Kalite',
        description: 'Her detayda mükemmeliyeti hedefliyor, premium bir deneyim sunuyoruz.'
    }
];
</script>

<template>
    <Head title="Hakkımızda - Davetlink" />

    <PublicLayout>
        <!-- Hero Section -->
        <section class="pt-16 pb-12 bg-gradient-to-b from-gray-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-rose-50 text-rose-600 font-medium text-sm mb-4">
                    Hakkımızda
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    Özel Günlerinizi <br class="hidden sm:block"/>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-rose-600 to-orange-500">
                        Dijitalleştiriyoruz
                    </span>
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Davetlink, modern çiftlerin ve ailelerin özel günlerini daha kolay, daha şık ve daha akıllı yönetmelerini sağlayan dijital davetiye platformudur.
                </p>
            </div>
        </section>

        <!-- Story Section -->
        <section class="py-20 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="prose prose-lg max-w-none">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">Hikayemiz</h2>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Davetlink, 2024 yılında Türkiye'de dijital davetiye ihtiyacına çözüm sunmak amacıyla kuruldu. 
                        Kurucularımız kendi düğün organizasyonlarında yaşadıkları zorlukları — basılı davetiyelerin maliyet ve zamanı, 
                        LCV takibinin zorluğu, mekan bilgisini doğru aktarma gibi sorunları — çözmek için yola çıktı.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Bugün binlerce çift ve aile, özel günlerinde Davetlink'i tercih ediyor. 
                        QR kodlu davetiyeler, anlık LCV takibi, fotoğraf albümü ve daha birçok özellik ile 
                        organizasyonlarını kolaylaştırıyorlar.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Amacımız, her özel günün başlangıcını — daveti — benzersiz, etkili ve unutulmaz kılmak.
                    </p>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div v-for="(stat, index) in stats" :key="index" class="text-center p-6 rounded-2xl bg-white border border-gray-100">
                        <div class="text-4xl font-bold text-gray-900 mb-2">{{ stat.value }}</div>
                        <div class="text-gray-500">{{ stat.label }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="py-20 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">Değerlerimiz</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div v-for="(value, index) in values" :key="index" 
                         class="p-6 rounded-2xl bg-gray-50 text-center hover:bg-white hover:shadow-lg transition-all">
                        <div class="text-4xl mb-4">{{ value.icon }}</div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ value.title }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">{{ value.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team/Brand Section -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="p-8 rounded-3xl bg-white border border-gray-100">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-tr from-rose-500 to-orange-400 flex items-center justify-center mx-auto mb-6 text-white text-3xl font-bold">
                        D
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Davetlink</h2>
                    <p class="text-gray-600 mb-6">
                        Bir <a href="https://hakanyazici.com" target="_blank" rel="noopener noreferrer" class="text-rose-600 font-medium hover:text-rose-700">Hakan Yazıcı Dijital Ajans</a> ürünüdür.
                    </p>
                    <div class="flex items-center justify-center gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-rose-100 hover:text-rose-600 transition-colors">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gray-900">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-white mb-6">Sizinle Çalışmak İstiyoruz</h2>
                <p class="text-gray-400 text-lg mb-8">Davetiyenizi oluşturmaya bugün başlayın.</p>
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
