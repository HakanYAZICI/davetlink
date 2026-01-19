<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

const formattedDate = '8 Haziran 2025, Pazar';
const countdown = ref({ days: 180, hours: 10, minutes: 30, seconds: 45 });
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
    <Head title="Örnek Sünnet Davetiyesi - Davetlink" />

    <div class="min-h-screen bg-gradient-to-b from-blue-50 to-sky-100">
        <div class="max-w-lg mx-auto px-4 py-6 pb-24">
            
            <!-- Hero -->
            <div class="relative rounded-3xl overflow-hidden mb-6 shadow-xl">
                <div class="aspect-[3/4] bg-gradient-to-br from-blue-200 via-sky-100 to-white flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-7xl mb-2">🎊</div>
                        <p class="text-blue-600 font-medium">Fotoğraf Alanı</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 via-transparent to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white text-center">
                    <p class="text-xs uppercase tracking-widest mb-2">Sünnet Düğünü Davetiyesi</p>
                    <h1 class="text-3xl font-bold mb-2">Küçük Beyefendi Yusuf</h1>
                    <p class="text-white/80">Sünnet Düğünümüze Davetlisiniz</p>
                </div>
            </div>

            <!-- Date -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4 text-center">
                <div class="text-blue-400 text-2xl mb-2">🎉</div>
                <p class="text-2xl font-bold text-gray-900">{{ formattedDate }}</p>
                <p class="text-lg text-gray-600">Saat 18:00</p>
            </div>

            <!-- Countdown -->
            <div class="bg-gradient-to-r from-blue-500 to-sky-500 rounded-2xl p-6 mb-4 text-white">
                <p class="text-center text-sm mb-4 text-white/80">Düğüne Kalan Süre</p>
                <div class="grid grid-cols-4 gap-2 text-center">
                    <div class="bg-white/20 rounded-xl p-3">
                        <div class="text-2xl font-bold">{{ countdown.days }}</div>
                        <div class="text-xs">GÜN</div>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <div class="text-2xl font-bold">{{ countdown.hours }}</div>
                        <div class="text-xs">SAAT</div>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <div class="text-2xl font-bold">{{ countdown.minutes }}</div>
                        <div class="text-xs">DAKİKA</div>
                    </div>
                    <div class="bg-white/20 rounded-xl p-3">
                        <div class="text-2xl font-bold tabular-nums">{{ String(countdown.seconds).padStart(2, '0') }}</div>
                        <div class="text-xs">SANİYE</div>
                    </div>
                </div>
            </div>

            <!-- Location -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <h3 class="font-bold text-gray-900 mb-1">📍 Mavi Salon Düğün Salonu</h3>
                <p class="text-gray-600 text-sm mb-4">Atatürk Caddesi No:50, Üsküdar, İstanbul</p>
                <a href="#" class="w-full flex items-center justify-center gap-2 py-3 bg-blue-600 text-white rounded-xl font-medium">Yol Tarifi Al</a>
            </div>

            <!-- RSVP -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <h3 class="text-xl font-bold text-center mb-4">Katılım Durumunuz</h3>
                <input type="text" placeholder="Adınız Soyadınız" class="w-full px-4 py-3 rounded-xl border mb-3">
                <div class="grid grid-cols-3 gap-2 mb-4">
                    <div class="p-3 rounded-xl border-2 border-green-500 bg-green-50 text-center">
                        <div class="text-xl mb-1">✅</div>
                        <div class="text-xs font-medium">Geliyorum</div>
                    </div>
                    <div class="p-3 rounded-xl border-2 text-center">
                        <div class="text-xl mb-1">❌</div>
                        <div class="text-xs font-medium">Gelemiyorum</div>
                    </div>
                    <div class="p-3 rounded-xl border-2 text-center">
                        <div class="text-xl mb-1">🤔</div>
                        <div class="text-xs font-medium">Belki</div>
                    </div>
                </div>
                <button class="w-full py-4 bg-gradient-to-r from-blue-500 to-sky-500 text-white rounded-xl font-bold">Yanıtı Gönder</button>
            </div>

            <!-- Gift IBAN -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <h3 class="text-lg font-bold text-center mb-3">💝 Takı & Hediye</h3>
                <p class="text-center text-gray-600 text-sm mb-2">Ziraat Bankası - Yılmaz Ailesi</p>
                <div class="bg-gray-50 p-3 rounded-xl font-mono text-sm text-center select-all">
                    TR12 3456 7890 1234 5678 9012 34
                </div>
            </div>

            <!-- Share -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <p class="text-center text-sm text-gray-500 mb-4">Daveti Paylaş</p>
                <div class="flex justify-center gap-3">
                    <button class="w-12 h-12 rounded-full bg-green-500 text-white flex items-center justify-center text-xl">💬</button>
                    <button class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center text-xl">📘</button>
                    <button class="w-12 h-12 rounded-full bg-purple-600 text-white flex items-center justify-center text-xl">📱</button>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-gray-400 text-sm">
                <p>Davetlink ile oluşturuldu</p>
                <Link href="/" class="text-blue-500 font-medium">Kendi davetiyeni oluştur →</Link>
            </div>
        </div>

        <!-- CTA -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t p-4 z-30">
            <Link :href="route('register')" class="block w-full max-w-lg mx-auto py-4 bg-gradient-to-r from-blue-500 to-sky-500 text-white rounded-xl font-bold text-center">
                Sen de Davetiye Oluştur — Ücretsiz
            </Link>
        </div>
    </div>
</template>
