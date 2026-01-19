<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
import ShareSection from '@/Components/ShareSection.vue';
const props = defineProps({ 
    event: Object, 
    flowerProducts: Array,
    ogMeta: { type: Object, default: () => ({}) }
});

const scrollObserver = ref(null);
const initScrollAnimations = () => {
    scrollObserver.value = new IntersectionObserver(
        (entries) => entries.forEach((entry) => { if (entry.isIntersecting) entry.target.classList.add('animate-in'); }),
        { threshold: 0.1 }
    );
    nextTick(() => document.querySelectorAll('.scroll-animate').forEach((el, i) => {
        el.style.transitionDelay = `${i * 100}ms`;
        scrollObserver.value.observe(el);
    }));
};

const formattedDate = computed(() => {
    if (!props.event.date) return '';
    const d = new Date(props.event.date);
    const months = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    const days = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
    return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}, ${days[d.getDay()]}`;
});

const formattedTime = computed(() => {
    if (!props.event.time) return '';
    return props.event.time.includes('T') ? props.event.time.split('T')[1].slice(0, 5) : props.event.time.slice(0, 5);
});

const countdown = ref({ days: 0, hours: 0, minutes: 0, seconds: 0 });
const countdownInterval = ref(null);
const eventPassed = ref(false);

const getEventDateTime = () => {
    let dateStr = props.event.date;
    if (typeof dateStr === 'object' && dateStr !== null) dateStr = dateStr.date || dateStr;
    const datePart = String(dateStr).split('T')[0].split(' ')[0];
    let timeStr = props.event.time || '18:00:00';
    if (typeof timeStr === 'object' && timeStr !== null) timeStr = timeStr.date || timeStr;
    const timeMatch = String(timeStr).match(/(\d{2}):(\d{2})/);
    const timePart = timeMatch ? `${timeMatch[1]}:${timeMatch[2]}` : '18:00';
    return new Date(`${datePart}T${timePart}:00`);
};

const updateCountdown = () => {
    const eventDate = getEventDateTime();
    const diff = eventDate.getTime() - new Date().getTime();
    if (diff <= 0) { eventPassed.value = true; countdown.value = { days: 0, hours: 0, minutes: 0, seconds: 0 }; return; }
    countdown.value = {
        days: Math.floor(diff / (1000 * 60 * 60 * 24)),
        hours: Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)),
        minutes: Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60)),
        seconds: Math.floor((diff % (1000 * 60)) / 1000)
    };
};

const invitationUrl = computed(() => `https://davetlink.tr/davet/${props.event.slug}`);
const linkCopied = ref(false);
const shareWhatsApp = () => window.open(`https://wa.me/?text=${encodeURIComponent(props.event.title + '\n' + invitationUrl.value)}`, '_blank');
const copyLink = async () => { await navigator.clipboard.writeText(invitationUrl.value).catch(() => {}); linkCopied.value = true; setTimeout(() => linkCopied.value = false, 2000); };
const directionsUrl = computed(() => props.event.location?.address ? `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(props.event.location.name + ', ' + props.event.location.address)}` : null);

const form = useForm({ name: '', status: 'attending', plus_one: 0, notes: '' });
const submit = () => form.post(route('invitation.rsvp', props.event.slug), { preserveScroll: true, onSuccess: () => form.reset() });

const backgroundImage = computed(() => props.event.photo || '/images/weddings/vadim-paripa-PuXtB1B4zL8-unsplash.jpg');

onMounted(() => { updateCountdown(); countdownInterval.value = setInterval(updateCountdown, 1000); initScrollAnimations(); });
onUnmounted(() => { if (countdownInterval.value) clearInterval(countdownInterval.value); if (scrollObserver.value) scrollObserver.value.disconnect(); });
</script>

<template>

    <Head :title="event.title">
        <!-- Open Graph Meta Tags -->
        <meta property="og:title" :content="ogMeta.title || event.title" />
        <meta property="og:description" :content="ogMeta.description" />
        <meta property="og:image" :content="ogMeta.image" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="630" />
        <meta property="og:url" :content="ogMeta.url" />
        <meta property="og:type" content="website" />
        
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="ogMeta.title || event.title" />
        <meta name="twitter:description" :content="ogMeta.description" />
        <meta name="twitter:image" :content="ogMeta.image" />
    </Head>
    <div class="min-h-screen relative overflow-hidden bg-gradient-to-b from-red-950 to-amber-950">
        <!-- Fixed background -->
        <div class="fixed inset-0 z-0">
            <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-red-900/70 via-red-950/60 to-amber-950/80"></div>
        </div>

        <!-- Animated patterns -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none z-5 opacity-20">
            <div v-for="i in 8" :key="i" class="henna-pattern" :style="{ left: (i * 12) + '%', animationDelay: (i * 0.5) + 's' }">🌙</div>
        </div>

        <div class="relative z-10">
            
            <!-- Hero -->
            <section class="min-h-screen flex flex-col items-center justify-center text-center px-6">
                <div class="scroll-animate">
                    <div class="text-6xl mb-6">🪔</div>
                    <p class="text-xs uppercase tracking-[0.4em] text-amber-200 mb-6">
                        Kına Gecesi
                    </p>
                    <h1 class="text-5xl sm:text-7xl font-script text-amber-100 mb-6 leading-tight drop-shadow-lg">
                        {{ event.title }}
                    </h1>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <span class="h-px w-16 bg-amber-300/50"></span>
                        <span class="text-amber-300 text-2xl">✨</span>
                        <span class="h-px w-16 bg-amber-300/50"></span>
                    </div>
                    <p class="text-xl font-light text-amber-100/90">{{ formattedDate }}</p>
                    <p class="text-amber-200 mt-2">Saat {{ formattedTime }}</p>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-24 px-6 text-center">
                <div class="scroll-animate">
                    <p class="text-xs uppercase tracking-[0.3em] text-amber-200/60 mb-10">Kına Gecesine Kalan</p>
                    <div class="flex justify-center gap-10">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="text-5xl font-light text-amber-100 tabular-nums mb-2">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-xs uppercase tracking-widest text-amber-200/50">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-24 px-6 text-center">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="w-16 h-16 mx-auto mb-8 rounded-full bg-amber-500/20 backdrop-blur flex items-center justify-center">
                        <svg class="w-7 h-7 text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-serif text-amber-100 mb-3">{{ event.location.name }}</h2>
                    <p class="text-amber-100/70 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-4 bg-amber-600/80 text-white hover:bg-amber-600 transition-colors rounded-full shadow-lg">
                        🧭 Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-24 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <div class="text-amber-300/40 text-6xl mb-6">💝</div>
                    <p class="text-2xl font-light text-amber-100/90 italic leading-relaxed font-serif">
                        {{ event.special_message }}
                    </p>
                    <div class="text-amber-300/40 text-6xl mt-6">💝</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-24 px-6">
                <div class="scroll-animate max-w-md mx-auto text-center">
                    <h2 class="text-3xl font-script text-amber-100 mb-10">Katılım Bildirimi</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-500/20 backdrop-blur text-green-200 mb-6 rounded-lg">
                        ✓ {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="turkish-input w-full" required>
                        
                        <div class="flex justify-center gap-4">
                            <label v-for="opt in [{v:'attending',e:'💃',t:'Geliyorum'},{v:'not_attending',e:'😢',t:'Gelemiyorum'},{v:'maybe',e:'🤔',t:'Belki'}]" :key="opt.v" class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="w-24 h-24 rounded-full bg-white/10 backdrop-blur border border-white/20 flex flex-col items-center justify-center gap-1 transition-all peer-checked:bg-amber-500/30 peer-checked:border-amber-400">
                                    <span class="text-2xl">{{ opt.e }}</span>
                                    <span class="text-xs text-amber-100/70">{{ opt.t }}</span>
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="turkish-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Mesajınız..." class="turkish-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 bg-gradient-to-r from-amber-600 to-red-600 text-white text-lg font-medium hover:from-amber-500 hover:to-red-500 transition-all disabled:opacity-50 rounded-full shadow-lg">
                            🌙 Yanıtı Gönder
                        </button>
                    </form>
                </div>
            </section>

            <ShareSection :event="event" />
        </div>
    </div>
</template>

<style scoped>
.font-script {
    font-family: 'Playfair Display', 'Georgia', serif;
    font-style: italic;
}

.henna-pattern {
    position: absolute;
    bottom: -30px;
    font-size: 2rem;
    animation: float-up 20s ease-in-out infinite;
}

@keyframes float-up {
    0% { transform: translateY(0) rotate(0deg); opacity: 0; }
    10% { opacity: 0.3; }
    90% { opacity: 0.3; }
    100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
}

.turkish-input {
    padding: 1rem 1.25rem;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(10px);
    border: none;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    outline: none;
    font-size: 1rem;
    transition: all 0.3s;
}

.turkish-input:focus {
    background: rgba(255, 255, 255, 0.12);
    border-bottom-color: rgba(251, 191, 36, 0.6);
}

.turkish-input::placeholder { color: rgba(255, 255, 255, 0.4); }
.turkish-input option { background: #7c2d12; color: white; }

.scroll-animate {
    opacity: 0;
    transform: translateY(40px);
    transition: all 1s cubic-bezier(0.16, 1, 0.3, 1);
}

.scroll-animate.animate-in {
    opacity: 1;
    transform: translateY(0);
}
</style>
