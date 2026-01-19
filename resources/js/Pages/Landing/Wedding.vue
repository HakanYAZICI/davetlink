<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    seo: {
        type: Object,
        default: () => ({}),
    },
    themes: {
        type: Array,
        default: () => [],
    },
});

const metaTitle = computed(() => props.seo?.seo_title || 'Düğün Davetiyesi Oluştur - Davetlink');
const metaDescription = computed(() => props.seo?.seo_description || 'Dakikalar içinde modern, mobil uyumlu ve QR kodlu düğün davetiyesi oluşturun. LCV takibi, fotoğraf albümü ve onlarca tema.');
const metaKeywords = computed(() => props.seo?.seo_keywords || '');

const features = [
    { icon: '💍', title: 'Romantik Tasarımlar', description: 'Klasikten moderne, bohemden vintage\'e onlarca düğün teması' },
    { icon: '✅', title: 'LCV Takibi', description: 'Misafirlerinizin katılım durumunu anlık takip edin' },
    { icon: '📸', title: 'Düğün Albümü', description: 'Misafirlerinizin çektiği fotoğraflar tek yerde' },
    { icon: '📍', title: 'Konum & Yol Tarifi', description: 'Google Maps entegrasyonu ile kolay ulaşım' },
    { icon: '⏰', title: 'Geri Sayım', description: 'Büyük güne kalan süre göstergesi' },
    { icon: '💐', title: 'Çiçek Siparişi', description: 'Misafirleriniz size çiçek gönderebilir' }
];

const testimonials = [
    { name: 'Zeynep & Emre', text: 'Düğünümüz için Davetlink kullandık, misafirlerimiz çok beğendi! LCV takibi sayesinde organizasyonu çok kolay planladık.', avatar: 'Z' },
    { name: 'Selin & Burak', text: 'Fotoğraf albümü özelliği harika! Düğün günü misafirlerimizin çektiği tüm fotoğraflar tek yerde toplandı.', avatar: 'S' },
    { name: 'Ayşe & Mehmet', text: 'QR kodlu davetiye çok pratik oldu. Misafirlerimiz tek tıkla tüm bilgilere ulaştı.', avatar: 'A' }
];



const benefits = [
    { title: 'Anlık LCV Takibi', desc: 'Kimler geliyor, kimler gelemiyor anlık olarak görün.' },
    { title: 'Maliyet Tasarrufu', desc: 'Baskı ve dağıtım maliyetlerinden tasarruf edin.' },
    { title: 'Kolay Paylaşım', desc: 'WhatsApp, SMS veya QR kod ile saniyede paylaşın.' },
    { title: 'Düğün Fotoğrafları', desc: 'Misafirleriniz fotoğraf yüklesin, anılar kaybolmasın.' }
];
</script>

<template>
    <Head :title="metaTitle">
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>

    <PublicLayout>
        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-rose-950 via-pink-900 to-rose-950">
            <!-- Floating Hearts -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="heart heart-1">💕</div>
                <div class="heart heart-2">💖</div>
                <div class="heart heart-3">💗</div>
                <div class="heart heart-4">💝</div>
                <div class="heart heart-5">💕</div>
                <div class="heart heart-6">💖</div>
            </div>

            <!-- Gradient Orbs -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="orb orb-rose-1"></div>
                <div class="orb orb-rose-2"></div>
            </div>
            
            <div class="relative z-10 text-center text-white px-4 max-w-5xl py-20">
                <div class="glass-card inline-flex items-center gap-2 px-5 py-2.5 rounded-full mb-8">
                    <span class="text-xl">💍</span>
                    <span class="text-rose-200 font-medium">2.000+ çift bizi tercih etti</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold mb-8 tracking-tight leading-tight">
                    Hayalinizdeki <br />
                    <span class="gradient-text-rose">Düğün Davetiyesi</span>
                </h1>
                
                <p class="text-xl md:text-2xl mb-12 text-white/70 max-w-2xl mx-auto leading-relaxed">
                    Dakikalar içinde modern, şık ve mobil uyumlu düğün davetiyenizi oluşturun. 
                    <span class="text-white font-medium">Misafirlerinizi etkileyin, LCV'leri takip edin.</span>
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('wizard.step1')" 
                          class="group px-10 py-5 bg-white text-rose-900 rounded-2xl font-bold text-lg shadow-2xl shadow-rose-500/30 hover:shadow-rose-500/50 transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-2">
                        <span>Ücretsiz Düğün Davetiyesi Oluştur</span>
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
            <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-rose-950 to-transparent"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-rose-100 to-pink-100 text-rose-600 font-semibold text-sm mb-6">
                        Özellikler
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Düğün Davetiyenizde Neler Var?</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Özel gününüzü mükemmel kılacak tüm özellikler</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="(feature, index) in features" :key="index" 
                         class="group p-8 rounded-3xl bg-gradient-to-br from-rose-50 to-pink-50 border border-rose-100 hover:shadow-2xl hover:shadow-rose-100 transition-all duration-300 hover:-translate-y-2">
                        <div class="text-5xl mb-6 group-hover:scale-125 transition-transform duration-300">{{ feature.icon }}</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ feature.title }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Us Section -->
        <section class="py-32 bg-gradient-to-br from-rose-50 via-pink-50 to-rose-50 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <span class="inline-block px-5 py-2 rounded-full bg-rose-100 text-rose-600 font-semibold text-sm mb-6">
                            Neden Davetlink?
                        </span>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-8">Basılı Davetiyenin Ötesinde</h2>
                        
                        <div class="space-y-6">
                            <div v-for="(benefit, index) in benefits" :key="index" class="flex items-start gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform">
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
                            <img src="/images/landing/wedding-hero.png" alt="Düğün Davetiyesi" class="w-full h-full object-cover" />
                        </div>
                        <!-- Floating decorative elements -->
                        <div class="absolute -top-4 -right-4 w-20 h-20 bg-gradient-to-br from-rose-400 to-pink-500 rounded-2xl shadow-xl animate-bounce glass-float"></div>
                        <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-gradient-to-br from-pink-400 to-rose-500 rounded-2xl shadow-xl animate-pulse glass-float"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-32 bg-gradient-to-br from-rose-950 via-pink-900 to-rose-950 relative overflow-hidden">
            <div class="absolute inset-0 overflow-hidden opacity-30">
                <div class="orb orb-rose-1"></div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="glass-card inline-block px-5 py-2 rounded-full text-rose-200 font-semibold text-sm mb-6">
                        Mutlu Çiftler
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Mutlu Çiftlerimiz</h2>
                    <p class="text-white/60 text-xl">Düğünlerinde bizi tercih edenler ne diyor?</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div v-for="(testimonial, index) in testimonials" :key="index" 
                         class="glass-card p-8 rounded-3xl hover:scale-105 transition-all duration-300">
                        <div class="flex gap-1 mb-6">
                            <svg v-for="star in 5" :key="star" class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>
                        <p class="text-white/80 mb-8 leading-relaxed text-lg">"{{ testimonial.text }}"</p>
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-rose-400 to-pink-500 flex items-center justify-center text-white font-bold text-xl">
                                {{ testimonial.avatar }}
                            </div>
                            <div class="font-semibold text-white text-lg">{{ testimonial.name }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Themes Showcase Section -->
        <section class="py-32 bg-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-rose-100 to-pink-100 text-rose-600 font-semibold text-sm mb-6">
                        Temaları Keşfedin
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Düğün Davetiyesi Temaları</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Klasik, modern, romantik ve daha fazla! Size en uygun temayı seçin.</p>
                </div>

                <div v-if="themes.length > 0" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    <div v-for="theme in themes" :key="theme.id" 
                         class="group relative rounded-3xl overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100 border border-gray-200 hover:border-rose-300 transition-all duration-300 hover:shadow-2xl hover:shadow-rose-100 hover:-translate-y-2">
                        <div class="aspect-[4/5] bg-gradient-to-br from-rose-100 via-pink-50 to-rose-50 flex items-center justify-center">
                            <div class="text-6xl">{{ theme.is_premium ? '⭐' : '🎨' }}</div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-3">
                                <h3 class="text-xl font-bold text-gray-900 group-hover:text-rose-600 transition-colors">{{ theme.name }}</h3>
                                <span v-if="!theme.is_premium" class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">ÜCRETSİZ</span>
                                <span v-else class="px-3 py-1 rounded-full bg-gradient-to-r from-rose-500 to-pink-500 text-white text-xs font-bold">PREMİUM</span>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">{{ theme.description }}</p>
                            <div class="text-xs text-gray-500 mb-2">{{ theme.category?.name }}</div>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <Link href="/online-nisan-ve-dugun-davetiyeleri" 
                          class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-gradient-to-r from-rose-500 to-pink-500 text-white font-bold text-lg shadow-xl shadow-rose-200 hover:shadow-2xl hover:shadow-rose-300 transition-all hover:scale-105">
                        <span>Tüm 15 Temayı Görüntüle</span>
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>
        </section>



        <!-- CTA Section -->
        <section class="py-32 bg-gradient-to-br from-rose-950 via-pink-900 to-rose-950 relative overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="heart heart-1">💕</div>
                <div class="heart heart-3">💖</div>
            </div>
            <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
                <div class="w-32 h-32 mx-auto mb-8 rounded-3xl overflow-hidden shadow-2xl">
                    <img src="/images/landing/wedding-hero.png" alt="Düğün" class="w-full h-full object-cover" />
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Haydi Başlayalım!</h2>
                <p class="text-white/60 text-xl mb-10 max-w-2xl mx-auto">
                    Kredi kartı gerekmez. Ücretsiz planla anında başlayın ve hayalinizdeki düğün davetiyesini oluşturun.
                </p>
                <Link :href="route('wizard.step1')" class="inline-flex items-center gap-3 px-10 py-5 rounded-2xl bg-white text-rose-900 font-bold text-xl hover:bg-gray-100 hover:scale-105 transition-all shadow-2xl shadow-rose-500/30">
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
.gradient-text-rose {
    background: linear-gradient(135deg, #fda4af, #f472b6, #fda4af);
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

/* Floating Hearts */
.heart {
    position: absolute;
    font-size: 2rem;
    opacity: 0.4;
    animation: float-heart 15s ease-in-out infinite;
}

.heart-1 { top: 10%; left: 10%; animation-delay: 0s; font-size: 3rem; }
.heart-2 { top: 20%; right: 15%; animation-delay: 2s; font-size: 2.5rem; }
.heart-3 { bottom: 30%; left: 5%; animation-delay: 4s; font-size: 2rem; }
.heart-4 { bottom: 20%; right: 10%; animation-delay: 6s; font-size: 3rem; }
.heart-5 { top: 50%; left: 20%; animation-delay: 8s; font-size: 1.5rem; }
.heart-6 { top: 40%; right: 25%; animation-delay: 10s; font-size: 2rem; }

@keyframes float-heart {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    25% { transform: translateY(-30px) rotate(10deg); }
    50% { transform: translateY(0) rotate(-5deg); }
    75% { transform: translateY(-15px) rotate(5deg); }
}

.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.5;
}

.orb-rose-1 {
    width: 600px;
    height: 600px;
    background: linear-gradient(135deg, #f472b6, #ec4899);
    top: -200px;
    right: -200px;
    animation: float-orb 20s ease-in-out infinite;
}

.orb-rose-2 {
    width: 500px;
    height: 500px;
    background: linear-gradient(135deg, #fb7185, #f472b6);
    bottom: -150px;
    left: -150px;
    animation: float-orb 25s ease-in-out infinite reverse;
}

@keyframes float-orb {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(50px, 30px); }
}
</style>
