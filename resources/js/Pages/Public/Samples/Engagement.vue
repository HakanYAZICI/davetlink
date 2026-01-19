<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

// Sample data
const event = {
    title: 'Elif & Can',
    date: '2025-05-20',
    time: '18:00',
    location: {
        name: 'Sunset Restaurant',
        address: 'Bağdat Caddesi No:456, Kadıköy, İstanbul'
    }
};

const formattedDate = '20 Mayıs 2025, Salı';
const formattedTime = '18:00';

// Countdown
const countdown = ref({ days: 161, hours: 8, minutes: 22, seconds: 15 });
let interval = null;
onMounted(() => {
    interval = setInterval(() => {
        countdown.value.seconds--;
        if (countdown.value.seconds < 0) { countdown.value.seconds = 59; countdown.value.minutes--; }
        if (countdown.value.minutes < 0) { countdown.value.minutes = 59; countdown.value.hours--; }
    }, 1000);
});
onUnmounted(() => clearInterval(interval));
</script>

<template>
    <Head title="Örnek Nişan Davetiyesi - Davetlink" />

    <div class="min-h-screen bg-gradient-to-b from-amber-50 to-orange-50">
        <!-- WhatsApp FAB -->
        <div class="fixed bottom-4 right-4 z-40">
            <button class="w-14 h-14 rounded-full bg-green-500 text-white shadow-lg flex items-center justify-center hover:scale-110 active:scale-95 transition-transform">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
            </button>
        </div>

        <div class="max-w-lg mx-auto px-4 py-6 pb-24">
            
            <!-- Hero Banner -->
            <div class="relative rounded-3xl overflow-hidden mb-6 shadow-xl">
                <div class="aspect-[3/4] sm:aspect-[4/5] bg-gradient-to-br from-amber-200 via-orange-100 to-yellow-100 flex items-center justify-center">
                    <div class="text-center p-6">
                        <div class="text-6xl mb-4">💍</div>
                        <p class="text-amber-700 font-medium text-sm">Çift Fotoğrafı</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white text-center">
                    <p class="text-xs uppercase tracking-widest mb-2 text-white/70">Nişan Davetiyesi</p>
                    <h1 class="text-3xl sm:text-4xl font-serif font-bold mb-2">{{ event.title }}</h1>
                    <p class="text-white/80">Nişan Törenimize Davetlisiniz</p>
                </div>
            </div>

            <!-- Date Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="h-px flex-1 bg-amber-200"></span>
                    <span class="text-amber-400">✨</span>
                    <span class="h-px flex-1 bg-amber-200"></span>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-gray-900 mb-1">{{ formattedDate }}</p>
                    <p class="text-lg text-gray-600">Saat {{ formattedTime }}</p>
                </div>
            </div>

            <!-- Countdown -->
            <div class="bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl p-6 mb-4 text-white shadow-lg">
                <p class="text-center text-sm uppercase tracking-wider mb-4 text-white/80">Nişana Kalan Süre</p>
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

            <!-- Location -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-900 mb-1">{{ event.location.name }}</h3>
                        <p class="text-gray-600 text-sm">{{ event.location.address }}</p>
                    </div>
                </div>
                <a href="#" class="mt-4 w-full flex items-center justify-center gap-2 py-3 bg-blue-600 text-white rounded-xl font-medium">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" /></svg>
                    <span>Yol Tarifi Al</span>
                </a>
            </div>

            <!-- RSVP -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <h3 class="text-xl font-bold text-gray-900 text-center mb-4">Katılım Bildirimi</h3>
                <form class="space-y-4">
                    <input type="text" placeholder="Adınız Soyadınız" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-amber-200 focus:border-amber-400">
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="status" class="peer sr-only" checked>
                            <div class="p-3 rounded-xl border-2 text-center peer-checked:border-green-500 peer-checked:bg-green-50 transition-all">
                                <div class="text-xl mb-1">✅</div>
                                <div class="text-xs font-medium">Geliyorum</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="status" class="peer sr-only">
                            <div class="p-3 rounded-xl border-2 text-center peer-checked:border-red-500 peer-checked:bg-red-50 transition-all">
                                <div class="text-xl mb-1">❌</div>
                                <div class="text-xs font-medium">Gelemiyorum</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="status" class="peer sr-only">
                            <div class="p-3 rounded-xl border-2 text-center peer-checked:border-yellow-500 peer-checked:bg-yellow-50 transition-all">
                                <div class="text-xl mb-1">🤔</div>
                                <div class="text-xs font-medium">Belki</div>
                            </div>
                        </label>
                    </div>
                    <button type="button" class="w-full py-4 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl font-bold text-lg">Yanıtı Gönder</button>
                </form>
            </div>

            <!-- Share -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <p class="text-center text-sm text-gray-500 mb-4">Bu daveti paylaş</p>
                <div class="flex justify-center gap-3">
                    <button class="w-12 h-12 rounded-full bg-green-500 text-white flex items-center justify-center">💬</button>
                    <button class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center">📘</button>
                    <button class="w-12 h-12 rounded-full bg-gray-800 text-white flex items-center justify-center">📋</button>
                    <button class="w-12 h-12 rounded-full bg-purple-600 text-white flex items-center justify-center">📱</button>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-gray-400 text-sm">
                <p>Davetlink ile oluşturuldu</p>
                <Link href="/" class="text-amber-500 font-medium hover:underline">Kendi davetiyeni oluştur →</Link>
            </div>
        </div>

        <!-- CTA Banner -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 p-4 shadow-lg z-30">
            <Link :href="route('register')" class="block w-full max-w-lg mx-auto py-4 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl font-bold text-center">
                Sen de Davetiye Oluştur — Ücretsiz
            </Link>
        </div>
    </div>
</template>
