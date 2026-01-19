<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    events: Array,
    stats: Object,
    packages: Array,
    userPlan: {
        type: String,
        default: 'temel'
    },
});

// Event type badges (Couple-focused)
const getEventTypeInfo = (type) => {
    const types = {
        'dugun': { label: 'Düğün', color: 'bg-rose-100 text-rose-700', icon: '💑' },
        'nisan': { label: 'Nişan', color: 'bg-pink-100 text-pink-700', icon: '💍' },
        'kina': { label: 'Kına Gecesi', color: 'bg-purple-100 text-purple-700', icon: '💃' },
        'bekarliga-veda': { label: 'Bekarlığa Veda', color: 'bg-amber-100 text-amber-700', icon: '🥂' },
    };
    return types[type] || { label: type, color: 'bg-gray-100 text-gray-700', icon: '💕' };
};

// Status colors
const getStatusInfo = (status) => {
    const statuses = {
        'published': { label: 'Yayında', color: 'bg-green-100 text-green-700 border-green-200' },
        'draft': { label: 'Taslak', color: 'bg-yellow-100 text-yellow-700 border-yellow-200' },
        'pending_payment': { label: 'Ödeme Bekleniyor', color: 'bg-orange-100 text-orange-700 border-orange-200' },
    };
    return statuses[status] || { label: status, color: 'bg-gray-100 text-gray-700 border-gray-200' };
};

// Package icon mapping
const getPackageIcon = (slug) => {
    const icons = {
        'ucretsiz': '📦',
        'temel': '🌱',
        'premium': '💎',
        'ozel-tasarim': '👑'
    };
    return icons[slug] || '📦';
};

// Format date in Turkish
const formatDate = (dateStr) => {
    const date = new Date(dateStr);
    const months = ['Oca', 'Şub', 'Mar', 'Nis', 'May', 'Haz', 'Tem', 'Ağu', 'Eyl', 'Eki', 'Kas', 'Ara'];
    return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
};

// Days until event
const daysUntil = (dateStr) => {
    const eventDate = new Date(dateStr);
    const today = new Date();
    const diff = Math.ceil((eventDate - today) / (1000 * 60 * 60 * 24));
    return diff;
};

// Filter packages for upgrade (only show higher value plans OR current plan)
const availablePackages = computed(() => {
    // Find current plan
    const currentPlan = props.packages.find(p => p.slug === props.userPlan);
    const currentPrice = currentPlan ? parseFloat(currentPlan.price) : 0;

    return props.packages.filter(pkg => {
        // Show if price is higher than current plan OR it is the current plan
        const pkgPrice = parseFloat(pkg.price);
        return pkgPrice > currentPrice || pkg.slug === props.userPlan;
    });
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Hoş Geldiniz! 💕</h2>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">Düğün ve nişan davetiyelerinizi buradan yönetebilirsiniz</p>
                </div>
                <Link :href="route('events.create')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-rose-500 to-pink-600 text-white rounded-xl hover:from-rose-600 hover:to-pink-700 transition-all font-medium shadow-lg shadow-rose-200 dark:shadow-none">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Yeni Davetiye Oluştur
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <!-- Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Total Events -->
                    <div class="bg-gradient-to-br from-violet-500 to-purple-600 rounded-2xl p-6 text-white shadow-xl shadow-violet-200 dark:shadow-none">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-violet-100 text-sm font-medium">Toplam Davetiye</p>
                                <p class="text-4xl font-bold mt-2">{{ stats?.total_events || 0 }}</p>
                            </div>
                            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-3xl">🎉</span>
                            </div>
                        </div>
                    </div>

                    <!-- Total Guests -->
                    <div class="bg-gradient-to-br from-blue-500 to-cyan-600 rounded-2xl p-6 text-white shadow-xl shadow-blue-200 dark:shadow-none">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100 text-sm font-medium">Toplam Davetimiz</p>
                                <p class="text-4xl font-bold mt-2">{{ stats?.total_guests || 0 }}</p>
                            </div>
                            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-3xl">👥</span>
                            </div>
                        </div>
                    </div>

                    <!-- Confirmed Guests -->
                    <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl p-6 text-white shadow-xl shadow-emerald-200 dark:shadow-none">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-emerald-100 text-sm font-medium">Katılacak</p>
                                <p class="text-4xl font-bold mt-2">{{ stats?.confirmed_guests || 0 }}</p>
                            </div>
                            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-3xl">✅</span>
                            </div>
                        </div>
                    </div>

                    <!-- Photos -->
                    <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl p-6 text-white shadow-xl shadow-amber-200 dark:shadow-none">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-amber-100 text-sm font-medium">Fotoğraflar</p>
                                <p class="text-4xl font-bold mt-2">{{ stats?.total_photos || 0 }}</p>
                            </div>
                            <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center">
                                <span class="text-3xl">📸</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Events List -->
                <div class="bg-white/80 backdrop-blur-xl dark:bg-gray-800/80 rounded-2xl shadow-xl border border-white/20 overflow-hidden">
                    <div class="p-6 border-b border-gray-100/50 dark:border-gray-700/50">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Davetiyelerim</h3>
                    </div>

                    <div v-if="!events || events.length === 0" class="p-12 text-center">
                        <div class="w-20 h-20 mx-auto bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                            <span class="text-4xl">💌</span>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Henüz davetiye yok</h4>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">İlk davetiyelizi oluşturarak başlayın!</p>
                        <Link :href="route('events.create')" class="inline-flex items-center gap-2 px-6 py-3 bg-rose-600 text-white rounded-xl hover:bg-rose-700 transition-colors font-medium">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Davetiye Oluştur
                        </Link>
                    </div>

                    <div v-else class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div v-for="event in events" :key="event.id" class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <!-- Event Info -->
                                <div class="flex items-start gap-4">
                                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-rose-100 to-pink-100 dark:from-rose-900/30 dark:to-pink-900/30 flex items-center justify-center flex-shrink-0">
                                        <span class="text-2xl">{{ getEventTypeInfo(event.type).icon }}</span>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h4 class="text-lg font-bold text-gray-900 dark:text-white">{{ event.title }}</h4>
                                            <span :class="getStatusInfo(event.status).color" class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium border">
                                                {{ getStatusInfo(event.status).label }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-4 mt-1 text-sm text-gray-500 dark:text-gray-400">
                                            <span class="flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                {{ formatDate(event.date) }}
                                            </span>
                                            <span :class="daysUntil(event.date) > 0 ? 'text-emerald-600' : 'text-gray-400'" class="font-medium">
                                                {{ daysUntil(event.date) > 0 ? daysUntil(event.date) + ' gün kaldı' : 'Gerçekleşti' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Stats -->
                                <div class="flex items-center gap-6 text-sm">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ event.guests_count || 0 }}</div>
                                        <div class="text-gray-500 dark:text-gray-400">Davetli</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ event.photos_count || 0 }}</div>
                                        <div class="text-gray-500 dark:text-gray-400">Fotoğraf</div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center gap-2">
                                    <Link
                                        v-if="$page.props.userPlan === 'temel'"
                                        :href="route('events.edit', event.id)"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-lg hover:from-rose-600 hover:to-pink-600 transition-colors text-sm font-medium"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        Davetiyeyi Düzenle
                                    </Link>
                                    <template v-else>
                                        <a :href="route('invitation.show', event.slug)" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors text-sm font-medium">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Görüntüle
                                        </a>
                                        <Link
                                            :href="route('builder.themes', event.id)"
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 rounded-lg hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-colors text-sm font-medium"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6" />
                                            </svg>
                                            Tema Seçimi
                                        </Link>
                                        <Link
                                            v-if="$page.props.userPlan === 'ozel-tasarim'"
                                            :href="route('builder.studio', event.id)"
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-lg hover:from-rose-600 hover:to-pink-600 transition-colors text-sm font-medium"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                            Özel Tasarım (Studio)
                                        </Link>
                                        <Link :href="route('guests.index')" class="inline-flex items-center gap-2 px-4 py-2 bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 rounded-lg hover:bg-rose-100 dark:hover:bg-rose-900/50 transition-colors text-sm font-medium">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                            Davetliler
                                        </Link>
                                        <Link :href="route('album.index')" class="inline-flex items-center gap-2 px-4 py-2 bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/50 transition-colors text-sm font-medium">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            Albüm
                                        </Link>
                                        <Link :href="route('events.analytics', event.id)" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition-colors text-sm font-medium">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                            </svg>
                                            Analitik
                                        </Link>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Current Plan & Upgrade Section -->
                <div class="bg-white/80 backdrop-blur-xl dark:bg-gray-800/80 rounded-2xl shadow-xl border border-white/20 overflow-hidden">
                    <div class="p-6 border-b border-white/20 bg-gradient-to-r from-rose-500 to-pink-600">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-bold text-white">Davetiye Paketiniz</h3>
                                <p class="text-rose-100 text-sm mt-1">Çiftiniz için daha fazla özellik ekleyin</p>
                            </div>
                            <div class="px-4 py-2 bg-white/20 rounded-xl">
                                <span class="text-white font-bold text-lg">
                                    {{ userPlan === 'temel' ? '🌱 Temel' : userPlan === 'premium' ? '💎 Premium' : '👑 Özel Tasarım' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Dynamic Packages from Database -->
                            <div v-for="pkg in availablePackages" :key="pkg.id"
                                 :class="userPlan === pkg.slug ? 'border-rose-500 ring-2 ring-rose-200' : 'border-gray-200 dark:border-gray-700'"
                                 class="border-2 rounded-2xl p-6 transition-colors relative">
                                
                                <div v-if="userPlan === pkg.slug" class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                                    <span class="bg-rose-500 text-white text-xs font-bold px-3 py-1 rounded-full">PAKETİNİZ</span>
                                </div>
                                <div v-else-if="pkg.is_popular" class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                                    <span class="bg-gradient-to-r from-rose-500 to-pink-600 text-white text-xs font-bold px-3 py-1 rounded-full">EN POPÜLER</span>
                                </div>
                                <div class="text-center mb-6">
                                    <span class="text-4xl">{{ getPackageIcon(pkg.slug) }}</span>
                                    <h4 class="text-xl font-bold text-gray-900 dark:text-white mt-3">{{ pkg.name }}</h4>
                                    <div class="mt-2">
                                        <span class="text-3xl font-bold text-gray-900 dark:text-white">
                                            {{ pkg.price > 0 ? '₺' + pkg.price : 'Ücretsiz' }}
                                        </span>
                                    </div>
                                </div>
                                <ul v-if="pkg.features" class="space-y-3 mb-6">
                                    <li v-for="(feature, idx) in pkg.features" :key="idx" class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                                        <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                        {{ feature }}
                                    </li>
                                </ul>
                                
                                <button v-if="userPlan === pkg.slug" disabled class="w-full py-2.5 bg-gray-100 text-gray-500 rounded-xl font-bold border border-gray-200 cursor-default">
                                    Paketiniz
                                </button>
                                <Link v-else :href="'/upgrade?plan=' + pkg.slug" class="block w-full py-2.5 bg-gradient-to-r from-rose-500 to-pink-600 text-white rounded-xl font-medium hover:from-rose-600 hover:to-pink-700 transition-colors shadow-lg shadow-rose-200 dark:shadow-none text-center">
                                    Yükselt
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
