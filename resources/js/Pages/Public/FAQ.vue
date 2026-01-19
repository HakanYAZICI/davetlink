<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

const openFaq = ref(null);
const toggleFaq = (index) => {
    openFaq.value = openFaq.value === index ? null : index;
};

const faqCategories = [
    {
        title: 'Genel Sorular',
        faqs: [
            {
                question: 'Davetlink nedir?',
                answer: 'Davetlink, düğün, nişan, kına, sünnet ve doğum günü gibi özel etkinlikler için modern dijital davetiyeler oluşturmanızı sağlayan bir platformdur. QR kod, LCV takibi, fotoğraf albümü ve daha birçok özellik sunar.'
            },
            {
                question: 'Dijital davetiye basılı davetiyenin yerine mi geçer?',
                answer: 'Her ikisini birlikte kullanabilirsiniz! Basılı davetiyenize QR kod ekleyerek misafirlerinizi dijital davetiyenize yönlendirebilirsiniz. Böylece LCV takibi ve konum bilgisi gibi avantajlardan faydalanırsınız.'
            },
            {
                question: 'Misafirlerim teknolojiyle arası iyi değil, kullanabilirler mi?',
                answer: 'Kesinlikle! Davetlink özellikle kullanım kolaylığı düşünülerek tasarlandı. Misafirleriniz linke tıklayarak veya QR kodu tarayarak tek tıkla LCV yapabilir. Uygulama indirmelerine gerek yok.'
            }
        ]
    },
    {
        title: 'Fiyatlandırma',
        faqs: [
            {
                question: 'Ücretsiz plan neleri içeriyor?',
                answer: 'Ücretsiz planda 1 etkinlik, 50 davetli limiti, temel şablon seçimi ve LCV takibi özellikleri yer alıyor. Sınırlı bütçeyle profesyonel bir davetiye oluşturabilirsiniz.'
            },
            {
                question: 'Ödeme yöntemleri nelerdir?',
                answer: 'Kredi kartı, banka kartı ve havale/EFT ile ödeme yapabilirsiniz. Tüm ödemeler güvenli altyapımız üzerinden gerçekleştirilir.'
            },
            {
                question: 'Para iade garantisi var mı?',
                answer: 'Evet! Satın aldığınız paketten memnun kalmazsanız, 14 gün içinde koşulsuz para iade garantisi sunuyoruz.'
            },
            {
                question: 'Paket fiyatları tek seferlik mi?',
                answer: 'Evet, tüm paket fiyatlarımız tek seferlik ödemedir. Aylık veya yıllık abonelik sistemi yoktur.'
            }
        ]
    },
    {
        title: 'Özellikler',
        faqs: [
            {
                question: 'LCV (Katılım Bildirimi) nasıl çalışıyor?',
                answer: 'Misafirleriniz davetiye linkini açtığında "Geliyor musunuz?" sorusunu görür. Tek tıkla "Evet, geliyorum", "Hayır, gelemiyorum" veya "Henüz karar veremedim" seçeneklerinden birini seçerler. Yanıtlar anında panelinize yansır.'
            },
            {
                question: 'QR kod nasıl kullanılır?',
                answer: 'Her davetiye için benzersiz bir QR kod oluşturulur. Bu QR kodu basılı davetiyelerinize, nikah şekerine veya sosyal medyada paylaşabilirsiniz. Misafirleriniz telefon kamerası ile QR kodu tarayarak dijital davetiyenize ulaşır.'
            },
            {
                question: 'Fotoğraf albümü özelliği nasıl çalışıyor?',
                answer: 'Premium paketlerde misafirleriniz etkinlik günü çektikleri fotoğrafları davetiye sayfasına yükleyebilir. Tüm fotoğraflar tek bir yerde toplanır ve siz indirip saklayabilirsiniz.'
            },
            {
                question: 'Konum paylaşımı nasıl oluyor?',
                answer: 'Etkinlik mekanı için adres girdiğinizde otomatik olarak Google Maps entegrasyonu yapılır. Misafirleriniz tek tıkla yol tarifi alabilir.'
            }
        ]
    },
    {
        title: 'Teknik Sorular',
        faqs: [
            {
                question: 'Davetiyemi ne kadar süre kullanabilirim?',
                answer: 'Oluşturduğunuz davetiye, etkinlik tarihinden sonra 1 yıl boyunca aktif kalır. Fotoğraf albümü arşiv paketleri ile bu süre uzatılabilir.'
            },
            {
                question: 'Davetiyemi düzenleyebilir miyim?',
                answer: 'Evet! Davetiyenizi oluşturduktan sonra istediğiniz zaman düzenleyebilirsiniz. Değişiklikler anında yayınlanır.'
            },
            {
                question: 'Verilerim güvende mi?',
                answer: 'Kesinlikle! Tüm verileriniz SSL sertifikası ile şifrelenerek iletilir ve güvenli sunucularda saklanır. 3. kişilerle paylaşılmaz.'
            }
        ]
    }
];
</script>

<template>
    <Head title="Sık Sorulan Sorular - Davetlink" />

    <PublicLayout>
        <!-- Hero Section -->
        <section class="pt-16 pb-12 bg-gradient-to-b from-gray-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-purple-50 text-purple-600 font-medium text-sm mb-4">
                    SSS
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    Sık Sorulan Sorular
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Merak edilenleri cevapladık. Sorunuzun cevabını bulamadıysanız bize ulaşın.
                </p>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="py-16 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="space-y-12">
                    <div v-for="(category, catIndex) in faqCategories" :key="catIndex">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ category.title }}</h2>
                        <div class="space-y-4">
                            <div v-for="(faq, faqIndex) in category.faqs" :key="faqIndex" 
                                 class="border border-gray-200 rounded-2xl overflow-hidden">
                                <button @click="toggleFaq(`${catIndex}-${faqIndex}`)" 
                                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-gray-50 transition-colors">
                                    <span class="font-semibold text-gray-900">{{ faq.question }}</span>
                                    <svg :class="`w-5 h-5 text-gray-500 transition-transform flex-shrink-0 ${openFaq === `${catIndex}-${faqIndex}` ? 'rotate-180' : ''}`" 
                                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div v-show="openFaq === `${catIndex}-${faqIndex}`" class="px-6 pb-5">
                                    <p class="text-gray-600 leading-relaxed">{{ faq.answer }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact CTA Section -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="p-8 rounded-3xl bg-white border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Başka Sorunuz mu Var?</h2>
                    <p class="text-gray-600 mb-6">Merak ettiğiniz her şeyi bize sorabilirsiniz. En kısa sürede yanıtlayacağız.</p>
                    <Link :href="route('public.contact')" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gray-900 text-white font-medium hover:bg-gray-800 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Bize Ulaşın</span>
                    </Link>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gray-900">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-white mb-6">Davetiyenizi Oluşturmaya Hazır mısınız?</h2>
                <p class="text-gray-400 text-lg mb-8">Ücretsiz planla bugün başlayın.</p>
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
