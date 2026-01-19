<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: ''
});

const submitted = ref(false);

const submitForm = () => {
    // For now, just show success message (no backend integration)
    submitted.value = true;
    form.reset();
};

const contactInfo = [
    {
        icon: '📧',
        title: 'E-posta',
        value: 'destek@davetlink.tr',
        link: 'mailto:destek@davetlink.tr'
    },
    {
        icon: '📱',
        title: 'WhatsApp',
        value: '+90 530 123 45 67',
        link: 'https://wa.me/905301234567'
    },
    {
        icon: '📍',
        title: 'Adres',
        value: 'İstanbul, Türkiye',
        link: null
    }
];
</script>

<template>
    <Head title="İletişim - Davetlink" />

    <PublicLayout>
        <!-- Hero Section -->
        <section class="pt-16 pb-12 bg-gradient-to-b from-gray-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-blue-50 text-blue-600 font-medium text-sm mb-4">
                    İletişim
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    Bize Ulaşın
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Sorularınız, önerileriniz veya işbirliği teklifleriniz için bizimle iletişime geçin.
                </p>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="py-20 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16">
                    <!-- Contact Form -->
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Mesaj Gönderin</h2>
                        
                        <!-- Success Message -->
                        <div v-if="submitted" class="p-6 rounded-2xl bg-green-50 border border-green-100 mb-6">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <div>
                                    <p class="font-semibold text-green-800">Mesajınız alındı!</p>
                                    <p class="text-green-600 text-sm">En kısa sürede size geri dönüş yapacağız.</p>
                                </div>
                            </div>
                        </div>
                        
                        <form @submit.prevent="submitForm" class="space-y-6">
                            <div class="grid sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Adınız</label>
                                    <input v-model="form.name" type="text" required
                                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 transition-colors"
                                           placeholder="Adınız Soyadınız">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">E-posta</label>
                                    <input v-model="form.email" type="email" required
                                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 transition-colors"
                                           placeholder="ornek@email.com">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Konu</label>
                                <select v-model="form.subject" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 transition-colors">
                                    <option value="">Konu Seçin</option>
                                    <option value="general">Genel Soru</option>
                                    <option value="support">Teknik Destek</option>
                                    <option value="billing">Faturalama</option>
                                    <option value="partnership">İşbirliği Teklifi</option>
                                    <option value="feedback">Öneri/Şikayet</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Mesajınız</label>
                                <textarea v-model="form.message" rows="5" required
                                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-200 transition-colors resize-none"
                                          placeholder="Mesajınızı yazın..."></textarea>
                            </div>
                            
                            <button type="submit" 
                                    class="w-full py-4 rounded-xl bg-gradient-to-r from-rose-500 to-orange-500 text-white font-semibold text-lg hover:shadow-lg hover:shadow-rose-200 transition-all">
                                Mesaj Gönder
                            </button>
                        </form>
                    </div>
                    
                    <!-- Contact Info -->
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">İletişim Bilgileri</h2>
                        
                        <div class="space-y-6 mb-12">
                            <div v-for="(info, index) in contactInfo" :key="index" 
                                 class="flex items-start gap-4 p-6 rounded-2xl bg-gray-50 hover:bg-gray-100 transition-colors">
                                <div class="text-3xl">{{ info.icon }}</div>
                                <div>
                                    <p class="text-sm text-gray-500 mb-1">{{ info.title }}</p>
                                    <a v-if="info.link" :href="info.link" 
                                       class="text-lg font-semibold text-gray-900 hover:text-rose-600 transition-colors">
                                        {{ info.value }}
                                    </a>
                                    <p v-else class="text-lg font-semibold text-gray-900">{{ info.value }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Response -->
                        <div class="p-6 rounded-2xl bg-rose-50 border border-rose-100">
                            <div class="flex items-start gap-4">
                                <div class="text-3xl">⚡</div>
                                <div>
                                    <p class="font-semibold text-gray-900 mb-1">Hızlı Yanıt</p>
                                    <p class="text-gray-600 text-sm">
                                        Mesajlarınıza genellikle 24 saat içinde yanıt veriyoruz. 
                                        Acil konular için WhatsApp hattımızı kullanabilirsiniz.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- SSS Link -->
                        <div class="mt-8 p-6 rounded-2xl bg-gray-50 border border-gray-100">
                            <p class="text-gray-600 mb-3">Sık sorulan soruların cevaplarına göz attınız mı?</p>
                            <Link :href="route('public.faq')" class="inline-flex items-center gap-2 text-rose-600 font-medium hover:text-rose-700">
                                <span>SSS Sayfasına Git</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
