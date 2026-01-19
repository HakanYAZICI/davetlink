<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    packages: {
        type: Array,
        default: () => []
    }
});
</script>

<template>
    <Head title="Fiyatlandırma - Davetlink" />

    <PublicLayout>
        <!-- Hero Section -->
        <section class="pt-16 pb-12 bg-gradient-to-b from-gray-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-block px-4 py-1.5 rounded-full bg-rose-50 text-rose-600 font-medium text-sm mb-4">
                    Fiyatlandırma
                </span>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                    İhtiyacınıza Uygun Paket Seçin
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Temel'den başlayın, ihtiyaçlarınıza göre yükseltin. Tüm paketler tek seferlik ödemedir.
                </p>
            </div>
        </section>

        <!-- Packages Section -->
        <section class="py-16 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-3 gap-8">
                    <div v-for="(pkg, index) in packages" :key="pkg.id" 
                         :class="`relative p-8 rounded-3xl bg-white border-2 transition-all hover:-translate-y-2
                            ${pkg.is_popular ? 'border-rose-500 shadow-xl shadow-rose-100' : 'border-gray-100 hover:shadow-xl hover:border-gray-200'}`">
                        
                        <!-- Popular Badge -->
                        <div v-if="pkg.is_popular" class="absolute -top-4 left-1/2 -translate-x-1/2">
                            <span class="px-4 py-1.5 rounded-full bg-gradient-to-r from-rose-500 to-orange-500 text-white text-sm font-bold shadow-lg">
                                ⭐ En Popüler
                            </span>
                        </div>

                        <div class="text-center">
                            <!-- Icon -->
                            <div class="text-4xl mb-4">{{ pkg.icon }}</div>
                            
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ pkg.name }}</h3>
                            <p class="text-gray-500 text-sm mb-6">{{ pkg.description }}</p>
                            
                            <!-- Price -->
                            <div class="mb-8">
                                <span v-if="pkg.original_price" class="text-lg text-gray-400 line-through mr-2">₺{{ pkg.original_price }}</span>
                                <span class="text-5xl font-bold text-gray-900">₺{{ pkg.price }}</span>
                                <span class="text-gray-500 text-sm block mt-1">/etkinlik başına</span>
                            </div>

                            <!-- Features List -->
                            <ul class="space-y-4 text-left mb-8">
                                <li v-for="(feature, fIndex) in pkg.features" :key="fIndex" class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-600">{{ feature }}</span>
                                </li>
                            </ul>

                            <!-- CTA Button -->
                            <Link :href="route('register')" 
                                  :class="`w-full block py-4 rounded-full font-semibold text-lg transition-all
                                    ${pkg.is_popular 
                                        ? 'bg-gradient-to-r from-rose-500 to-orange-500 text-white hover:shadow-xl hover:shadow-rose-200' 
                                        : 'bg-gray-900 text-white hover:bg-gray-800'}`">
                                Hemen Al
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- No packages fallback (3-tier system) -->
                <div v-if="packages.length === 0" class="grid md:grid-cols-3 gap-8">
                    <!-- Temel Package -->
                    <div class="p-8 rounded-3xl bg-white border-2 border-gray-100 hover:shadow-xl transition-all">
                        <div class="text-center">
                            <div class="text-4xl mb-4">🌱</div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Temel</h3>
                            <p class="text-gray-500 text-sm mb-6">Başlangıç için ideal</p>
                            <div class="mb-8">
                                <span class="text-5xl font-bold text-gray-900">₺149</span>
                                <span class="text-gray-500 text-sm block mt-1">/etkinlik başına</span>
                            </div>
                            <ul class="space-y-3 text-left mb-8">
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>1 Etkinlik / 1 Davetiye</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Mevcut Temalar</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>RSVP (Sınırsız)</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Misafir Listesi</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Çiçek Modülü</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    <span>Hediye Modülü</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    <span>Analitik</span>
                                </li>
                            </ul>
                            <Link :href="route('register')" class="w-full block py-4 rounded-full bg-gray-900 text-white font-semibold hover:bg-gray-800 transition-colors">
                                Hemen Al
                            </Link>
                        </div>
                    </div>
                    
                    <!-- Premium Package (Popular) -->
                    <div class="relative p-8 rounded-3xl bg-white border-2 border-rose-500 shadow-xl shadow-rose-100">
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                            <span class="px-4 py-1.5 rounded-full bg-gradient-to-r from-rose-500 to-orange-500 text-white text-sm font-bold">⭐ En Popüler</span>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl mb-4">💎</div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Premium</h3>
                            <p class="text-gray-500 text-sm mb-6">En popüler seçim</p>
                            <div class="mb-8">
                                <span class="text-5xl font-bold text-gray-900">₺299</span>
                                <span class="text-gray-500 text-sm block mt-1">/etkinlik başına</span>
                            </div>
                            <ul class="space-y-3 text-left mb-8">
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Aynı Çift İçin Sınırsız</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Tüm Temalar + Varyasyonlar</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>RSVP (Sınırsız)</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Özel Subdomain</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Hediye Modülü</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Sayfa İçi Analitik</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Öncelikli Destek</span>
                                </li>
                            </ul>
                            <Link :href="route('register')" class="w-full block py-4 rounded-full bg-gradient-to-r from-rose-500 to-orange-500 text-white font-semibold hover:shadow-xl transition-all">
                                Hemen Al
                            </Link>
                        </div>
                    </div>
                    
                    <!-- Özel Tasarım Package -->
                    <div class="p-8 rounded-3xl bg-gradient-to-b from-amber-50 to-white border-2 border-amber-200 hover:shadow-xl transition-all">
                        <div class="text-center">
                            <div class="text-4xl mb-4">👑</div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">Özel Tasarım</h3>
                            <p class="text-gray-500 text-sm mb-6">Tam özelleştirme</p>
                            <div class="mb-8">
                                <span class="text-5xl font-bold text-gray-900">₺599</span>
                                <span class="text-gray-500 text-sm block mt-1">/etkinlik başına</span>
                            </div>
                            <ul class="space-y-3 text-left mb-8">
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Sınırsız Davetiye</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Tamamen Özel Tasarım</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Galeri (Çoklu Albüm)</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Özel Domain (.com/.tr)</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Tüm Premium Özellikler</span>
                                </li>
                                <li class="flex items-center gap-2 text-gray-600">
                                    <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>VIP Destek + Danışmanlık</span>
                                </li>
                            </ul>
                            <Link :href="route('register')" class="w-full block py-4 rounded-full bg-gradient-to-r from-amber-500 to-yellow-500 text-white font-semibold hover:shadow-xl transition-all">
                                Hemen Al
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Feature Comparison Table -->
        <section class="py-16 bg-gray-50">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">Paket Karşılaştırması</h2>
                
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Özellik</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Temel</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-rose-600">Premium</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-amber-600">Özel Tasarım</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">Davetiye sayısı</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">1 etkinlik</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">Sınırsız (aynı çift)</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">Sınırsız</td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-600">Tema seçimi</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">Mevcut temalar</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">Tüm temalar</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">Özel tasarım</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">RSVP</td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span> Sınırsız</td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span> Sınırsız</td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span> Sınırsız</td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-600">Galeri</td>
                                <td class="px-6 py-4 text-center text-gray-400">—</td>
                                <td class="px-6 py-4 text-center text-gray-400">—</td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">Özel subdomain</td>
                                <td class="px-6 py-4 text-center text-gray-400">—</td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-600">Özel domain</td>
                                <td class="px-6 py-4 text-center text-gray-400">—</td>
                                <td class="px-6 py-4 text-center text-gray-400">—</td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">Çiçek modülü</td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-600">Hediye modülü</td>
                                <td class="px-6 py-4 text-center text-gray-400">—</td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">Sayfa içi analitik</td>
                                <td class="px-6 py-4 text-center text-gray-400">—</td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                                <td class="px-6 py-4 text-center"><span class="text-green-500">✓</span></td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-600">Destek</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">Standart</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">Öncelikli</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">VIP + Danışmanlık</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Guarantee Section -->
        <section class="py-16 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="p-8 rounded-3xl bg-gradient-to-br from-green-50 to-emerald-50 border border-green-100">
                    <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">14 Gün Para İade Garantisi</h3>
                    <p class="text-gray-600 max-w-xl mx-auto">
                        Satın aldığınız paketten memnun kalmazsanız, 14 gün içinde koşulsuz para iade garantisi sunuyoruz.
                        Hiçbir risk almadan deneyin!
                    </p>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-gray-900">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-white mb-6">Hazır mısınız?</h2>
                <p class="text-gray-400 text-lg mb-8">Temel paket ile hemen başlayın ve farkı görün.</p>
                <Link :href="route('register')" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-white text-gray-900 font-bold text-lg hover:bg-gray-100 transition-colors">
                    <span>Hemen Başla</span>
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </Link>
            </div>
        </section>
    </PublicLayout>
</template>
