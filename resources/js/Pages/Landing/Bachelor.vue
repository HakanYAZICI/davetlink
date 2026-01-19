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

const metaTitle = computed(() => props.seo?.seo_title || 'Bekarlığa Veda Partisi Davetiyesi Oluştur - Davetlink');
const metaDescription = computed(() => props.seo?.seo_description || 'Parti havasını yansıtan dijital davetiyeler. Neon, tropik ve şık temalarla QR kodlu paylaşım ve katılım takibi.');
const metaKeywords = computed(() => props.seo?.seo_keywords || '');

const features = [
    { icon: '🍾', title: 'Parti Temaları', description: 'Enerjik ve modern bekarlığa veda tasarımları' },
    { icon: '📍', title: 'Parti Konumu', description: 'Mekana kolay ulaşım için harita' },
    { icon: '💬', title: 'Grup Sohbeti', description: 'WhatsApp grubu bağlantısı' },
    { icon: '📸', title: 'Parti Albümü', description: 'En çılgın anılar için ortak albüm' },
    { icon: '🎵', title: 'Playlist', description: 'Parti müzik listesi önerileri' },
    { icon: '🍸', title: 'İçecek Menüsü', description: 'Menü ve detayları paylaşın' }
];

const testimonials = [
    { name: 'Can & Arkadaşları', text: 'Bekarlığa veda partimiz için süper bir davetiye oldu. Herkes bayıldı!', avatar: 'C' },
    { name: 'Zeynep', text: 'Kızlarla yapacağımız parti için kullandık. Tasarımlar çok modern.', avatar: 'Z' },
    { name: 'Burak', text: 'Organizasyon detaylarını paylaşmak için harika bir yol.', avatar: 'B' }
];

const benefits = [
    { title: 'Modern Tasarım', desc: 'Partinizin enerjisini yansıtan görseller' },
    { title: 'Hızlı Kurulum', desc: 'Dakikalar içinde partiye hazır' },
    { title: 'Mobil Uyumlu', desc: 'Telefondan kolay erişim' },
    { title: 'Ücretsiz', desc: 'Hemen oluşturup paylaşın' }
];
</script>

<template>
    <Head :title="metaTitle">
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>

    <PublicLayout>
        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-purple-950 via-violet-900 to-purple-950">
            <!-- Decorative Elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="motif motif-1">🍾</div>
                <div class="motif motif-2">🥂</div>
                <div class="motif motif-3">🎵</div>
                <div class="motif motif-4">💃</div>
                <div class="motif motif-5">🕺</div>
            </div>

            <!-- Gradient Orbs -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="orb orb-purple-1"></div>
                <div class="orb orb-purple-2"></div>
            </div>
            
            <div class="relative z-10 text-center text-white px-4 max-w-5xl py-20">
                <div class="glass-card inline-flex items-center gap-2 px-5 py-2.5 rounded-full mb-8">
                    <span class="text-xl">🍾</span>
                    <span class="text-purple-200 font-medium">Parti Zamanı!</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold mb-8 tracking-tight leading-tight">
                    Unutulmaz <br />
                    <span class="gradient-text-purple">Bekarlığa Veda</span>
                </h1>
                
                <p class="text-xl md:text-2xl mb-12 text-white/70 max-w-2xl mx-auto leading-relaxed">
                    Son bekar günlerinizi efsane bir partiyle kutlayın.
                    <span class="text-white font-medium">Arkadaşlarınızı tarz sahibi bir dijital davetiyeyle çağırın.</span>
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('wizard.step1')" 
                          class="group px-10 py-5 bg-white text-purple-900 rounded-2xl font-bold text-lg shadow-2xl shadow-purple-500/30 hover:shadow-purple-500/50 transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-2">
                        <span>Parti Davetiyesi Oluştur</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                    <a href="#ozellikler" class="px-10 py-5 glass-card hover:bg-white/20 text-white rounded-2xl font-semibold text-lg transition-all">
                        Örnekleri İncele
                    </a>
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
        <section id="ozellikler" class="py-32 bg-white relative">
            <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-purple-950 to-transparent"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-purple-100 to-violet-100 text-purple-600 font-semibold text-sm mb-6">
                        Özellikler
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Parti Paketi</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Eğlenceyi katlayacak özellikler</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="(feature, index) in features" :key="index" 
                         class="group p-8 rounded-3xl bg-gradient-to-br from-purple-50 to-violet-50 border border-purple-100 hover:shadow-2xl hover:shadow-purple-100 transition-all duration-300 hover:-translate-y-2">
                        <div class="text-5xl mb-6 group-hover:scale-125 transition-transform duration-300">{{ feature.icon }}</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ feature.title }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="py-32 bg-gradient-to-br from-purple-50 via-violet-50 to-purple-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="relative order-2 lg:order-1">
                        <div class="aspect-square rounded-3xl overflow-hidden shadow-2xl bg-purple-100 flex items-center justify-center text-purple-300 font-bold text-3xl">
                             <!-- Placeholder for Bachelor Image -->
                             <span>PARTİ MODU</span>
                        </div>
                        <!-- Floating decorative elements -->
                        <div class="absolute -top-4 -left-4 w-20 h-20 bg-gradient-to-br from-purple-400 to-violet-500 rounded-2xl shadow-xl animate-bounce"></div>
                    </div>
                    
                    <div class="order-1 lg:order-2">
                        <span class="inline-block px-5 py-2 rounded-full bg-purple-100 text-purple-600 font-semibold text-sm mb-6">
                            Avantajlar
                        </span>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-8">Neden Dijital Parti Davetiyesi?</h2>
                        
                        <div class="space-y-6">
                            <div v-for="(benefit, index) in benefits" :key="index" class="flex items-start gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-500 to-violet-600 flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform">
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
                </div>
            </div>
        </section>

        <!-- Browse Themes Section -->
        <section class="py-32 bg-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-purple-100 to-violet-100 text-purple-600 font-semibold text-sm mb-6">
                        Temaları Keşfedin
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Parti Temaları</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Kına gecesi ve bekarlığa veda partileriniz için 12 farklı eğlenceli tema!</p>
                </div>

                <div class="max-w-4xl mx-auto">
                    <Link href="/online-bekarliga-veda-ve-kina-gecesi-davetiyeleri" 
                          class="group relative block rounded-3xl overflow-hidden bg-gradient-to-br from-purple-50 via-violet-50 to-purple-50 p-12 border-2 border-purple-100 hover:border-purple-300 transition-all duration-300 hover:shadow-2xl hover:shadow-purple-100 hover:-translate-y-2">
                        <div class="flex flex-col md:flex-row items-center gap-8">
                            <div class="flex-1 text-center md:text-left">
                                <h3 class="text-3xl font-bold text-gray-900 mb-4 group-hover:text-purple-600 transition-colors">
                                    Tüm Kına ve Bekarlığa Veda Temalarını İnceleyin
                                </h3>
                                <p class="text-gray-600 text-lg mb-6">
                                    Neon Party, Chic Bekarlığa Veda, Tropical Beach ve daha fazla parti teması sizi bekliyor.
                                </p>
                                <div class="inline-flex items-center gap-2 text-purple-600 font-bold text-lg">
                                    <span>12 Temayı Görüntüle</span>
                                    <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-purple-500 to-violet-500 flex items-center justify-center shadow-xl group-hover:scale-110 group-hover:rotate-6 transition-all">
                                    <svg class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </Link>
                </div>
            </div>
        </section>

        <!-- CTA Section -->

        <section class="py-32 bg-gradient-to-br from-purple-950 via-violet-900 to-purple-950 relative overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="motif motif-1">🥂</div>
            </div>
            <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Partiyi Başlatın!</h2>
                <p class="text-white/60 text-xl mb-10 max-w-2xl mx-auto">
                    Arkadaş grubunuza özel davetiyenizi hemen oluşturun.
                </p>
                <Link :href="route('wizard.step1')" class="inline-flex items-center gap-3 px-10 py-5 rounded-2xl bg-white text-purple-900 font-bold text-xl hover:bg-gray-100 hover:scale-105 transition-all shadow-2xl shadow-purple-500/30">
                    <span>Parti Başlasın</span>
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </Link>
            </div>
        </section>
    </PublicLayout>
</template>

<style scoped>
.gradient-text-purple {
    background: linear-gradient(135deg, #e9d5ff, #c084fc, #e9d5ff);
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

/* Decorative Elements */
.motif {
    position: absolute;
    font-size: 2rem;
    opacity: 0.3;
    animation: float 15s ease-in-out infinite;
}

.motif-1 { top: 10%; left: 10%; animation-delay: 0s; font-size: 3rem; }
.motif-2 { top: 20%; right: 15%; animation-delay: 2s; font-size: 2.5rem; }
.motif-3 { bottom: 30%; left: 5%; animation-delay: 4s; font-size: 2rem; }
.motif-4 { bottom: 20%; right: 10%; animation-delay: 6s; font-size: 3rem; }
.motif-5 { top: 50%; left: 50%; animation-delay: 8s; font-size: 1.5rem; }

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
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
    background: linear-gradient(135deg, #9333ea, #7e22ce);
    top: -200px;
    right: -200px;
    animation: float-orb 20s ease-in-out infinite;
}

.orb-purple-2 {
    width: 500px;
    height: 500px;
    background: linear-gradient(135deg, #a855f7, #9333ea);
    bottom: -150px;
    left: -150px;
    animation: float-orb 25s ease-in-out infinite reverse;
}

@keyframes float-orb {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(50px, 30px); }
}
</style>
