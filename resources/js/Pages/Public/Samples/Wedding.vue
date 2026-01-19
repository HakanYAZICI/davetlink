<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

// Sample data for demo
const event = {
    title: 'Ayşe & Mehmet',
    type: 'dugun',
    date: '2025-06-15',
    time: '19:00',
    location: {
        name: 'Grand Ballroom Hotel',
        address: 'Atatürk Caddesi No:123, Kadıköy, İstanbul'
    }
};

const formattedDate = '15 Haziran 2025, Pazar';
const formattedTime = '19:00';

// Countdown (sample)
const countdown = ref({ days: 187, hours: 14, minutes: 32, seconds: 45 });
let interval = null;
onMounted(() => {
    interval = setInterval(() => {
        countdown.value.seconds--;
        if (countdown.value.seconds < 0) {
            countdown.value.seconds = 59;
            countdown.value.minutes--;
        }
        if (countdown.value.minutes < 0) {
            countdown.value.minutes = 59;
            countdown.value.hours--;
        }
    }, 1000);
});
onUnmounted(() => clearInterval(interval));

const activeTab = ref('iban');
const showRsvpSuccess = ref(false);
const submitRsvp = () => {
    showRsvpSuccess.value = true;
    setTimeout(() => showRsvpSuccess.value = false, 3000);
};
</script>

<template>
    <Head title="Örnek Düğün Davetiyesi - Davetlink" />

    <!-- Mobile-first container -->
    <div class="min-h-screen bg-gradient-to-b from-rose-50 to-amber-50">
        <!-- Floating action button (demo) -->
        <div class="fixed bottom-4 right-4 z-40 flex flex-col gap-2">
            <button class="w-14 h-14 rounded-full bg-green-500 text-white shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition-transform">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            </button>
        </div>

        <!-- Main content - Mobile optimized -->
        <div class="max-w-lg mx-auto px-4 py-6 pb-24">
            
            <!-- Banner/Hero - Wedding Photo Placeholder -->
            <div class="relative rounded-3xl overflow-hidden mb-6 shadow-xl">
                <div class="aspect-[3/4] sm:aspect-[4/5] bg-gradient-to-br from-rose-200 via-pink-100 to-amber-100 flex items-center justify-center">
                    <div class="text-center p-6">
                        <div class="text-6xl mb-4">💒</div>
                        <p class="text-rose-600 font-medium text-sm">Çift Fotoğrafı</p>
                    </div>
                </div>
                
                <!-- Overlay content -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white text-center">
                    <p class="text-xs uppercase tracking-widest mb-2 text-white/70">Düğün Davetiyesi</p>
                    <h1 class="text-3xl sm:text-4xl font-serif font-bold mb-2">{{ event.title }}</h1>
                    <p class="text-white/80">Evlilik Törenimize Davetlisiniz</p>
                </div>
            </div>

            <!-- Date & Time Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="h-px flex-1 bg-rose-200"></span>
                    <span class="text-rose-400">💍</span>
                    <span class="h-px flex-1 bg-rose-200"></span>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-gray-900 mb-1">{{ formattedDate }}</p>
                    <p class="text-lg text-gray-600">Saat {{ formattedTime }}</p>
                </div>
            </div>

            <!-- Countdown Timer - Mobile optimized -->
            <div class="bg-gradient-to-r from-rose-500 to-pink-500 rounded-2xl p-6 mb-4 text-white shadow-lg">
                <p class="text-center text-sm uppercase tracking-wider mb-4 text-white/80">Düğüne Kalan Süre</p>
                <div class="grid grid-cols-4 gap-2 text-center">
                    <div class="bg-white/20 rounded-xl p-3">
                        <div class="text-2xl sm:text-3xl font-bold">{{ countdown.days }}</div>
                        <div class="text-xs uppercase">Gün</div>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <div class="text-2xl sm:text-3xl font-bold">{{ countdown.hours }}</div>
                        <div class="text-xs uppercase">Saat</div>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <div class="text-2xl sm:text-3xl font-bold">{{ countdown.minutes }}</div>
                        <div class="text-xs uppercase">Dakika</div>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <div class="text-2xl sm:text-3xl font-bold tabular-nums">{{ String(countdown.seconds).padStart(2, '0') }}</div>
                        <div class="text-xs uppercase">Saniye</div>
                    </div>
                </div>
            </div>

            <!-- Location Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-gray-900 mb-1">{{ event.location.name }}</h3>
                        <p class="text-gray-600 text-sm">{{ event.location.address }}</p>
                    </div>
                </div>
                <a href="#" class="mt-4 w-full flex items-center justify-center gap-2 py-3 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 active:scale-95 transition-all">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                    <span>Yol Tarifi Al</span>
                </a>
            </div>

            <!-- RSVP Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <h3 class="text-xl font-bold text-gray-900 text-center mb-4">Katılım Durumu (LCV)</h3>
                
                <div v-if="showRsvpSuccess" class="p-4 bg-green-100 text-green-700 rounded-xl mb-4 text-center">
                    ✅ Yanıtınız alındı, teşekkürler!
                </div>

                <form v-else @submit.prevent="submitRsvp" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Adınız Soyadınız</label>
                        <input type="text" placeholder="Örn: Ali Yılmaz" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-400 transition-colors" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Katılım Durumunuz</label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="attending" class="peer sr-only" checked>
                                <div class="p-3 rounded-xl border-2 text-center peer-checked:border-green-500 peer-checked:bg-green-50 transition-all">
                                    <div class="text-xl mb-1">✅</div>
                                    <div class="text-xs font-medium">Geliyorum</div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="not_attending" class="peer sr-only">
                                <div class="p-3 rounded-xl border-2 text-center peer-checked:border-red-500 peer-checked:bg-red-50 transition-all">
                                    <div class="text-xl mb-1">❌</div>
                                    <div class="text-xs font-medium">Gelemiyorum</div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="status" value="maybe" class="peer sr-only">
                                <div class="p-3 rounded-xl border-2 text-center peer-checked:border-yellow-500 peer-checked:bg-yellow-50 transition-all">
                                    <div class="text-xl mb-1">🤔</div>
                                    <div class="text-xs font-medium">Belki</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kaç Kişi Geleceksiniz?</label>
                        <select class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-400">
                            <option>1 Kişi</option>
                            <option>2 Kişi</option>
                            <option>3 Kişi</option>
                            <option>4+ Kişi</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold text-lg hover:shadow-lg active:scale-[0.98] transition-all">
                        Yanıtı Gönder
                    </button>
                </form>
            </div>

            <!-- Share Buttons -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <p class="text-center text-sm text-gray-500 mb-4">Bu daveti paylaş</p>
                <div class="flex justify-center gap-3">
                    <button class="w-12 h-12 rounded-full bg-green-500 text-white flex items-center justify-center hover:scale-110 active:scale-95 transition-transform">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                    </button>
                    <button class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center hover:scale-110 active:scale-95 transition-transform">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </button>
                    <button class="w-12 h-12 rounded-full bg-gray-800 text-white flex items-center justify-center hover:scale-110 active:scale-95 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                    </button>
                    <button class="w-12 h-12 rounded-full bg-purple-600 text-white flex items-center justify-center hover:scale-110 active:scale-95 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    </button>
                </div>
            </div>

            <!-- Gifts Section -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <h3 class="text-xl font-bold text-gray-900 text-center mb-4">Hediye & Çiçek</h3>
                
                <div class="flex justify-center border-b border-gray-100 mb-4">
                    <button @click="activeTab = 'iban'" :class="activeTab === 'iban' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition-colors">IBAN</button>
                    <button @click="activeTab = 'flower'" :class="activeTab === 'flower' ? 'border-rose-500 text-rose-600' : 'border-transparent text-gray-500'" class="px-4 py-2 text-sm font-medium border-b-2 transition-colors">Çiçek</button>
                </div>

                <div v-if="activeTab === 'iban'" class="text-center">
                    <p class="text-gray-600 text-sm mb-2">Ziraat Bankası</p>
                    <p class="text-gray-900 font-medium mb-2">Ayşe Yılmaz</p>
                    <div class="bg-gray-50 p-3 rounded-xl font-mono text-sm select-all">
                        TR12 3456 7890 1234 5678 9012 34
                    </div>
                    <p class="text-xs text-gray-400 mt-2">Kopyalamak için üzerine tıklayın</p>
                </div>

                <div v-if="activeTab === 'flower'" class="space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-4 border-2 border-rose-200 rounded-xl text-center bg-rose-50">
                            <div class="text-3xl mb-2">💐</div>
                            <div class="font-bold text-gray-900">Gelin Buketi</div>
                            <div class="text-sm text-gray-500">500₺</div>
                        </div>
                        <div class="p-4 border-2 border-gray-200 rounded-xl text-center">
                            <div class="text-3xl mb-2">🌿</div>
                            <div class="font-bold text-gray-900">Çelenk</div>
                            <div class="text-sm text-gray-500">1.500₺</div>
                        </div>
                    </div>
                    <button class="w-full py-3 bg-green-600 text-white rounded-xl font-medium">Çiçek Gönder</button>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-2 gap-3 mb-6">
                <button class="flex items-center justify-center gap-2 py-4 bg-amber-500 text-white rounded-xl font-medium hover:bg-amber-600 active:scale-95 transition-all">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <span>Takvime Ekle</span>
                </button>
                <button class="flex items-center justify-center gap-2 py-4 bg-rose-500 text-white rounded-xl font-medium hover:bg-rose-600 active:scale-95 transition-all">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                    <span>Hatırlat</span>
                </button>
            </div>

            <!-- Footer -->
            <div class="text-center text-gray-400 text-sm">
                <p>Davetlink ile oluşturuldu</p>
                <Link href="/" class="text-rose-500 font-medium hover:underline">Kendi davetiyeni oluştur →</Link>
            </div>
        </div>

        <!-- CTA Banner - Fixed bottom for demo -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 p-4 shadow-lg z-30">
            <Link :href="route('register')" class="block w-full max-w-lg mx-auto py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold text-center hover:shadow-lg active:scale-[0.98] transition-all">
                Sen de Davetiye Oluştur — Ücretsiz
            </Link>
        </div>
    </div>
</template>
