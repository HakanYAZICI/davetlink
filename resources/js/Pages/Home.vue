<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    canLogin: { type: Boolean },
    canRegister: { type: Boolean },
    packages: { type: Array, default: () => [] }
});

const openFaq = ref(null);
const toggleFaq = (index) => {
    openFaq.value = openFaq.value === index ? null : index;
};

// Animated counters
const stats = ref([
    { value: 0, target: 2000, suffix: '+', label: 'Mutlu Çift' },
    { value: 0, target: 15000, suffix: '+', label: 'Gönderilen Davetiye' },
    { value: 0, target: 98, suffix: '%', label: 'Müşteri Memnuniyeti' },
    { value: 0, target: 7, suffix: '/24', label: 'Destek' }
]);

onMounted(() => {
    stats.value.forEach((stat, index) => {
        const duration = 2000;
        const steps = 60;
        const increment = stat.target / steps;
        let current = 0;
        const timer = setInterval(() => {
            current += increment;
            if (current >= stat.target) {
                stats.value[index].value = stat.target;
                clearInterval(timer);
            } else {
                stats.value[index].value = Math.floor(current);
            }
        }, duration / steps);
    });
});

const faqs = [
    { question: 'Hangi paketi seçmeliyim?', answer: 'Tek bir etkinlik için "Temel" paket idealdir. Sınırsız davetli, özel subdomain ve gelişmiş özellikler isterseniz "Premium" paketi öneririz. Tamamen size özel bir tasarım ve .com domain isterseniz "Özel Tasarım" paketini seçebilirsiniz.' },
    { question: 'Ödeme iadesi var mı?', answer: 'Evet! Temel ve Premium paketlerde memnun kalmazsanız 7 gün içinde koşulsuz iade talep edebilirsiniz. Özel Tasarım paketinde kişiye özel çalışma yapıldığı için iade mümkün değildir.' },
    { question: 'Davetiyem ne kadar süre yayında kalacak?', answer: 'Davetiyeniz etkinlik tarihinden itibaren 3 ay boyunca yayında kalır. Bu sürede fotoğraf albümü ve anı defterine erişebilirsiniz.' },
    { question: 'Sonradan paket yükseltebilir miyim?', answer: 'Evet, dilediğiniz zaman panelinizden paketinizi yükseltebilirsiniz. Aradaki fiyat farkını ödeyerek Premium özelliklere anında sahip olabilirsiniz.' },
    { question: 'Özel domain nedir?', answer: 'Premium pakette "isimler.davetlink.tr" şeklinde özel subdomain alırsınız. Özel Tasarım paketinde ise "isimler.com" gibi tamamen size ait bir domain hediye edilir.' }
];

const testimonials = [
    { name: 'Zeynep & Emre', date: 'Kasım 2024', rating: 5, text: 'Düğünümüz için Davetlink kullandık, misafirlerimiz çok beğendi! LCV takibi sayesinde organizasyonu çok kolay planladık.', avatar: 'Z' },
    { name: 'Elif & Can', date: 'Ekim 2024', rating: 5, text: 'Dijital davetiye fikri önce tuhaf gelmişti ama sonuç muhteşemdi. Hem tasarruf ettik hem çevre dostu olduk!', avatar: 'E' },
    { name: 'Selin & Burak', date: 'Eylül 2024', rating: 5, text: 'Fotoğraf albümü özelliği harika! Düğün günü misafirlerimizin çektiği tüm fotoğraflar tek yerde toplandı.', avatar: 'S' }
];

const features = [
    { icon: 'qr', title: 'QR Kod ile Hızlı Erişim', description: 'Davetiyelerinize özel QR kodlar oluşturun, misafirleriniz tek tıkla tüm detaylara ulaşsın.', color: 'rose' },
    { icon: 'lcv', title: 'Akıllı LCV Yönetimi', description: 'Katılım durumlarını anlık takip edin, kişi sayılarını raporlayın ve organizasyonunuzu planlayın.', color: 'orange' },
    { icon: 'album', title: 'Anı Albümü', description: 'Misafirleriniz düğün esnasında çektikleri fotoğrafları yüklesin, ölümsüz bir albüm oluşsun.', color: 'blue' },
    { icon: 'whatsapp', title: 'WhatsApp Entegrasyonu', description: 'Davetiyenizi tek tıkla WhatsApp üzerinden sınırsız kişiye gönderin.', color: 'green' },
    { icon: 'map', title: 'Konum & Navigasyon', description: 'Google Maps entegrasyonu ile misafirleriniz mekanı kolayca bulabilir.', color: 'purple' },
    { icon: 'countdown', title: 'Geri Sayım', description: 'Büyük güne kalan süreyi gösteren şık geri sayım sayacı.', color: 'pink' }
];
const formatPrice = (price) => {
    return Number(price).toString();
};
</script>

<template>
    <Head title="Davetlink - Özel Günleriniz İçin Dijital Davetiyeler" />

    <PublicLayout :canLogin="canLogin" :canRegister="canRegister">
        <!-- Hero Section - Modern with Particles -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 pt-32 pb-16">
            <!-- Animated Background Orbs -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="orb orb-1"></div>
                <div class="orb orb-2"></div>
                <div class="orb orb-3"></div>
                <div class="orb orb-4"></div>
                <div class="orb orb-5"></div>
            </div>
            
            <!-- Grid Pattern Overlay -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=%2260%22 height=%2260%22 viewBox=%220 0 60 60%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cg fill=%22none%22 fill-rule=%22evenodd%22%3E%3Cg fill=%22%239C92AC%22 fill-opacity=%220.05%22%3E%3Cpath d=%22M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>

            <div class="relative z-10 text-center px-4 max-w-5xl mx-auto">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full glass-card mb-8 animate-fade-in">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span>
                    </span>
                    <span class="text-rose-300 font-medium text-sm">✨ 2.000+ mutlu çift bizi tercih etti</span>
                </div>

                <!-- Main Heading -->
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-bold tracking-tight text-white mb-8 leading-tight animate-fade-in-up">
                    Unutulmaz Anlarınızı <br />
                    <span class="gradient-text">Dijitalleştirin</span>
                </h1>

                <!-- Subheading -->
                <p class="text-xl md:text-2xl text-white/70 mb-12 max-w-3xl mx-auto leading-relaxed animate-fade-in-up delay-100">
                    Düğün, nişan, kına ve bekarlığa veda günleriniz için <span class="text-white font-medium">27 modern tema</span>, 
                    <span class="text-white font-medium">QR kodlu</span> ve <span class="text-white font-medium">interaktif</span> dijital davetiyeler.
                    <br /><span class="text-rose-300 text-lg mt-2 inline-block">🎨 2 Ücretsiz Tema • 25 Premium Tema • 6 Kategori</span>
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16 animate-fade-in-up delay-200">
                    <Link :href="route('wizard.step1')" class="group w-full sm:w-auto px-8 py-4 rounded-2xl bg-gradient-to-r from-rose-500 via-pink-500 to-orange-500 text-white font-bold text-lg shadow-2xl shadow-rose-500/30 hover:shadow-rose-500/50 transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-2">
                        <span>Hemen Başla — Ücretsiz</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                    <a href="#nasil-calisir" class="w-full sm:w-auto px-8 py-4 rounded-2xl glass-card text-white font-semibold text-lg hover:bg-white/20 transition-all flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Örnek İncele</span>
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto animate-fade-in-up delay-300">
                    <div v-for="(stat, index) in stats" :key="index" class="glass-card p-6 rounded-2xl text-center hover:scale-105 transition-transform">
                        <div class="text-3xl md:text-4xl font-bold text-white mb-1">{{ stat.value }}{{ stat.suffix }}</div>
                        <div class="text-sm text-white/60">{{ stat.label }}</div>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
                <svg class="w-6 h-6 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="nasil-calisir" class="py-32 bg-white relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-32 bg-gradient-to-b from-slate-900 to-transparent"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-orange-100 to-rose-100 text-orange-600 font-semibold text-sm mb-6">
                        Kolay & Hızlı
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Nasıl Çalışır?</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Sadece 3 adımda profesyonel davetiyeniz hazır</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8 lg:gap-16">
                    <div v-for="(step, index) in [
                        { num: '01', title: 'Bilgilerinizi Girin', desc: 'Etkinlik tarihini, mekan bilgilerini ve davetli listesini kolayca ekleyin.', gradient: 'from-rose-500 to-orange-400' },
                        { num: '02', title: 'Şablonunuzu Seçin', desc: 'Onlarca modern şablon arasından tarzınıza uygun olanı seçin, özelleştirin.', gradient: 'from-orange-500 to-pink-400' },
                        { num: '03', title: 'Paylaşın & Takip Edin', desc: 'QR kod veya link ile paylaşın, LCV yanıtlarını anlık takip edin.', gradient: 'from-pink-500 to-rose-400' }
                    ]" :key="index" class="relative text-center group">
                        <div class="relative z-10 mb-8">
                            <div :class="`w-24 h-24 rounded-3xl bg-gradient-to-br ${step.gradient} flex items-center justify-center mx-auto shadow-2xl group-hover:scale-110 group-hover:rotate-3 transition-all duration-300`">
                                <span class="text-3xl font-bold text-white">{{ step.num }}</span>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">{{ step.title }}</h3>
                        <p class="text-gray-600 leading-relaxed text-lg">{{ step.desc }}</p>
                    </div>
                </div>

                <div class="text-center mt-16">
                    <Link :href="route('wizard.step1')" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-gray-900 text-white font-semibold text-lg hover:bg-gray-800 hover:scale-105 transition-all">
                        <span>Hemen Deneyin</span>
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>
        </section>

        <!-- Features Grid -->
        <section class="py-32 bg-gradient-to-b from-gray-50 to-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-blue-100 to-purple-100 text-blue-600 font-semibold text-sm mb-6">
                        Özellikler
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Neden Davetlink?</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Size ve misafirlerinize özel ayrıcalıklı özellikler</p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="(feature, index) in features" :key="index" 
                         class="group p-8 rounded-3xl bg-white border border-gray-100 hover:border-transparent hover:shadow-2xl hover:shadow-gray-200/50 transition-all duration-300 hover:-translate-y-2">
                        <div :class="`w-16 h-16 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300
                            ${feature.color === 'rose' ? 'bg-gradient-to-br from-rose-100 to-rose-200' : ''}
                            ${feature.color === 'orange' ? 'bg-gradient-to-br from-orange-100 to-orange-200' : ''}
                            ${feature.color === 'blue' ? 'bg-gradient-to-br from-blue-100 to-blue-200' : ''}
                            ${feature.color === 'green' ? 'bg-gradient-to-br from-green-100 to-green-200' : ''}
                            ${feature.color === 'purple' ? 'bg-gradient-to-br from-purple-100 to-purple-200' : ''}
                            ${feature.color === 'pink' ? 'bg-gradient-to-br from-pink-100 to-pink-200' : ''}`">
                            
                            <svg v-if="feature.icon === 'qr'" class="w-8 h-8 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <svg v-if="feature.icon === 'lcv'" class="w-8 h-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <svg v-if="feature.icon === 'album'" class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg v-if="feature.icon === 'whatsapp'" class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            <svg v-if="feature.icon === 'map'" class="w-8 h-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg v-if="feature.icon === 'countdown'" class="w-8 h-8 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ feature.title }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-32 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 relative overflow-hidden">
            <div class="absolute inset-0 overflow-hidden opacity-30">
                <div class="orb orb-1"></div>
                <div class="orb orb-2"></div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full glass-card text-pink-300 font-semibold text-sm mb-6">
                        Müşteri Yorumları
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Mutlu Çiftlerimiz</h2>
                    <p class="text-white/60 text-xl max-w-2xl mx-auto">Binlerce çift özel günlerinde bizi tercih etti</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div v-for="(testimonial, index) in testimonials" :key="index" 
                         class="glass-card p-8 rounded-3xl hover:scale-105 transition-all duration-300">
                        <div class="flex gap-1 mb-6">
                            <svg v-for="star in testimonial.rating" :key="star" class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>
                        <p class="text-white/80 mb-8 leading-relaxed text-lg">"{{ testimonial.text }}"</p>
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-rose-500 to-orange-400 flex items-center justify-center text-white font-bold text-xl">
                                {{ testimonial.avatar }}
                            </div>
                            <div>
                                <div class="font-semibold text-white text-lg">{{ testimonial.name }}</div>
                                <div class="text-white/50">{{ testimonial.date }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section class="py-32 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-green-100 to-emerald-100 text-green-600 font-semibold text-sm mb-6">
                        Fiyatlandırma
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Her Bütçeye Uygun Paketler</h2>
                    <p class="text-gray-600 text-xl max-w-2xl mx-auto">Ücretsiz başlayın, ihtiyaçlarınıza göre yükseltin</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                    <div v-for="(pkg, index) in packages" :key="index" 
                         :class="`relative p-8 rounded-3xl bg-white transition-all duration-300 hover:-translate-y-2
                            ${pkg.is_popular ? 'border-2 border-rose-500 shadow-2xl shadow-rose-100 scale-105' : 'border border-gray-200 hover:shadow-xl'}`">
                        
                        <div v-if="pkg.is_popular" class="absolute -top-5 left-1/2 -translate-x-1/2">
                            <span class="px-6 py-2 rounded-full bg-gradient-to-r from-rose-500 to-orange-500 text-white text-sm font-bold shadow-lg">
                                ⭐ En Popüler
                            </span>
                        </div>

                        <div class="text-center">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ pkg.name }}</h3>
                            <p class="text-gray-500 mb-8">{{ pkg.description }}</p>
                            
                            <div class="mb-10">
                                <span class="text-5xl font-bold text-gray-900">₺{{ formatPrice(pkg.price) }}</span>
                                <span v-if="pkg.price > 0" class="text-gray-500">/etkinlik</span>
                            </div>

                            <ul class="space-y-4 text-left mb-10">
                                <li v-for="(feature, fIndex) in pkg.features" :key="fIndex" class="flex items-center gap-3 text-gray-600">
                                    <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <span>{{ feature }}</span>
                                </li>
                            </ul>

                            <Link :href="route('wizard.step1')" 
                                  :class="`w-full block py-4 rounded-2xl font-bold text-lg transition-all
                                    ${pkg.is_popular 
                                        ? 'bg-gradient-to-r from-rose-500 to-orange-500 text-white hover:shadow-lg hover:shadow-rose-200' 
                                        : 'bg-gray-100 text-gray-900 hover:bg-gray-200'}`">
                                Başla
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Free Option Link -->
                <div class="mt-12 text-center">
                    <Link :href="route('wizard.step1')" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors border-b border-gray-300 pb-0.5 hover:border-gray-900">
                        Şimdilik ücretsiz devam et
                    </Link>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-32 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-20">
                    <span class="inline-block px-5 py-2 rounded-full bg-gradient-to-r from-purple-100 to-pink-100 text-purple-600 font-semibold text-sm mb-6">
                        SSS
                    </span>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Sık Sorulan Sorular</h2>
                    <p class="text-gray-600 text-xl">Merak edilenleri cevapladık</p>
                </div>

                <div class="space-y-4">
                    <div v-for="(faq, index) in faqs" :key="index" 
                         class="border border-gray-200 rounded-2xl overflow-hidden hover:border-rose-200 transition-colors">
                        <button @click="toggleFaq(index)" 
                                class="w-full px-8 py-6 text-left flex items-center justify-between gap-4 hover:bg-gray-50 transition-colors">
                            <span class="font-semibold text-gray-900 text-lg">{{ faq.question }}</span>
                            <div :class="`w-8 h-8 rounded-full flex items-center justify-center transition-all ${openFaq === index ? 'bg-rose-100 rotate-180' : 'bg-gray-100'}`">
                                <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>
                        <div v-show="openFaq === index" class="px-8 pb-6">
                            <p class="text-gray-600 leading-relaxed text-lg">{{ faq.answer }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Final CTA Section -->
        <section class="py-32 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 relative overflow-hidden">
            <div class="absolute inset-0 overflow-hidden">
                <div class="orb orb-1"></div>
                <div class="orb orb-3"></div>
            </div>
            
            <div class="max-w-4xl mx-auto px-4 relative z-10 text-center">
                <div class="glass-card inline-flex items-center gap-2 px-6 py-3 rounded-full mb-10">
                    <span class="text-2xl">💍</span>
                    <span class="text-white/80">Hayalinizdeki davetiye sadece birkaç dakika uzakta</span>
                </div>
                
                <h2 class="text-4xl md:text-6xl font-bold text-white mb-8 leading-tight">
                    Özel Gününüze<br />
                    <span class="gradient-text">Özel Bir Davetiye</span>
                </h2>
                <p class="text-white/60 text-xl mb-12 max-w-2xl mx-auto">
                    Sadece 5 dakika içinde, tüm detaylarıyla size özel dijital davetiyeniz hazır olsun. 
                    <span class="text-white font-medium">Kredi kartı gerekmez.</span>
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <Link :href="route('wizard.step1')" class="group w-full sm:w-auto px-10 py-5 rounded-2xl bg-white text-gray-900 font-bold text-xl hover:bg-gray-100 transition-all flex items-center justify-center gap-2 hover:shadow-2xl hover:shadow-white/20 hover:scale-105">
                        <span>Hemen Ücretsiz Başla</span>
                        <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>

<style scoped>
/* Gradient Text */
.gradient-text {
    background: linear-gradient(135deg, #f472b6, #fb923c, #f472b6);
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

/* Glass Card */
.glass-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Floating Orbs */
.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.6;
    animation: float 20s ease-in-out infinite;
}

.orb-1 {
    width: 600px;
    height: 600px;
    background: linear-gradient(135deg, #ec4899, #f97316);
    top: -200px;
    right: -200px;
    animation-delay: 0s;
}

.orb-2 {
    width: 500px;
    height: 500px;
    background: linear-gradient(135deg, #8b5cf6, #06b6d4);
    bottom: -150px;
    left: -150px;
    animation-delay: 5s;
}

.orb-3 {
    width: 400px;
    height: 400px;
    background: linear-gradient(135deg, #f472b6, #a855f7);
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation-delay: 10s;
}

.orb-4 {
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, #fbbf24, #f472b6);
    top: 20%;
    left: 10%;
    animation-delay: 7s;
}

.orb-5 {
    width: 350px;
    height: 350px;
    background: linear-gradient(135deg, #34d399, #3b82f6);
    bottom: 20%;
    right: 10%;
    animation-delay: 3s;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0) scale(1); }
    25% { transform: translate(30px, -30px) scale(1.05); }
    50% { transform: translate(-20px, 20px) scale(0.95); }
    75% { transform: translate(20px, 10px) scale(1.02); }
}

/* Animations */
.animate-fade-in {
    animation: fadeIn 1s ease-out forwards;
}

.animate-fade-in-up {
    animation: fadeInUp 1s ease-out forwards;
}

.delay-100 { animation-delay: 0.1s; }
.delay-200 { animation-delay: 0.2s; }
.delay-300 { animation-delay: 0.3s; }

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes fadeInUp {
    from { 
        opacity: 0; 
        transform: translateY(30px); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0); 
    }
}
</style>
