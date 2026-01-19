<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
import GiftSection from '@/Components/Invitation/Sections/GiftSection.vue';
import FlowerSection from '@/Components/Invitation/Sections/FlowerSection.vue';
import ShareSection from '@/Components/ShareSection.vue';

const props = defineProps({ 
    event: Object,
    ogMeta: { type: Object, default: () => ({}) },
    flowerProducts: Array,
    giftTemplates: Object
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

const backgroundImage = computed(() => props.event.photo || '/images/weddings/nathan-dumlao-rGHO4XSF0Qk-unsplash.jpg');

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
    <div class="min-h-screen glassmorphism-bg">
        <!-- Animated background orbs -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>
            <div class="orb orb-3"></div>
            <div class="orb orb-4"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10">
            
            <!-- Hero with full-bleed photo -->
            <section class="min-h-screen relative flex flex-col">
                <div class="absolute inset-0">
                    <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/30 to-[#0f0f23]"></div>
                </div>
                <div class="relative flex-1 flex flex-col items-center justify-end pb-16 px-6 text-center">
                    <div class="scroll-animate">
                        <p class="text-xs uppercase tracking-[0.3em] text-white/60 mb-4 font-light">
                            {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : event.type === 'nisan' ? 'Nişan Davetiyesi' : 'Özel Davetiye' }}
                        </p>
                        <h1 class="text-5xl sm:text-6xl font-serif text-white mb-6 leading-tight liquid-glow">
                            {{ event.title }}
                        </h1>
                        <div class="flex items-center justify-center gap-4 mb-6">
                            <span class="h-px w-16 bg-white/30"></span>
                            <span class="text-xl">💎</span>
                            <span class="h-px w-16 bg-white/30"></span>
                        </div>
                        <p class="text-xl text-white/90">{{ formattedDate }}</p>
                        <p class="text-white/60 mt-2">Saat {{ formattedTime }}</p>
                    </div>
                </div>
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 animate-bounce">
                    <svg class="w-6 h-6 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <p class="text-xs uppercase tracking-[0.3em] text-white/50 mb-10">Büyük Güne Kalan</p>
                    <div class="grid grid-cols-4 gap-4">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="glass-card p-4 rounded-2xl">
                            <div class="text-3xl sm:text-4xl font-bold text-white tabular-nums mb-1">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-[10px] uppercase tracking-wider text-white/50">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="glass-card w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-serif text-white mb-3">{{ event.location.name }}</h2>
                    <p class="text-white/60 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-4 glass-button text-white font-medium rounded-full hover:brightness-125 transition-all">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" /></svg>
                        Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <div class="text-4xl text-white/30 mb-4">❝</div>
                    <p class="text-xl font-serif text-white/90 leading-relaxed italic">
                        {{ event.special_message }}
                    </p>
                    <div class="text-4xl text-white/30 mt-4">❞</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-20 px-6">
                <div class="scroll-animate max-w-md mx-auto">
                    <h2 class="text-2xl font-serif text-white text-center mb-10">Katılım Bildirimi</h2>
                    
                    <div v-if="$page.props.flash?.success" class="glass-card p-6 text-center mb-6 border border-green-500/30">
                        <span class="text-2xl mb-2 block">✓</span>
                        <p class="text-green-400">{{ $page.props.flash.success }}</p>
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="glass-input w-full" required>
                        
                        <div class="flex justify-center gap-3">
                            <label v-for="opt in [{v:'attending',e:'💎',t:'Geliyorum'},{v:'not_attending',e:'✗',t:'Gelemiyorum'},{v:'maybe',e:'?',t:'Belki'}]" :key="opt.v" class="cursor-pointer flex-1">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="glass-card p-4 rounded-xl text-center transition-all peer-checked:border-purple-500 peer-checked:bg-purple-500/20">
                                    <span class="text-lg block mb-1">{{ opt.e }}</span>
                                    <span class="text-xs text-white/70">{{ opt.t }}</span>
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="glass-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Mesajınız (opsiyonel)" class="glass-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 glass-button text-white text-lg font-medium rounded-full hover:brightness-125 transition-all disabled:opacity-50">
                            Gönder
                        </button>
                    </form>
                </div>
            </section>

            <!-- Gift & Flower Sections -->
            <div class="theme-vars-wrapper" :style="{ '--primary-color': '#ec4899', '--text-color': '#ffffff', '--text-muted': 'rgba(255,255,255,0.7)', '--background-color': 'transparent' }">
                </div>

            <ShareSection :event="event" />
        </div>
    </div>
</template>

<style scoped>
.glassmorphism-bg {
    background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 25%, #2d1b4e 50%, #1e2a4a 75%, #0f0f23 100%);
}

/* Floating orbs */
.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    opacity: 0.5;
    animation: float 20s ease-in-out infinite;
}

.orb-1 {
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.4), transparent 70%);
    top: 10%; left: 10%;
    animation-delay: 0s;
}

.orb-2 {
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(168, 85, 247, 0.3), transparent 70%);
    top: 40%; right: 5%;
    animation-delay: 5s;
}

.orb-3 {
    width: 250px; height: 250px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.4), transparent 70%);
    bottom: 20%; left: 20%;
    animation-delay: 10s;
}

.orb-4 {
    width: 350px; height: 350px;
    background: radial-gradient(circle, rgba(236, 72, 153, 0.3), transparent 70%);
    bottom: 10%; right: 15%;
    animation-delay: 15s;
}

@keyframes float {
    0%, 100% { transform: translate(0, 0) scale(1); }
    25% { transform: translate(30px, -30px) scale(1.1); }
    50% { transform: translate(-20px, 20px) scale(0.9); }
    75% { transform: translate(20px, 30px) scale(1.05); }
}

.liquid-glow {
    text-shadow: 0 0 40px rgba(236, 72, 153, 0.5), 0 0 80px rgba(168, 85, 247, 0.3);
}

.glass-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.glass-button {
    background: linear-gradient(135deg, rgba(236, 72, 153, 0.5) 0%, rgba(168, 85, 247, 0.5) 100%);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.glass-input {
    padding: 1rem;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 1rem;
    color: white;
    text-align: center;
    outline: none;
    transition: all 0.3s;
}

.glass-input:focus {
    border-color: rgba(168, 85, 247, 0.5);
    background: rgba(255, 255, 255, 0.1);
}

.glass-input::placeholder { color: rgba(255, 255, 255, 0.4); }
.glass-input option { background: #1a1a3e; color: white; }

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
