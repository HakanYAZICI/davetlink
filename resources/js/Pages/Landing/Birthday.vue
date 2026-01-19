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

const metaTitle = computed(() => props.seo?.seo_title || 'Doğum Günü Davetiyesi Oluştur - Davetlink');
const metaDescription = computed(() => props.seo?.seo_description || 'Eğlenceli ve renkli doğum günü davetiyeleri. Misafirlerinizi tek tıkla davet edin, LCV yanıtlarını takip edin.');
const metaKeywords = computed(() => props.seo?.seo_keywords || '');

const features = [
    { icon: '🎂', title: 'Eğlenceli Temalar', description: 'Çocuk, yetişkin ve tüm yaşlara uygun temalar' },
    { icon: '🎈', title: 'Balonlar & Konfeti', description: 'Animasyonlu şenlik efektleri' },
    { icon: '✅', title: 'LCV Takibi', description: 'Kimler geliyor anlık takip edin' },
    { icon: '📍', title: 'Konum Paylaşımı', description: 'Parti mekanını kolayca bulun' },
    { icon: '⏰', title: 'Geri Sayım', description: 'Partiye kalan süre göstergesi' },
    { icon: '💬', title: 'WhatsApp Paylaşım', description: 'Tek tıkla arkadaşlara gönderin' }
];

const ageGroups = [
    { emoji: '👶', title: 'Bebekler (1-3 yaş)', desc: 'Sevimli hayvanlar, balonlar ve pastel renkler', gradient: 'from-pink-400 to-rose-400' },
    { emoji: '🧒', title: 'Çocuklar (4-12 yaş)', desc: 'Süper kahramanlar, prensesler, unicornlar', gradient: 'from-purple-400 to-indigo-400' },
    { emoji: '🎉', title: 'Yetişkinler', desc: 'Şık, minimal ve modern tasarımlar', gradient: 'from-amber-400 to-orange-400' }
];
</script>

<template>
    <Head :title="metaTitle">
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>

    <PublicLayout>
        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-purple-950 via-fuchsia-900 to-purple-950">
            <!-- Confetti & Balloon Elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="party-element party-1">🎈</div>
                <div class="party-element party-2">🎂</div>
                <div class="party-element party-3">🎁</div>
                <div class="party-element party-4">🎉</div>
                <div class="party-element party-5">🧁</div>
                <div class="party-element party-6">🎊</div>
                <div class="party-element party-7">🎈</div>
                <div class="party-element party-8">✨</div>
            </div>

            <!-- Gradient Orbs -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="orb orb-purple-1"></div>
                <div class="orb orb-purple-2"></div>
            </div>
            
            <div class="relative z-10 text-center text-white px-4 max-w-5xl py-20">
                <div class="glass-card inline-flex items-center gap-2 px-5 py-2.5 rounded-full mb-8">
                    <span class="text-xl">🎉</span>
                    <span class="text-purple-200 font-medium">Eğlence Zamanı!</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold mb-8 tracking-tight leading-tight">
                    Eğlenceli <br />
                    <span class="gradient-text-party">Doğum Günü Davetiyeleri</span>
                </h1>
                
                <p class="text-xl md:text-2xl mb-12 text-white/70 max-w-2xl mx-auto leading-relaxed">
                    Çocuklar için rengarenk, yetişkinler için şık doğum günü davetiyeleri. 
                    <span class="text-white font-medium">Eğlenceyi davetiyeden başlatın!</span>
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('wizard.step1')" 
                          class="group px-10 py-5 bg-white text-purple-900 rounded-2xl font-bold text-lg shadow-2xl shadow-purple-500/30 hover:shadow-purple-500/50 transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-2">
                        <span>Ücretsiz Doğum Günü Davetiyesi Oluştur</span>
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
            <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-purple-950 to-transparent"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-purple-100 to-pink-100 text-purple-600 font-semibold text-sm mb-6">
                        Özellikler
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Doğum Günü Davetiyenizde Neler Var?</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Partiyi unutulmaz kılacak özellikler</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="(feature, index) in features" :key="index" 
                         class="group p-8 rounded-3xl bg-gradient-to-br from-purple-50 to-pink-50 border border-purple-100 hover:shadow-2xl hover:shadow-purple-100 transition-all duration-300 hover:-translate-y-2">
                        <div class="text-5xl mb-6 group-hover:scale-125 group-hover:rotate-12 transition-transform duration-300">{{ feature.icon }}</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ feature.title }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Age Groups Section -->
        <section class="py-32 bg-gradient-to-br from-purple-50 via-pink-50 to-purple-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-purple-100 text-purple-600 font-semibold text-sm mb-6">
                        Her Yaş İçin
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Her Yaş İçin Davetiye</h2>
                    <p class="text-gray-600 text-xl">Bebeklerden yetişkinlere, herkes için özel tasarımlar</p>
                </div>
                
                <div class="grid md:grid-cols-3 gap-8">
                    <div v-for="(group, index) in ageGroups" :key="index" 
                         class="group p-10 rounded-3xl bg-white text-center hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                        <div :class="`w-24 h-24 mx-auto rounded-3xl bg-gradient-to-br ${group.gradient} flex items-center justify-center mb-8 shadow-xl group-hover:scale-110 group-hover:rotate-6 transition-all duration-300`">
                            <span class="text-5xl">{{ group.emoji }}</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ group.title }}</h3>
                        <p class="text-gray-600 text-lg">{{ group.desc }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Party Preview Section -->
        <section class="py-32 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="relative">
                        <div class="aspect-square rounded-3xl overflow-hidden shadow-2xl">
                            <img src="/images/landing/birthday-hero.png" alt="Doğum Günü Davetiyesi" class="w-full h-full object-cover" />
                        </div>
                        <!-- Floating decorative elements -->
                        <div class="absolute -top-4 -left-4 w-20 h-20 bg-gradient-to-br from-pink-400 to-purple-500 rounded-2xl shadow-xl animate-bounce"></div>
                        <div class="absolute -bottom-4 -right-4 w-16 h-16 bg-gradient-to-br from-purple-400 to-pink-500 rounded-2xl shadow-xl party-spin"></div>
                        <div class="absolute top-1/2 -right-8 w-14 h-14 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl shadow-xl animate-pulse"></div>
                    </div>
                    
                    <div>
                        <span class="inline-block px-5 py-2 rounded-full bg-purple-100 text-purple-600 font-semibold text-sm mb-6">
                            Neden Dijital?
                        </span>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-8">Partinin Keyfini Çıkarın!</h2>
                        
                        <div class="space-y-6">
                            <div class="flex items-start gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg mb-1">Anında Paylaşım</h4>
                                    <p class="text-gray-600">WhatsApp ile tüm arkadaşlara saniyede ulaştırın</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg mb-1">Eğlenceli Tasarımlar</h4>
                                    <p class="text-gray-600">Animasyonlu ve rengarenk temalar</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-lg mb-1">Katılım Takibi</h4>
                                    <p class="text-gray-600">Kaç kişi gelecek anlık görün</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-32 bg-gradient-to-br from-purple-950 via-fuchsia-900 to-purple-950 relative overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="party-element party-1">🎈</div>
                <div class="party-element party-3">🎂</div>
                <div class="party-element party-5">🎁</div>
            </div>
            <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
                <div class="w-32 h-32 mx-auto mb-8 rounded-3xl overflow-hidden shadow-2xl">
                    <img src="/images/landing/birthday-hero.png" alt="Doğum Günü" class="w-full h-full object-cover" />
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Partiye Davet Edin!</h2>
                <p class="text-white/60 text-xl mb-10 max-w-2xl mx-auto">
                    Ücretsiz başlayın, birkaç dakika içinde eğlenceli davetiyeniz hazır.
                </p>
                <Link :href="route('wizard.step1')" class="inline-flex items-center gap-3 px-10 py-5 rounded-2xl bg-gradient-to-r from-pink-500 to-purple-500 text-white font-bold text-xl hover:from-pink-600 hover:to-purple-600 hover:scale-105 transition-all shadow-2xl shadow-purple-500/30">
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
.gradient-text-party {
    background: linear-gradient(135deg, #f472b6, #a855f7, #f472b6);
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

/* Party Elements */
.party-element {
    position: absolute;
    font-size: 2rem;
    opacity: 0.5;
    animation: party-float 10s ease-in-out infinite;
}

.party-1 { top: 10%; left: 5%; animation-delay: 0s; font-size: 3rem; }
.party-2 { top: 20%; right: 10%; animation-delay: 1s; font-size: 2.5rem; }
.party-3 { bottom: 30%; left: 15%; animation-delay: 2s; font-size: 2rem; }
.party-4 { bottom: 20%; right: 5%; animation-delay: 3s; font-size: 3rem; }
.party-5 { top: 50%; left: 8%; animation-delay: 4s; font-size: 1.5rem; }
.party-6 { top: 40%; right: 15%; animation-delay: 5s; font-size: 2rem; }
.party-7 { bottom: 40%; right: 20%; animation-delay: 6s; font-size: 2.5rem; }
.party-8 { top: 30%; left: 20%; animation-delay: 7s; font-size: 1.5rem; }

@keyframes party-float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    25% { transform: translateY(-40px) rotate(15deg); }
    50% { transform: translateY(0) rotate(-10deg); }
    75% { transform: translateY(-20px) rotate(10deg); }
}

.party-spin {
    animation: spin 3s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.5;
}

.orb-purple-1 {
    width: 600px;
    height: 600px;
    background: linear-gradient(135deg, #a855f7, #ec4899);
    top: -200px;
    right: -200px;
    animation: float-orb 20s ease-in-out infinite;
}

.orb-purple-2 {
    width: 500px;
    height: 500px;
    background: linear-gradient(135deg, #c084fc, #f472b6);
    bottom: -150px;
    left: -150px;
    animation: float-orb 25s ease-in-out infinite reverse;
}

@keyframes float-orb {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(50px, 30px); }
}
</style>
