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

// Background image - use event photo if available, otherwise fallback
const backgroundImage = computed(() => props.event.photo || getDefaultBg());
const getDefaultBg = () => {
  const defaults = {
    "ShowSoftFloral": "/images/weddings/anna-vi-QUi84upBhoc-unsplash.jpg",
    "ShowBokehLight": "/images/weddings/alvin-mahmudov-NSVJAAXOYHs-unsplash.jpg",
    "ShowElegantCream": "/images/weddings/nathan-dumlao-9UDwXxaPxZc-unsplash.jpg",
    "ShowRomantic": "/images/weddings/nathan-dumlao-ZsPlbTxFosA-unsplash.jpg"
  };
  return defaults["ShowBokehLight"] || "/images/weddings/nathan-dumlao-9UDwXxaPxZc-unsplash.jpg";
};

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
    <div class="min-h-screen relative overflow-hidden">
        <!-- Fixed bokeh background -->
        <div class="fixed inset-0 z-0">
            <img :src="backgroundImage" alt="" class="w-full h-full object-cover bokeh-blur">
            <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-black/20 to-black/50"></div>
            <div class="absolute inset-0 bokeh-particles pointer-events-none"></div>
        </div>

        <div class="relative z-10">
            
            <!-- Hero -->
            <section class="min-h-screen flex flex-col items-center justify-center text-center px-6">
                <div class="scroll-animate">
                    <p class="text-xs uppercase tracking-[0.5em] text-amber-200/80 mb-6">
                        ✨ {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : 'Özel Davetiye' }} ✨
                    </p>
                    <h1 class="text-5xl sm:text-7xl font-serif text-white mb-6 leading-tight bokeh-glow">
                        {{ event.title }}
                    </h1>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <span class="bokeh-dot"></span>
                        <span class="bokeh-dot delay-1"></span>
                        <span class="bokeh-dot delay-2"></span>
                    </div>
                    <p class="text-xl font-light text-white/80">{{ formattedDate }}</p>
                    <p class="text-amber-200/80 mt-2">Saat {{ formattedTime }}</p>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-24 px-6 text-center">
                <div class="scroll-animate">
                    <p class="text-xs uppercase tracking-[0.3em] text-amber-200/60 mb-10">Özel Güne Kalan</p>
                    <div class="flex justify-center gap-10">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="text-5xl sm:text-6xl font-light text-white tabular-nums mb-2 bokeh-glow">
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
                    <div class="w-16 h-16 mx-auto mb-8 rounded-full bg-amber-400/20 backdrop-blur flex items-center justify-center">
                        <svg class="w-7 h-7 text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-serif text-white mb-3">{{ event.location.name }}</h2>
                    <p class="text-white/50 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-4 bg-amber-500/90 text-white hover:bg-amber-500 transition-colors">
                        Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-24 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <div class="text-amber-300/40 text-6xl mb-6">✦</div>
                    <p class="text-2xl font-light text-white/90 italic leading-relaxed font-serif">
                        {{ event.special_message }}
                    </p>
                    <div class="text-amber-300/40 text-6xl mt-6">✦</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-24 px-6">
                <div class="scroll-animate max-w-md mx-auto text-center">
                    <h2 class="text-3xl font-serif text-white mb-10">Katılım Bildiriminiz</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-500/20 backdrop-blur text-green-200 mb-6">
                        ✓ {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="bokeh-input w-full" required>
                        
                        <div class="flex justify-center gap-4">
                            <label v-for="opt in [{v:'attending',e:'✓',t:'Geliyorum'},{v:'not_attending',e:'✗',t:'Gelemiyorum'},{v:'maybe',e:'?',t:'Belki'}]" :key="opt.v" class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="w-24 h-24 rounded-full bg-white/10 backdrop-blur border border-white/20 flex flex-col items-center justify-center gap-1 transition-all peer-checked:bg-amber-500/30 peer-checked:border-amber-400">
                                    <span class="text-2xl text-white">{{ opt.e }}</span>
                                    <span class="text-xs text-white/60">{{ opt.t }}</span>
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="bokeh-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Mesajınız (opsiyonel)" class="bokeh-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 bg-gradient-to-r from-amber-500 to-orange-500 text-white text-lg font-medium hover:from-amber-400 hover:to-orange-400 transition-all disabled:opacity-50">
                            ✨ Yanıtı Gönder
                        </button>
                    </form>
                </div>
            </section>

            <ShareSection :event="event" />
        </div>
    </div>
</template>

<style scoped>
.bokeh-blur {
    filter: blur(3px);
    transform: scale(1.02);
}

.bokeh-particles {
    background-image: 
        radial-gradient(circle at 20% 30%, rgba(255, 200, 100, 0.3) 0%, transparent 15%),
        radial-gradient(circle at 80% 20%, rgba(255, 180, 80, 0.2) 0%, transparent 12%),
        radial-gradient(circle at 40% 70%, rgba(255, 220, 150, 0.25) 0%, transparent 18%),
        radial-gradient(circle at 70% 60%, rgba(255, 190, 90, 0.2) 0%, transparent 14%);
    animation: bokeh-float 10s ease-in-out infinite;
}

@keyframes bokeh-float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}

.bokeh-glow {
    text-shadow: 0 0 40px rgba(255, 200, 100, 0.4);
}

.bokeh-dot {
    width: 10px;
    height: 10px;
    background: rgba(251, 191, 36, 0.6);
    border-radius: 50%;
    animation: dot-pulse 2s ease-in-out infinite;
}
.bokeh-dot.delay-1 { animation-delay: 0.3s; }
.bokeh-dot.delay-2 { animation-delay: 0.6s; }

@keyframes dot-pulse {
    0%, 100% { opacity: 0.4; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.4); }
}

.bokeh-input {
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

.bokeh-input:focus {
    background: rgba(255, 255, 255, 0.12);
    border-bottom-color: rgba(251, 191, 36, 0.6);
}

.bokeh-input::placeholder { color: rgba(255, 255, 255, 0.4); }
.bokeh-input option { background: #1a1a2e; color: white; }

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
