<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const metaTitle = computed(() => props.seo?.seo_title || 'Sünnet Düğünü Davetiyesi Oluştur - Davetlink');
const metaDescription = computed(() => props.seo?.seo_description || 'Modern ve geleneksel temalarla sünnet düğünü davetiyeleri. QR kod, konum ve albüm özellikleriyle eksiksiz bir deneyim.');
const metaKeywords = computed(() => props.seo?.seo_keywords || '');

const features = [
    { icon: '🧒', title: 'Özel Tasarımlar', description: 'Sünnet düğünü için özel hazırlanmış temalar' },
    { icon: '✅', title: 'LCV Takibi', description: 'Misafirlerin katılım durumunu takip edin' },
    { icon: '📍', title: 'Konum Paylaşımı', description: 'Düğün salonu bilgilerini kolayca paylaşın' },
    { icon: '📸', title: 'Fotoğraf Albümü', description: 'Misafirlerin çektiği anılar tek yerde' },
    { icon: '💐', title: 'Hediye & Takı', description: 'IBAN ve hediye listesi paylaşımı' },
    { icon: '💬', title: 'WhatsApp Paylaşım', description: 'Akrabalara saniyede ulaştırın' }
];

const benefits = [
    { title: 'Tüm Akrabalara Hızlı Ulaşım', desc: 'WhatsApp\'tan saniyeler içinde yüzlerce kişiye gönderin.' },
    { title: 'Kişi Sayısını Net Bilin', desc: 'LCV ile kimler geliyor, kaç kişi olacak önceden görün.' },
    { title: 'Anıları Biriktirin', desc: 'Misafirler fotoğraf yüklesin, tüm anılar bir arada kalsın.' },
    { title: 'Takı & Hediye Yönetimi', desc: 'IBAN bilgilerinizi güvenli şekilde paylaşın.' }
];
</script>

<template>
    <Head :title="metaTitle">
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>

    <PublicLayout>
        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-blue-950 via-sky-900 to-blue-950">
            <!-- Festive Elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="festive festive-1">🎊</div>
                <div class="festive festive-2">⭐</div>
                <div class="festive festive-3">🌙</div>
                <div class="festive festive-4">✨</div>
                <div class="festive festive-5">🎉</div>
                <div class="festive festive-6">⭐</div>
            </div>

            <!-- Gradient Orbs -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="orb orb-blue-1"></div>
                <div class="orb orb-blue-2"></div>
            </div>
            
            <div class="relative z-10 text-center text-white px-4 max-w-5xl py-20">
                <div class="glass-card inline-flex items-center gap-2 px-5 py-2.5 rounded-full mb-8">
                    <span class="text-xl">🎉</span>
                    <span class="text-sky-200 font-medium">Bayram Havası</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold mb-8 tracking-tight leading-tight">
                    Modern <br />
                    <span class="gradient-text-blue">Sünnet Düğünü Davetiyeleri</span>
                </h1>
                
                <p class="text-xl md:text-2xl mb-12 text-white/70 max-w-2xl mx-auto leading-relaxed">
                    Oğlunuzun bu özel gününü en güzel şekilde duyurun. 
                    <span class="text-white font-medium">Dijital ve şık sünnet düğünü davetiyeleri.</span>
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('wizard.step1')" 
                          class="group px-10 py-5 bg-white text-blue-900 rounded-2xl font-bold text-lg shadow-2xl shadow-blue-500/30 hover:shadow-blue-500/50 transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-2">
                        <span>Ücretsiz Sünnet Davetiyesi Oluştur</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
                <svg class="w-6 h-6 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-32 bg-white relative">
            <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-blue-950 to-transparent"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-blue-100 to-sky-100 text-blue-600 font-semibold text-sm mb-6">
                        Özellikler
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Sünnet Düğünü Davetiyenizde Neler Var?</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Bu özel günü mükemmel kılacak özellikler</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="(feature, index) in features" :key="index" 
                         class="group p-8 rounded-3xl bg-gradient-to-br from-blue-50 to-sky-50 border border-blue-100 hover:shadow-2xl hover:shadow-blue-100 transition-all duration-300 hover:-translate-y-2">
                        <div class="text-5xl mb-6 group-hover:scale-125 transition-transform duration-300">{{ feature.icon }}</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ feature.title }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="py-32 bg-gradient-to-br from-blue-50 via-sky-50 to-blue-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <span class="inline-block px-5 py-2 rounded-full bg-blue-100 text-blue-600 font-semibold text-sm mb-6">
                            Avantajlar
                        </span>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-8">Neden Dijital Sünnet Davetiyesi?</h2>
                        
                        <div class="space-y-6">
                            <div v-for="(benefit, index) in benefits" :key="index" class="flex items-start gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-400 to-sky-500 flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg mb-1">{{ benefit.title }}</h4>
                                    <p class="text-gray-600">{{ benefit.desc }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="aspect-[4/5] rounded-3xl overflow-hidden shadow-2xl">
                            <img src="/images/landing/sunnet-hero.png" alt="Sünnet Düğünü Davetiyesi" class="w-full h-full object-cover" />
                        </div>
                        <!-- Floating decorative elements -->
                        <div class="absolute -top-4 -right-4 w-20 h-20 bg-gradient-to-br from-amber-400 to-yellow-500 rounded-2xl shadow-xl animate-bounce"></div>
                        <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-gradient-to-br from-blue-400 to-sky-500 rounded-2xl shadow-xl animate-pulse"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Trust Section -->
        <section class="py-32 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-blue-100 to-sky-100 text-blue-600 font-semibold text-sm mb-6">
                        Güvenilir
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Binlerce Aile Bize Güveniyor</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Özel günlerinizde yanınızdayız</p>
                </div>

                <div class="grid md:grid-cols-4 gap-8">
                    <div class="text-center p-8 rounded-3xl bg-gradient-to-br from-blue-50 to-sky-50 border border-blue-100">
                        <div class="text-4xl font-bold text-blue-600 mb-2">2.000+</div>
                        <div class="text-gray-600">Mutlu Aile</div>
                    </div>
                    <div class="text-center p-8 rounded-3xl bg-gradient-to-br from-blue-50 to-sky-50 border border-blue-100">
                        <div class="text-4xl font-bold text-blue-600 mb-2">15.000+</div>
                        <div class="text-gray-600">Gönderilen Davetiye</div>
                    </div>
                    <div class="text-center p-8 rounded-3xl bg-gradient-to-br from-blue-50 to-sky-50 border border-blue-100">
                        <div class="text-4xl font-bold text-blue-600 mb-2">%98</div>
                        <div class="text-gray-600">Memnuniyet</div>
                    </div>
                    <div class="text-center p-8 rounded-3xl bg-gradient-to-br from-blue-50 to-sky-50 border border-blue-100">
                        <div class="text-4xl font-bold text-blue-600 mb-2">7/24</div>
                        <div class="text-gray-600">Destek</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-32 bg-gradient-to-br from-blue-950 via-sky-900 to-blue-950 relative overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="festive festive-1">🎊</div>
                <div class="festive festive-3">⭐</div>
                <div class="festive festive-5">🌙</div>
            </div>
            <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
                <div class="w-32 h-32 mx-auto mb-8 rounded-3xl overflow-hidden shadow-2xl">
                    <img src="/images/landing/sunnet-hero.png" alt="Sünnet Düğünü" class="w-full h-full object-cover" />
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Sünnet Düğünü Davetiyenizi Oluşturun</h2>
                <p class="text-white/60 text-xl mb-10 max-w-2xl mx-auto">
                    Ücretsiz başlayın, dakikalar içinde şık davetiyeniz hazır.
                </p>
                <Link :href="route('wizard.step1')" class="inline-flex items-center gap-3 px-10 py-5 rounded-2xl bg-white text-blue-900 font-bold text-xl hover:bg-gray-100 hover:scale-105 transition-all shadow-2xl shadow-blue-500/30">
                    <span>Ücretsiz Başla</span>
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </Link>
            </div>
        </section>
    </PublicLayout>
</template>

<style scoped>
.gradient-text-blue {
    background: linear-gradient(135deg, #7dd3fc, #38bdf8, #7dd3fc);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradient-shift 3s ease infinite;
}

@keyframes gradient-shift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.glass-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Festive Elements */
.festive {
    position: absolute;
    font-size: 2rem;
    opacity: 0.5;
    animation: festive-float 12s ease-in-out infinite;
}

.festive-1 { top: 10%; left: 10%; animation-delay: 0s; font-size: 3rem; }
.festive-2 { top: 25%; right: 15%; animation-delay: 2s; font-size: 2.5rem; }
.festive-3 { bottom: 30%; left: 8%; animation-delay: 4s; font-size: 2rem; }
.festive-4 { bottom: 20%; right: 10%; animation-delay: 6s; font-size: 2.5rem; }
.festive-5 { top: 50%; left: 20%; animation-delay: 8s; font-size: 1.5rem; }
.festive-6 { top: 40%; right: 25%; animation-delay: 10s; font-size: 2rem; }

@keyframes festive-float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    25% { transform: translateY(-25px) rotate(10deg); }
    50% { transform: translateY(0) rotate(-5deg); }
    75% { transform: translateY(-12px) rotate(5deg); }
}

.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.5;
}

.orb-blue-1 {
    width: 600px;
    height: 600px;
    background: linear-gradient(135deg, #0ea5e9, #0284c7);
    top: -200px;
    right: -200px;
    animation: float-orb 20s ease-in-out infinite;
}

.orb-blue-2 {
    width: 500px;
    height: 500px;
    background: linear-gradient(135deg, #38bdf8, #0ea5e9);
    bottom: -150px;
    left: -150px;
    animation: float-orb 25s ease-in-out infinite reverse;
}

@keyframes float-orb {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(50px, 30px); }
}
</style>
