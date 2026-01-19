<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted, onUnmounted } from 'vue';

defineProps({
    canLogin: { type: Boolean, default: false },
    canRegister: { type: Boolean, default: false },
});

const page = usePage();
const seoPages = computed(() => page.props.seoPages || {});
const landingUrl = (key, fallback) => {
    const slug = seoPages.value?.[key]?.slug;
    return slug ? `/${slug}` : fallback;
};

const weddingUrl = computed(() => landingUrl('landing.wedding', '/dugun-davetiyesi'));
const engagementUrl = computed(() => landingUrl('landing.engagement', '/nisan-davetiyesi'));
const hennaUrl = computed(() => landingUrl('landing.henna', '/kina-davetiyesi'));
const bachelorUrl = computed(() => landingUrl('landing.bachelor', '/bekarliga-veda-davetiyesi'));

const isScrolled = ref(false);
const isMobileMenuOpen = ref(false);

const handleScroll = () => {
    isScrolled.value = window.scrollY > 50;
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};
</script>

<template>
    <div class="min-h-screen bg-gray-50 text-gray-900 font-sans selection:bg-rose-500 selection:text-white flex flex-col justify-between">
        <!-- Navigation -->
        <nav :class="`fixed w-full z-50 transition-all duration-300 ${isScrolled ? 'bg-white/95 backdrop-blur-xl shadow-lg shadow-gray-200/50' : 'bg-transparent'}`">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center">
                        <Link href="/" class="flex items-center gap-2 group">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-500 to-orange-400 flex items-center justify-center text-white font-bold text-2xl group-hover:scale-105 group-hover:rotate-3 transition-all shadow-lg shadow-rose-500/30">
                                D
                            </div>
                            <span :class="`text-2xl font-bold transition-colors ${isScrolled ? 'text-gray-900' : 'text-white'}`">
                                davetlink
                            </span>
                        </Link>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center gap-6">
                        <Link :href="weddingUrl" :class="`font-medium transition-all hover:text-rose-500 ${isScrolled ? 'text-gray-600' : 'text-white/80 hover:text-white'}`">Düğün</Link>
                        <Link :href="engagementUrl" :class="`font-medium transition-all hover:text-rose-500 ${isScrolled ? 'text-gray-600' : 'text-white/80 hover:text-white'}`">Nişan</Link>
                        <Link :href="hennaUrl" :class="`font-medium transition-all hover:text-rose-500 ${isScrolled ? 'text-gray-600' : 'text-white/80 hover:text-white'}`">Kına</Link>
                        <Link :href="bachelorUrl" :class="`font-medium transition-all hover:text-rose-500 ${isScrolled ? 'text-gray-600' : 'text-white/80 hover:text-white'}`">Bekarlığa Veda</Link>
                        <Link :href="route('public.pricing')" :class="`font-medium transition-all hover:text-rose-500 ${isScrolled ? 'text-gray-600' : 'text-white/80 hover:text-white'}`">Fiyatlar</Link>
                    </div>

                    <div class="flex items-center gap-3">
                        <Link :href="route('login')" :class="`hidden sm:block font-medium transition-all ${isScrolled ? 'text-gray-600 hover:text-rose-500' : 'text-white/80 hover:text-white'}`">
                            Giriş Yap
                        </Link>
                        <Link :href="route('register')" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-rose-500 to-orange-500 text-white font-medium hover:shadow-lg hover:shadow-rose-500/30 transition-all transform hover:-translate-y-0.5 hover:scale-105">
                            Üye Ol
                        </Link>
                        
                        <!-- Mobile Menu Button -->
                        <button @click="toggleMobileMenu" class="md:hidden p-2 rounded-lg" :class="isScrolled ? 'text-gray-600' : 'text-white'">
                            <svg v-if="!isMobileMenuOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg v-else class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div v-show="isMobileMenuOpen" class="md:hidden bg-white/95 backdrop-blur-xl border-t border-gray-100 shadow-lg">
                <div class="px-4 py-4 space-y-2">
                    <Link :href="weddingUrl" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-rose-600 font-medium transition-colors">Düğün Davetiyesi</Link>
                    <Link :href="engagementUrl" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-rose-600 font-medium transition-colors">Nişan Davetiyesi</Link>
                    <Link :href="hennaUrl" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-rose-600 font-medium transition-colors">Kına Davetiyesi</Link>
                    <Link :href="bachelorUrl" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-rose-600 font-medium transition-colors">Bekarlığa Veda</Link>
                    <Link :href="route('public.pricing')" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-rose-50 hover:text-rose-600 font-medium transition-colors">Fiyatlar</Link>
                    <div class="pt-2 border-t border-gray-100">
                        <Link :href="route('login')" class="block px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-50 font-medium transition-colors">Giriş Yap</Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow">
            <slot />
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white pt-20 pb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16">
                    <div class="col-span-2 md:col-span-1">
                        <Link href="/" class="flex items-center gap-2 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-rose-500 to-orange-400 flex items-center justify-center text-white font-bold text-xl">
                                D
                            </div>
                            <span class="text-xl font-bold text-white">
                                davetlink
                            </span>
                        </Link>
                        <p class="text-gray-400 text-sm leading-relaxed mb-6">
                            Özel günleriniz için modern, güvenilir ve etkileyici dijital çözümler.
                        </p>
                        <div class="flex gap-3">
                            <a href="#" class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white/60 hover:bg-rose-500 hover:text-white transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="font-bold text-white mb-6">Platform</h4>
                        <ul class="space-y-3 text-sm">
                            <li><Link :href="route('public.how-it-works')" class="text-gray-400 hover:text-rose-400 transition-colors">Nasıl Çalışır?</Link></li>
                            <li><Link :href="route('public.features')" class="text-gray-400 hover:text-rose-400 transition-colors">Özellikler</Link></li>
                            <li><Link :href="route('public.pricing')" class="text-gray-400 hover:text-rose-400 transition-colors">Fiyatlandırma</Link></li>
                            <li><Link :href="route('public.faq')" class="text-gray-400 hover:text-rose-400 transition-colors">SSS</Link></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-white mb-6">Davetiyeler</h4>
                        <ul class="space-y-3 text-sm">
                            <li><Link :href="weddingUrl" class="text-gray-400 hover:text-rose-400 transition-colors">Düğün Davetiyesi</Link></li>
                            <li><Link :href="engagementUrl" class="text-gray-400 hover:text-rose-400 transition-colors">Nişan Davetiyesi</Link></li>
                            <li><Link :href="hennaUrl" class="text-gray-400 hover:text-rose-400 transition-colors">Kına Davetiyesi</Link></li>
                            <li><Link :href="bachelorUrl" class="text-gray-400 hover:text-rose-400 transition-colors">Bekarlığa Veda</Link></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-white mb-6">Kurumsal</h4>
                        <ul class="space-y-3 text-sm">
                            <li><Link :href="route('public.about')" class="text-gray-400 hover:text-rose-400 transition-colors">Hakkımızda</Link></li>
                            <li><Link :href="route('public.contact')" class="text-gray-400 hover:text-rose-400 transition-colors">İletişim</Link></li>
                            <li><Link :href="route('public.privacy')" class="text-gray-400 hover:text-rose-400 transition-colors">Gizlilik Politikası</Link></li>
                            <li><Link :href="route('public.terms')" class="text-gray-400 hover:text-rose-400 transition-colors">Kullanım Koşulları</Link></li>
                        </ul>
                    </div>
                </div>
                
                <div class="pt-8 border-t border-gray-800 text-center">
                    <p class="text-gray-500 text-sm mb-2">&copy; {{ new Date().getFullYear() }} <Link href="/" class="hover:text-rose-400">davetlink.tr</Link> — Tüm hakları saklıdır.</p>
                    <p class="text-gray-600 text-sm">
                        <a href="https://hakanyazici.com" target="_blank" rel="noopener noreferrer" class="text-rose-400 hover:text-rose-300 transition-colors">
                            Bir Hakan Yazıcı Dijital Ajans Ürünüdür
                        </a>
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>
