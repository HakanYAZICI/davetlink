<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    stats: Object,
    pendingItems: Array,
});

const activeTab = ref('photos');
</script>

<template>
    <Head title="Moderatör Paneli" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Moderatör Paneli 🛡️</h2>
                    <p class="text-gray-500 text-sm mt-1">İçerikleri inceleyin ve onaylayın</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-amber-100 text-amber-700 rounded-xl font-medium">
                        <span class="w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span>
                        {{ stats?.pending_count || 17 }} bekleyen
                    </span>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <!-- Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Pending Photos -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">Bekleyen Fotoğraf</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ stats?.pending_photos || 12 }}</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">📸</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-purple-500 h-2 rounded-full" style="width: 30%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Texts -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">Metin Kontrolü</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ stats?.pending_texts || 3 }}</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">📝</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: 15%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Reports -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">Raporlar</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ stats?.reports || 2 }}</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">🚨</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-red-500 h-2 rounded-full" style="width: 10%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Today Approved -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 hover:shadow-xl transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm font-medium">Bugün Onaylanan</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ stats?.approved_today || 24 }}</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <span class="text-2xl">✅</span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Hızlı İşlemler</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <button 
                            @click="activeTab = 'photos'"
                            :class="activeTab === 'photos' ? 'bg-purple-600 text-white shadow-lg shadow-purple-200' : 'bg-purple-50 text-purple-700 hover:bg-purple-100'"
                            class="p-4 rounded-xl transition-all flex flex-col items-center gap-2"
                        >
                            <span class="text-2xl">📸</span>
                            <span class="font-medium">Fotoğraf Onayı</span>
                            <span class="text-xs opacity-70">12 bekliyor</span>
                        </button>
                        <button 
                            @click="activeTab = 'texts'"
                            :class="activeTab === 'texts' ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'bg-blue-50 text-blue-700 hover:bg-blue-100'"
                            class="p-4 rounded-xl transition-all flex flex-col items-center gap-2"
                        >
                            <span class="text-2xl">📝</span>
                            <span class="font-medium">Metin Kontrolü</span>
                            <span class="text-xs opacity-70">3 bekliyor</span>
                        </button>
                        <button 
                            @click="activeTab = 'reports'"
                            :class="activeTab === 'reports' ? 'bg-red-600 text-white shadow-lg shadow-red-200' : 'bg-red-50 text-red-700 hover:bg-red-100'"
                            class="p-4 rounded-xl transition-all flex flex-col items-center gap-2"
                        >
                            <span class="text-2xl">🚨</span>
                            <span class="font-medium">Raporlananlar</span>
                            <span class="text-xs opacity-70">2 bekliyor</span>
                        </button>
                        <button 
                            @click="activeTab = 'events'"
                            :class="activeTab === 'events' ? 'bg-amber-600 text-white shadow-lg shadow-amber-200' : 'bg-amber-50 text-amber-700 hover:bg-amber-100'"
                            class="p-4 rounded-xl transition-all flex flex-col items-center gap-2"
                        >
                            <span class="text-2xl">📅</span>
                            <span class="font-medium">Etkinlikler</span>
                            <span class="text-xs opacity-70">Hepsini gör</span>
                        </button>
                    </div>
                </div>

                <!-- Content Review Area -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-900">
                            {{ activeTab === 'photos' ? 'Fotoğraf İnceleme' : activeTab === 'texts' ? 'Metin İnceleme' : activeTab === 'reports' ? 'Raporlanan İçerikler' : 'Etkinlikler' }}
                        </h3>
                        <div class="flex gap-2">
                            <button class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition-colors">
                                Tümünü Onayla
                            </button>
                        </div>
                    </div>
                    
                    <!-- Photo Review Grid -->
                    <div v-if="activeTab === 'photos'" class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div v-for="i in 8" :key="i" class="relative group">
                                <div class="aspect-square bg-gray-200 rounded-xl overflow-hidden">
                                    <div class="w-full h-full bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center text-4xl text-gray-500">
                                        📷
                                    </div>
                                </div>
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex items-center justify-center gap-2">
                                    <button class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </button>
                                    <button class="w-10 h-10 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </div>
                                <p class="text-xs text-gray-500 mt-2 truncate">Düğün Fotoğrafı #{{ i }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Text Review -->
                    <div v-else-if="activeTab === 'texts'" class="divide-y divide-gray-100">
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Düğün Davetiyesi Metni</p>
                                    <p class="text-gray-600 mt-2 text-sm">"Hayatımızın en güzel gününde sizleri aramızda görmekten mutluluk duyarız..."</p>
                                    <p class="text-xs text-gray-400 mt-2">Ahmet & Zeynep • 2 saat önce</p>
                                </div>
                                <div class="flex gap-2 ml-4">
                                    <button class="px-3 py-1.5 bg-green-100 text-green-700 rounded-lg text-sm font-medium hover:bg-green-200 transition-colors">Onayla</button>
                                    <button class="px-3 py-1.5 bg-red-100 text-red-700 rounded-lg text-sm font-medium hover:bg-red-200 transition-colors">Reddet</button>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Nişan Duyurusu</p>
                                    <p class="text-gray-600 mt-2 text-sm">"Sevgili dostlarımız, nişanlandığımızı müjdelemekten büyük mutluluk duyuyoruz..."</p>
                                    <p class="text-xs text-gray-400 mt-2">Mehmet & Ayşe • 5 saat önce</p>
                                </div>
                                <div class="flex gap-2 ml-4">
                                    <button class="px-3 py-1.5 bg-green-100 text-green-700 rounded-lg text-sm font-medium hover:bg-green-200 transition-colors">Onayla</button>
                                    <button class="px-3 py-1.5 bg-red-100 text-red-700 rounded-lg text-sm font-medium hover:bg-red-200 transition-colors">Reddet</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reports -->
                    <div v-else-if="activeTab === 'reports'" class="divide-y divide-gray-100">
                        <div class="p-6 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center text-xl">🚨</div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">Uygunsuz Fotoğraf Şikayeti</p>
                                    <p class="text-gray-600 mt-1 text-sm">Kullanıcı bu fotoğrafın uygunsuz içerik barındırdığını bildirdi.</p>
                                    <p class="text-xs text-gray-400 mt-2">4 kez raporlandı</p>
                                </div>
                                <div class="flex gap-2">
                                    <button class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition-colors">Kaldır</button>
                                    <button class="px-3 py-1.5 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors">Reddet</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Events List -->
                    <div v-else class="p-6 text-center text-gray-500">
                        <p>Tüm etkinlikleri görüntülemek için Admin Paneli'ni kullanın.</p>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
