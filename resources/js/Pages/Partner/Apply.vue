<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const props = defineProps({
    partnerTypes: Object,
});

const form = useForm({
    company_name: '',
    contact_name: '',
    email: '',
    phone: '',
    partner_type: '',
    city: '',
    address: '',
    tax_no: '',
    website: '',
    social_media: '',
    message: '',
    expected_monthly_sales: null,
});

const submit = () => {
    form.post(route('partner.apply.store'));
};

const partnerTypeInfo = {
    photographer: { icon: '📸', title: 'Fotoğrafçılar', desc: 'Düğün paketlerinize dijital davetiye ekleyerek hizmetinizi zenginleştirin.' },
    organizer: { icon: '🎊', title: 'Organizasyon', desc: 'Müşterilerinize modern ve teknolojik bir çözüm sunun.' },
    venue: { icon: '🏛️', title: 'Düğün Salonları', desc: 'Salon kiralama hizmetinizin yanında ekstra değer katın.' },
    dealer: { icon: '🤝', title: 'Davetiyeciler', desc: 'Ürün gamınıza dijital davetiyeyi de ekleyin.' },
};

const scrollToForm = () => {
    document.getElementById('basvuru-formu').scrollIntoView({ behavior: 'smooth' });
};
</script>

<template>
    <Head title="Partner Programı - Davetlink" />

    <PublicLayout>
        <!-- Hero Section - Modern with Particles -->
        <section class="relative min-h-[80vh] flex items-center justify-center overflow-hidden bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
            <!-- Animated Background Orbs -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="orb orb-1"></div>
                <div class="orb orb-2"></div>
                <div class="orb orb-3"></div>
            </div>
            
            <!-- Grid Pattern Overlay -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=%2260%22 height=%2260%22 viewBox=%220 0 60 60%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cg fill=%22none%22 fill-rule=%22evenodd%22%3E%3Cg fill=%22%239C92AC%22 fill-opacity=%220.05%22%3E%3Cpath d=%22M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-20"></div>

            <div class="relative z-10 text-center px-4 max-w-5xl mx-auto">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full glass-card mb-8 animate-fade-in">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-emerald-300 font-medium text-sm">✨ Yatırım Şartsız İş Ortaklığı</span>
                </div>

                <!-- Main Heading -->
                <h1 class="text-5xl md:text-7xl font-bold tracking-tight text-white mb-8 leading-tight animate-fade-in-up">
                    İşinize Değer Katın, <br />
                    <span class="gradient-text">Gelirinizi Artırın</span>
                </h1>

                <!-- Subheading -->
                <p class="text-xl md:text-2xl text-white/70 mb-12 max-w-3xl mx-auto leading-relaxed animate-fade-in-up delay-100">
                    Sermaye gerektirmeyen, risk içermeyen iş ortaklığı programı ile müşterilerinize <span class="text-white font-medium">modern dijital davetiyeler</span> sunun.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up delay-200">
                    <button @click="scrollToForm" class="group w-full sm:w-auto px-8 py-4 rounded-2xl bg-gradient-to-r from-rose-500 via-pink-500 to-orange-500 text-white font-bold text-lg shadow-2xl shadow-rose-500/30 hover:shadow-rose-500/50 transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-2 cursor-pointer">
                        <span>Hemen Başvur</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </button>
                    <a href="#nasil-calisir" class="w-full sm:w-auto px-8 py-4 rounded-2xl glass-card text-white font-semibold text-lg hover:bg-white/20 transition-all flex items-center justify-center gap-2">
                        <span>Nasıl Çalışır?</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Target Audience Section -->
        <section class="py-24 bg-white relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Kimler İçin Uygun?</h2>
                    <p class="text-xl text-gray-600">Sektördeki herkes için kazançlı bir model geliştirdik</p>
                </div>

                <div class="grid md:grid-cols-4 gap-8">
                    <div v-for="(info, type) in partnerTypeInfo" :key="type" 
                         class="p-8 rounded-3xl border border-gray-100 bg-white shadow-xl shadow-gray-200/50 hover:shadow-2xl hover:shadow-rose-200/50 hover:-translate-y-2 transition-all duration-300 group cursor-pointer"
                         @click="form.partner_type = type; scrollToForm()">
                        <div class="w-16 h-16 rounded-2xl bg-rose-50 group-hover:bg-rose-100 flex items-center justify-center text-4xl mb-6 transition-colors">
                            {{ info.icon }}
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ info.title }}</h3>
                        <p class="text-gray-600 leading-relaxed">{{ info.desc }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section id="nasil-calisir" class="py-24 bg-gray-50 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 gap-16 items-center">
                    <div>
                        <span class="inline-block px-4 py-2 rounded-full bg-rose-100 text-rose-600 font-semibold text-sm mb-6">
                            Neden Davetlink?
                        </span>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 leading-tight">
                            Yatırım Yok, <br />
                            <span class="text-rose-600">Sadece Kazanç Var</span>
                        </h2>
                        <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                            Herhangi bir ön yatırım yapmanıza, stok tutmanıza veya teknik bilgiye sahip olmanıza gerek yok. 
                            Siz sadece müşterilerinize önerin, gerisini biz halledelim.
                        </p>
                        
                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-lg">Ekstra Gelir Kaynağı</h3>
                                    <p class="text-gray-600">Mevcut iş modelinizi bozmadan ek gelir elde edin.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-lg">Size Özel Panel</h3>
                                    <p class="text-gray-600">Tüm satışlarınızı ve müşterilerinizi tek panelden yönetin.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 text-lg">Hızlı Kurulum</h3>
                                    <p class="text-gray-600">Başvurunuz onaylandığı an satışa başlayabilirsiniz.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-r from-rose-500 to-orange-500 rounded-3xl opacity-20 blur-2xl"></div>
                        <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Dashboard" class="relative rounded-3xl shadow-2xl" />
                    </div>
                </div>
            </div>
        </section>

        <!-- Application Form Section -->
        <section id="basvuru-formu" class="py-24 bg-white relative">
            <div class="max-w-4xl mx-auto px-4">
                <div class="bg-white rounded-[2.5rem] shadow-2xl border border-gray-100 p-8 md:p-16 relative overflow-hidden">
                    <!-- Decorative Circle -->
                    <div class="absolute -top-24 -right-24 w-64 h-64 bg-rose-50 rounded-full blur-3xl opacity-60 pointer-events-none"></div>

                    <div class="text-center mb-12 relative z-10">
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">Partnerlik Başvurusu</h2>
                        <p class="text-gray-600">Formu doldurun, iş ortaklığı temsilcimiz size ulaşsın.</p>
                    </div>

                    <form @submit.prevent="submit" class="space-y-8 relative z-10">
                        <!-- Partner Type Selection (if not selected above) -->
                        <div v-if="!form.partner_type" class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                            <button type="button" v-for="(info, type) in partnerTypeInfo" :key="type"
                                @click="form.partner_type = type"
                                class="p-4 rounded-xl border-2 text-center transition-all hover:border-rose-300 hover:bg-rose-50">
                                <span class="text-2xl block mb-2">{{ info.icon }}</span>
                                <span class="text-sm font-bold text-gray-700">{{ info.title }}</span>
                            </button>
                        </div>
                        <div v-else class="bg-rose-50 border border-rose-100 rounded-xl p-4 flex items-center justify-between mb-8">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">{{ partnerTypeInfo[form.partner_type].icon }}</span>
                                <div>
                                    <span class="text-xs font-bold text-rose-500 uppercase">Seçilen Kategori</span>
                                    <div class="font-bold text-gray-900">{{ partnerTypeInfo[form.partner_type].title }}</div>
                                </div>
                            </div>
                            <button type="button" @click="form.partner_type = ''" class="text-sm text-gray-500 hover:text-rose-600 font-medium underline">Değiştir</button>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-900">Şirket/İşletme Adı</label>
                                <input v-model="form.company_name" type="text" class="w-full h-12 px-4 rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 transition-colors bg-gray-50/50" placeholder="Örn: ABC Organizasyon" />
                                <p v-if="form.errors.company_name" class="text-red-500 text-xs">{{ form.errors.company_name }}</p>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-900">Yetkili Adı Soyadı</label>
                                <input v-model="form.contact_name" type="text" class="w-full h-12 px-4 rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 transition-colors bg-gray-50/50" placeholder="Örn: Ahmet Yılmaz" />
                                <p v-if="form.errors.contact_name" class="text-red-500 text-xs">{{ form.errors.contact_name }}</p>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-900">E-posta Adresi</label>
                                <input v-model="form.email" type="email" class="w-full h-12 px-4 rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 transition-colors bg-gray-50/50" placeholder="iletisim@sirket.com" />
                                <p v-if="form.errors.email" class="text-red-500 text-xs">{{ form.errors.email }}</p>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-900">Telefon Numarası</label>
                                <input v-model="form.phone" type="tel" class="w-full h-12 px-4 rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 transition-colors bg-gray-50/50" placeholder="05XX XXX XX XX" />
                                <p v-if="form.errors.phone" class="text-red-500 text-xs">{{ form.errors.phone }}</p>
                            </div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-900">Şehir</label>
                                <input v-model="form.city" type="text" class="w-full h-12 px-4 rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 transition-colors bg-gray-50/50" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-gray-900">Web Sitesi / Sosyal Medya</label>
                                <input v-model="form.website" type="text" class="w-full h-12 px-4 rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 transition-colors bg-gray-50/50" placeholder="instagram.com/hesabiniz" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-900">Aylık Tahmini Potansiyel</label>
                            <select v-model="form.expected_monthly_sales" class="w-full h-12 px-4 rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 transition-colors bg-gray-50/50">
                                <option :value="null">Seçiniz</option>
                                <option :value="5">1-5 Müşteri</option>
                                <option :value="15">5-15 Müşteri</option>
                                <option :value="30">15-30 Müşteri</option>
                                <option :value="50">30+ Müşteri</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-900">Mesajınız</label>
                            <textarea v-model="form.message" rows="3" class="w-full p-4 rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 transition-colors bg-gray-50/50 resize-none" placeholder="Eklemek istedikleriniz..."></textarea>
                        </div>

                        <button 
                            type="submit" 
                            :disabled="form.processing || !form.partner_type"
                            class="w-full py-5 bg-gray-900 text-white rounded-2xl font-bold text-lg hover:bg-gray-800 hover:scale-[1.02] active:scale-[0.98] transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-xl shadow-gray-200">
                            <span v-if="form.processing">Gönderiliyor...</span>
                            <span v-else>Başvuruyu Tamamla</span>
                        </button>
                    </form>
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

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
