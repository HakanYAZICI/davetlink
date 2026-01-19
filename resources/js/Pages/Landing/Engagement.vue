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

const metaTitle = computed(() => props.seo?.seo_title || 'Nişan Davetiyesi Oluştur - Davetlink');
const metaDescription = computed(() => props.seo?.seo_description || 'Nişan gününüz için kişiselleştirilebilir dijital davetiyeler. QR kod, konum, LCV takibi ve paylaşım seçenekleri.');
const metaKeywords = computed(() => props.seo?.seo_keywords || '');

const features = [
    { icon: '💍', title: 'Romantik Tasarımlar', description: 'Nişan için özel hazırlanmış şık temalar' },
    { icon: '✅', title: 'LCV Takibi', description: 'Katılım durumunu anlık takip edin' },
    { icon: '📍', title: 'Konum Paylaşımı', description: 'Google Maps ile yol tarifi' },
    { icon: '📸', title: 'Fotoğraf Ekleme', description: 'Çift fotoğraflarınızı ekleyin' },
    { icon: '⏰', title: 'Geri Sayım', description: 'Nişana kalan süre göstergesi' },
    { icon: '💬', title: 'WhatsApp Paylaşım', description: 'Tek tıkla paylaşım' }
];

const testimonials = [
    { name: 'Elif & Can', text: 'Nişanımız için Davetlink ile çok güzel bir davetiye hazırladık. Ailemiz de dijital davetiyeyi çok beğendi!', avatar: 'E' },
    { name: 'Derya & Mert', text: 'QR kodlu davetiye çok pratik oldu. Herkes tek tıkla tüm bilgilere ulaştı.', avatar: 'D' },
    { name: 'İrem & Kaan', text: 'Geri sayım özelliği çok hoşumuza gitti. Misafirlerimiz de heyecanı paylaştı!', avatar: 'İ' }
];

const benefits = [
    { title: 'Hızlı Oluşturma', desc: 'Dakikalar içinde profesyonel görünümlü davetiye' },
    { title: 'Kolay Paylaşım', desc: 'WhatsApp, SMS veya e-posta ile anında gönderin' },
    { title: 'Anlık Takip', desc: 'Kimler geliyor, kimler gelemiyor hemen görün' },
    { title: 'Özel Tasarım', desc: 'Size özel fotoğraf ve bilgilerle kişiselleştirin' }
];
</script>

<template>
    <Head :title="metaTitle">
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>

    <PublicLayout>
        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-amber-950 via-orange-900 to-amber-950">
            <!-- Sparkle Elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="sparkle sparkle-1">✨</div>
                <div class="sparkle sparkle-2">💎</div>
                <div class="sparkle sparkle-3">✨</div>
                <div class="sparkle sparkle-4">💫</div>
                <div class="sparkle sparkle-5">✨</div>
                <div class="sparkle sparkle-6">💎</div>
            </div>

            <!-- Gradient Orbs -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="orb orb-amber-1"></div>
                <div class="orb orb-amber-2"></div>
            </div>
            
            <div class="relative z-10 text-center text-white px-4 max-w-5xl py-20">
                <div class="glass-card inline-flex items-center gap-2 px-5 py-2.5 rounded-full mb-8">
                    <span class="text-xl">💍</span>
                    <span class="text-amber-200 font-medium">Mutluluğa İlk Adım</span>
                </div>
                
                <h1 class="text-5xl md:text-7xl font-bold mb-8 tracking-tight leading-tight">
                    En Özel <br />
                    <span class="gradient-text-amber">Nişan Davetiyeleri</span>
                </h1>
                
                <p class="text-xl md:text-2xl mb-12 text-white/70 max-w-2xl mx-auto leading-relaxed">
                    Mutluluğa atılan ilk adımda yanınızdayız. 
                    <span class="text-white font-medium">Modern ve şık nişan davetiyenizi hemen oluşturun.</span>
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('wizard.step1')" 
                          class="group px-10 py-5 bg-white text-amber-900 rounded-2xl font-bold text-lg shadow-2xl shadow-amber-500/30 hover:shadow-amber-500/50 transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-2">
                        <span>Ücretsiz Nişan Davetiyesi Oluştur</span>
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
            <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-amber-950 to-transparent"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-amber-100 to-orange-100 text-amber-600 font-semibold text-sm mb-6">
                        Özellikler
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Nişan Davetiyenizde Neler Var?</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Nişanınızı özel kılacak tüm özellikler</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="(feature, index) in features" :key="index" 
                         class="group p-8 rounded-3xl bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-100 hover:shadow-2xl hover:shadow-amber-100 transition-all duration-300 hover:-translate-y-2">
                        <div class="text-5xl mb-6 group-hover:scale-125 transition-transform duration-300">{{ feature.icon }}</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ feature.title }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="py-32 bg-gradient-to-br from-amber-50 via-orange-50 to-amber-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="relative order-2 lg:order-1">
                        <div class="aspect-square rounded-3xl overflow-hidden shadow-2xl">
                            <img src="/images/landing/engagement-hero.png" alt="Nişan Davetiyesi" class="w-full h-full object-cover" />
                        </div>
                        <!-- Floating decorative elements -->
                        <div class="absolute -top-4 -left-4 w-20 h-20 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl shadow-xl animate-bounce"></div>
                        <div class="absolute -bottom-4 -right-4 w-16 h-16 bg-gradient-to-br from-orange-400 to-amber-500 rounded-2xl shadow-xl animate-pulse"></div>
                    </div>
                    
                    <div class="order-1 lg:order-2">
                        <span class="inline-block px-5 py-2 rounded-full bg-amber-100 text-amber-600 font-semibold text-sm mb-6">
                            Avantajlar
                        </span>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-8">Neden Dijital Nişan Davetiyesi?</h2>
                        
                        <div class="space-y-6">
                            <div v-for="(benefit, index) in benefits" :key="index" class="flex items-start gap-4 group">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform">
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

        <!-- Testimonials Section -->
        <section class="py-32 bg-gradient-to-br from-amber-950 via-orange-900 to-amber-950 relative overflow-hidden">
            <div class="absolute inset-0 overflow-hidden opacity-30">
                <div class="orb orb-amber-1"></div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="glass-card inline-block px-5 py-2 rounded-full text-amber-200 font-semibold text-sm mb-6">
                        Mutlu Çiftler
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Nişanlılardan</h2>
                    <p class="text-white/60 text-xl">Nişanlarında bizi tercih edenler ne diyor?</p>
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
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white font-bold text-xl">
                                {{ testimonial.avatar }}
                            </div>
                            <div class="font-semibold text-white text-lg">{{ testimonial.name }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Browse Themes Section -->
        <section class="py-32 bg-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-amber-100 to-orange-100 text-amber-600 font-semibold text-sm mb-6">
                        Temaları Keşfedin
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Nişan Davetiyesi Temaları</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Klasik, modern, romantik ve daha fazla! 15 farklı tema arasından size en uygun olanı seçin.</p>
                </div>

                <div class="max-w-4xl mx-auto">
                    <Link href="/online-nisan-ve-dugun-davetiyeleri" 
                          class="group relative block rounded-3xl overflow-hidden bg-gradient-to-br from-amber-50 via-orange-50 to-amber-50 p-12 border-2 border-amber-100 hover:border-amber-300 transition-all duration-300 hover:shadow-2xl hover:shadow-amber-100 hover:-translate-y-2">
                        <div class="flex flex-col md:flex-row items-center gap-8">
                            <div class="flex-1 text-center md:text-left">
                                <h3 class="text-3xl font-bold text-gray-900 mb-4 group-hover:text-amber-600 transition-colors">
                                    Tüm Düğün ve Nişan Temalarını İnceleyin
                                </h3>
                                <p class="text-gray-600 text-lg mb-6">
                                    Saray Rüyası, Bahar Esintisi, Kristal Zarafet ve daha fazla profesyonel tasarım sizi bekliyor.
                                </p>
                                <div class="inline-flex items-center gap-2 text-amber-600 font-bold text-lg">
                                    <span>15 Temayı Görüntüle</span>
                                    <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center shadow-xl group-hover:scale-110 group-hover:rotate-6 transition-all">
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

        <section class="py-32 bg-gradient-to-br from-amber-950 via-orange-900 to-amber-950 relative overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="sparkle sparkle-1">✨</div>
                <div class="sparkle sparkle-3">💎</div>
            </div>
            <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
                <div class="w-32 h-32 mx-auto mb-8 rounded-3xl overflow-hidden shadow-2xl">
                    <img src="/images/landing/engagement-hero.png" alt="Nişan" class="w-full h-full object-cover" />
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Nişan Davetiyenizi Oluşturmaya Hazır mısınız?</h2>
                <p class="text-white/60 text-xl mb-10 max-w-2xl mx-auto">
                    Ücretsiz başlayın, premium özelliklere her zaman yükseltebilirsiniz.
                </p>
                <Link :href="route('wizard.step1')" class="inline-flex items-center gap-3 px-10 py-5 rounded-2xl bg-white text-amber-900 font-bold text-xl hover:bg-gray-100 hover:scale-105 transition-all shadow-2xl shadow-amber-500/30">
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
.gradient-text-amber {
    background: linear-gradient(135deg, #fcd34d, #f59e0b, #fcd34d);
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

/* Sparkle Elements */
.sparkle {
    position: absolute;
    font-size: 2rem;
    opacity: 0.5;
    animation: sparkle-float 12s ease-in-out infinite;
}

.sparkle-1 { top: 15%; left: 15%; animation-delay: 0s; font-size: 2.5rem; }
.sparkle-2 { top: 25%; right: 20%; animation-delay: 2s; font-size: 3rem; }
.sparkle-3 { bottom: 35%; left: 10%; animation-delay: 4s; font-size: 2rem; }
.sparkle-4 { bottom: 25%; right: 15%; animation-delay: 6s; font-size: 2.5rem; }
.sparkle-5 { top: 55%; left: 25%; animation-delay: 8s; font-size: 1.5rem; }
.sparkle-6 { top: 45%; right: 30%; animation-delay: 10s; font-size: 2rem; }

@keyframes sparkle-float {
    0%, 100% { transform: translateY(0) scale(1); opacity: 0.5; }
    25% { transform: translateY(-20px) scale(1.2); opacity: 0.8; }
    50% { transform: translateY(0) scale(1); opacity: 0.5; }
    75% { transform: translateY(-10px) scale(1.1); opacity: 0.7; }
}

.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.5;
}

.orb-amber-1 {
    width: 600px;
    height: 600px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    top: -200px;
    right: -200px;
    animation: float-orb 20s ease-in-out infinite;
}

.orb-amber-2 {
    width: 500px;
    height: 500px;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    bottom: -150px;
    left: -150px;
    animation: float-orb 25s ease-in-out infinite reverse;
}

@keyframes float-orb {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(50px, 30px); }
}
</style>
