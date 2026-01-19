<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { ref, computed } from 'vue';

const props = defineProps({
    seo: {
        type: Object,
        default: () => ({}),
    },
});

const metaTitle = computed(() => props.seo?.seo_title || 'Davetiye Tasarımları - Davetlink');
const metaDescription = computed(() => props.seo?.seo_description || 'Düğün, nişan, kına ve bekarlığa veda için onlarca dijital davetiye tasarımını keşfedin. Önizleyin ve hemen kullanın.');
const metaKeywords = computed(() => props.seo?.seo_keywords || '');

const activeFilter = ref('tumu');

const templates = [
    { 
        id: 'simple', 
        name: 'Basit', 
        category: 'ucretsiz',
        description: 'Fotoğrafsız, sadece bilgiler - Ücretsiz',
        image: null,
        route: '/ornek/simple',
        free: true
    },
    { 
        id: 'classic-palace', 
        name: 'Saray Rüyası', 
        category: 'klasik',
        description: 'Klasik mimari ve lüks detaylar',
        image: '/images/weddings/bin-thieu-RjZQ3M3bGxQ-unsplash.jpg',
        route: '/ornek/classic-palace'
    },
    { 
        id: 'soft-floral', 
        name: 'Bahar Esintisi', 
        category: 'romantik',
        description: 'Yumuşak çiçek motifleri ve pastel tonlar',
        image: '/images/weddings/anna-vi-QUi84upBhoc-unsplash.jpg',
        route: '/ornek/soft-floral'
    },
    { 
        id: 'bokeh-light', 
        name: 'Işıltılı Anlar', 
        category: 'modern',
        description: 'Işık efektleri ve sıcak tonlar',
        image: '/images/weddings/alvin-mahmudov-NSVJAAXOYHs-unsplash.jpg',
        route: '/ornek/bokeh-light'
    },
    { 
        id: 'elegant-cream', 
        name: 'İnci Beyazı', 
        category: 'modern',
        description: 'Minimal ve elegant tasarım',
        image: '/images/weddings/nathan-dumlao-9UDwXxaPxZc-unsplash.jpg',
        route: '/ornek/elegant-cream'
    },
    { 
        id: 'romantic', 
        name: 'Aşk Hikayesi', 
        category: 'romantik',
        description: 'Romantik çift temalı özel tasarım',
        image: '/images/weddings/nathan-dumlao-ZsPlbTxFosA-unsplash.jpg',
        route: '/ornek/romantic'
    },
    { 
        id: 'liquid-glass', 
        name: 'Kristal Zarafet', 
        category: 'modern',
        description: 'Apple tarzı şeffaf cam efektleri',
        image: '/images/weddings/jeremy-wong-weddings-464ps_nOflw-unsplash.jpg',
        route: '/ornek/liquid-glass'
    },
    { 
        id: 'watercolor', 
        name: 'Suluboya Aşkı', 
        category: 'romantik',
        description: 'Suluboya çiçek desenleri',
        image: '/images/weddings/jeremy-wong-weddings-464ps_nOflw-unsplash.jpg',
        route: '/ornek/watercolor'
    },
    { 
        id: 'dark-luxury', 
        name: 'Gece Işıltısı', 
        category: 'klasik',
        description: 'Koyu renk ve altın detaylar',
        image: '/images/weddings/dmitry-schemelev-OEnKKXvdbDU-unsplash.jpg',
        route: '/ornek/dark-luxury'
    },
    { 
        id: 'art-deco', 
        name: 'Altın Çağ', 
        category: 'klasik',
        description: '1920ler Art Deco tarzı',
        image: '/images/weddings/vadim-paripa-PuXtB1B4zL8-unsplash.jpg',
        route: '/ornek/art-deco'
    },
    { 
        id: 'boho', 
        name: 'Doğal Ahenk', 
        category: 'rustik',
        description: 'Boho ve doğal tonlar',
        image: '/images/weddings/katelyn-macmillan-MtwNya-3mac-unsplash.jpg',
        route: '/ornek/boho'
    },
    { 
        id: 'minimalist', 
        name: 'Sade Şıklık', 
        category: 'modern',
        description: 'Temiz ve minimal tasarım',
        image: '/images/weddings/foto-pettine-IfjHaIoAoqE-unsplash.jpg',
        route: '/ornek/minimalist'
    },
    { 
        id: 'neon', 
        name: 'Neon Gece', 
        category: 'eglenceli',
        description: 'Cyberpunk ve neon renkler',
        image: '/images/weddings/hisu-lee-FTW8ADj5igs-unsplash.jpg',
        route: '/ornek/neon'
    },
    { 
        id: 'oriental', 
        name: 'Osmanlı Zarafeti', 
        category: 'klasik',
        description: 'Geleneksel Türk motifleri',
        image: '/images/weddings/eugenia-pan-kiv-1Bs2sZ9fD2Q-unsplash.jpg',
        route: '/ornek/oriental'
    },
    { 
        id: 'fairytale', 
        name: 'Masal Diyarı', 
        category: 'eglenceli',
        description: 'Peri masalı temalı tasarım',
        image: '/images/weddings/elvis-bekmanis-WJc87MVcDaA-unsplash.jpg',
        route: '/ornek/fairytale'
    },
    // Henna Templates
    { 
        id: 'henna-simple', 
        name: 'Basit Kına', 
        category: 'ucretsiz',
        description: 'Fotoğrafsız basit kına gecesi - Ücretsiz',
        image: null,
        route: '/ornek/henna-simple',
        free: true
    },
    { 
        id: 'henna-turkish', 
        name: 'Geleneksel Türk Kınası', 
        category: 'kina',
        description: 'Kırmızı ve altın tonlarında geleneksel kına',
        image: '/images/weddings/vadim-paripa-PuXtB1B4zL8-unsplash.jpg',
        route: '/ornek/henna-turkish'
    },
    { 
        id: 'henna-modern', 
        name: 'Modern Minimal Kına', 
        category: 'kina',
        description: 'Soft renkler ve minimal tasarım',
        image: '/images/weddings/nathan-dumlao-9UDwXxaPxZc-unsplash.jpg',
        route: '/ornek/henna-modern'
    },
    { 
        id: 'henna-glam', 
        name: 'Lüks Kına Gecesi', 
        category: 'kina',
        description: 'Bordo ve altın tonlarında glamorous',
        image: '/images/weddings/dmitry-schemelev-OEnKKXvdbDU-unsplash.jpg',
        route: '/ornek/henna-glam'
    },
    { 
        id: 'henna-bohemian', 
        name: 'Boho Kına', 
        category: 'kina',
        description: 'Doğal tonlar ve pampas detayları',
        image: '/images/weddings/katelyn-macmillan-MtwNya-3mac-unsplash.jpg',
        route: '/ornek/henna-bohemian'
    },
    { 
        id: 'henna-elegant', 
        name: 'Elegant Pastel Kına', 
        category: 'kina',
        description: 'Soft pink ve lavanta tonları',
        image: '/images/weddings/anna-vi-QUi84upBhoc-unsplash.jpg',
        route: '/ornek/henna-elegant'
    },
    // Bachelorette Party Templates
    { 
        id: 'bachelor-chic', 
        name: 'Chic Bekarlığa Veda', 
        category: 'bekarliga-veda',
        description: 'Rose gold ve şık detaylar',
        image: '/images/weddings/nathan-dumlao-ZsPlbTxFosA-unsplash.jpg',
        route: '/ornek/bachelor-chic'
    },
    { 
        id: 'bachelor-neon', 
        name: 'Neon Party', 
        category: 'bekarliga-veda',
        description: 'Vibrant neon renkler ve parti havası',
        image: '/images/weddings/hisu-lee-FTW8ADj5igs-unsplash.jpg',
        route: '/ornek/bachelor-neon'
    },
    { 
        id: 'bachelor-gold', 
        name: 'Gold Luxury Party', 
        category: 'bekarliga-veda',
        description: 'Siyah ve altın lüks parti',
        image: '/images/weddings/vadim-paripa-PuXtB1B4zL8-unsplash.jpg',
        route: '/ornek/bachelor-gold'
    },
    { 
        id: 'bachelor-tropical', 
        name: 'Tropical Beach Party', 
        category: 'bekarliga-veda',
        description: 'Tropik plaj ve rengarenk detaylar',
        image: '/images/weddings/bin-thieu-RjZQ3M3bGxQ-unsplash.jpg',
        route: '/ornek/bachelor-tropical'
    },
    { 
        id: 'bachelor-pink', 
        name: 'Pink Glam Party', 
        category: 'bekarliga-veda',
        description: 'Hot pink ve sparkles',
        image: '/images/weddings/anna-vi-QUi84upBhoc-unsplash.jpg',
        route: '/ornek/bachelor-pink'
    },
    { 
        id: 'bachelor-vintage', 
        name: 'Vintage Retro Party', 
        category: 'bekarliga-veda',
        description: '70s/80s nostaljik parti',
        image: '/images/weddings/elvis-bekmanis-WJc87MVcDaA-unsplash.jpg',
        route: '/ornek/bachelor-vintage'
    }
];

const filters = [
    { id: 'tumu', label: 'Tümü' },
    { id: 'ucretsiz', label: '✨ Ücretsiz' },
    { id: 'klasik', label: 'Klasik' },
    { id: 'modern', label: 'Modern' },
    { id: 'romantik', label: 'Romantik' },
    { id: 'rustik', label: 'Rustik' },
    { id: 'eglenceli', label: 'Eğlenceli' },
    { id: 'kina', label: '🪔 Kına Gecesi' },
    { id: 'bekarliga-veda', label: '🎉 Bekarlığa Veda' }
];

const filteredTemplates = computed(() => {
    if (activeFilter.value === 'tumu') return templates;
    return templates.filter(t => t.category === activeFilter.value);
});
</script>

<template>
    <Head :title="metaTitle">
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>
    
    <PublicLayout>
        <div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
            <!-- Hero Section -->
            <section class="py-16 px-4 text-center">
                <div class="max-w-3xl mx-auto">
                    <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">
                        Davetiye <span class="text-primary-600">Tasarımlarımız</span>
                    </h1>
                    <p class="text-lg text-gray-600">
                        Düğün, nişan ve özel günleriniz için profesyonel tasarlanmış dijital davetiyeler.
                        Beğendiğiniz tasarımı seçin, kişiselleştirin ve anında paylaşın.
                    </p>
                </div>
            </section>

            <!-- Filters -->
            <section class="px-4 mb-8">
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-wrap justify-center gap-2">
                        <button 
                            v-for="filter in filters" 
                            :key="filter.id"
                            @click="activeFilter = filter.id"
                            class="px-5 py-2.5 rounded-full text-sm font-medium transition-all"
                            :class="activeFilter === filter.id 
                                ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/25' 
                                : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200'"
                        >
                            {{ filter.label }}
                        </button>
                    </div>
                </div>
            </section>

            <!-- Templates Grid -->
            <section class="px-4 pb-16">
                <div class="max-w-6xl mx-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        <div 
                            v-for="template in filteredTemplates" 
                            :key="template.id"
                            class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100"
                        >
                            <!-- Template Preview -->
                            <div class="aspect-[3/4] relative overflow-hidden">
                                <!-- Image or Placeholder for text-only template -->
                                <template v-if="template.image">
                                    <img 
                                        :src="template.image" 
                                        :alt="template.name" 
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    >
                                </template>
                                <template v-else>
                                    <div class="w-full h-full bg-gradient-to-br from-slate-100 via-slate-50 to-white flex flex-col items-center justify-center text-center p-6">
                                        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <p class="text-emerald-600 font-bold text-lg mb-1">ÜCRETSİZ</p>
                                        <p class="text-slate-500 text-sm">Fotoğrafsız basit tasarım</p>
                                    </div>
                                </template>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                
                                <!-- Overlay buttons -->
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <a 
                                        :href="template.route" 
                                        target="_blank"
                                        class="px-6 py-3 bg-white text-gray-900 rounded-full font-medium shadow-lg hover:bg-gray-100 transition-colors"
                                    >
                                        Önizle
                                    </a>
                                </div>

                                <!-- Category badge -->
                                <div class="absolute top-3 left-3">
                                    <span :class="template.free ? 'bg-emerald-500 text-white' : 'bg-white/90 backdrop-blur text-gray-700'" class="px-3 py-1 text-xs font-medium rounded-full">
                                        {{ template.category === 'ucretsiz' ? '✨ Ücretsiz' :
                                           template.category === 'klasik' ? 'Klasik' : 
                                           template.category === 'modern' ? 'Modern' : 
                                           template.category === 'romantik' ? 'Romantik' : 
                                           template.category === 'rustik' ? 'Rustik' : 'Eğlenceli' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Template Info -->
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 mb-1">{{ template.name }}</h3>
                                <p class="text-sm text-gray-500 mb-3">{{ template.description }}</p>
                                <div class="flex gap-2">
                                    <a 
                                        :href="template.route" 
                                        target="_blank"
                                        class="flex-1 py-2.5 text-center text-sm font-medium text-primary-600 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors"
                                    >
                                        Önizle
                                    </a>
                                    <Link 
                                        :href="`/davetiye-olustur?theme=${template.id}`"
                                        class="flex-1 py-2.5 text-center text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 transition-colors"
                                    >
                                        Seç
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="py-16 px-4 bg-gradient-to-r from-primary-600 to-primary-700">
                <div class="max-w-3xl mx-auto text-center">
                    <h2 class="text-3xl font-bold text-white mb-4">
                        Hayalinizdeki Davetiyeyi Oluşturun
                    </h2>
                    <p class="text-primary-100 mb-8">
                        Tasarımınızı seçin, bilgilerinizi girin ve dakikalar içinde dijital davetiyeniz hazır olsun.
                    </p>
                    <Link 
                        href="/davetiye-olustur"
                        class="inline-flex items-center gap-2 px-8 py-4 bg-white text-primary-600 rounded-full font-semibold text-lg hover:bg-primary-50 transition-colors shadow-lg"
                    >
                        Hemen Başla
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </section>
        </div>
    </PublicLayout>
</template>

<style scoped>
.text-primary-600 { color: #7c3aed; }
.bg-primary-600 { background-color: #7c3aed; }
.bg-primary-700 { background-color: #6d28d9; }
.bg-primary-50 { background-color: #f5f3ff; }
.bg-primary-100 { background-color: #ede9fe; }
.text-primary-100 { color: #ede9fe; }
.shadow-primary-600\/25 { box-shadow: 0 10px 15px -3px rgba(124, 58, 237, 0.25); }
.hover\:bg-primary-100:hover { background-color: #ede9fe; }
.hover\:bg-primary-700:hover { background-color: #6d28d9; }
.hover\:bg-primary-50:hover { background-color: #f5f3ff; }
</style>
