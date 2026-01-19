<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';

const formattedDate = '12 Nisan 2025, Cumartesi';
const countdown = ref({ days: 123, hours: 6, minutes: 45, seconds: 30 });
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
    <Head title="Örnek Doğum Günü Davetiyesi - Davetlink" />

    <div class="min-h-screen bg-gradient-to-b from-purple-100 to-pink-100">
        <div class="max-w-lg mx-auto px-4 py-6 pb-24">
            
            <!-- Hero -->
            <div class="relative rounded-3xl overflow-hidden mb-6 shadow-xl">
                <div class="aspect-square bg-gradient-to-br from-purple-300 via-pink-200 to-yellow-200 flex items-center justify-center">
                    <div class="text-8xl">🎂</div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-purple-900/80 via-transparent to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 text-white text-center">
                    <p class="text-xs uppercase tracking-widest mb-2">🎉 Parti Zamanı!</p>
                    <h1 class="text-3xl font-bold mb-2">Yusuf 7 Yaşında!</h1>
                </div>
            </div>

            <!-- Date -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ formattedDate }}</p>
                <p class="text-lg text-gray-600">Saat 15:00</p>
            </div>

            <!-- Countdown -->
            <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-6 mb-4 text-white">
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
                <h3 class="font-bold text-gray-900 mb-1">📍 Fun Park Çocuk Dünyası</h3>
                <p class="text-gray-600 text-sm mb-4">Forum İstanbul AVM, Bayrampaşa</p>
                <a href="#" class="w-full flex items-center justify-center gap-2 py-3 bg-purple-600 text-white rounded-xl font-medium">Yol Tarifi Al</a>
            </div>

            <!-- RSVP -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-4">
                <h3 class="text-xl font-bold text-center mb-4">Partiye Gelecek misin? 🎁</h3>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="p-4 rounded-xl border-2 border-green-500 bg-green-50 text-center">
                        <div class="text-3xl mb-2">🥳</div>
                        <div class="font-bold">Evet!</div>
                    </div>
                    <div class="p-4 rounded-xl border-2 text-center">
                        <div class="text-3xl mb-2">😢</div>
                        <div class="font-bold">Gelemiyorum</div>
                    </div>
                </div>
                <button class="w-full py-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-bold">Gönder! 🎉</button>
            </div>

            <!-- Footer -->
            <div class="text-center text-gray-400 text-sm">
                <p>Davetlink ile oluşturuldu</p>
                <Link href="/" class="text-purple-500 font-medium">Kendi davetiyeni oluştur →</Link>
            </div>
        </div>

        <!-- CTA -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t p-4 z-30">
            <Link :href="route('register')" class="block w-full max-w-lg mx-auto py-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-bold text-center">
                Sen de Davetiye Oluştur — Ücretsiz 🎈
            </Link>
        </div>
    </div>
</template>
