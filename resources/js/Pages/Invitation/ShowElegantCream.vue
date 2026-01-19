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
        el.style.transitionDelay = `${i * 80}ms`;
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
  return defaults["ShowElegantCream"] || "/images/weddings/nathan-dumlao-9UDwXxaPxZc-unsplash.jpg";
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
    <div class="min-h-screen cream-bg">
        <!-- Subtle pattern -->
        <div class="fixed inset-0 cream-pattern pointer-events-none opacity-30"></div>

        <div class="relative z-10">
            
            <!-- Hero with Photo -->
            <section class="min-h-screen relative">
                <div class="absolute inset-0 z-0">
                    <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-stone-900/30 to-stone-900/70"></div>
                </div>
                
                <div class="relative z-10 min-h-screen flex flex-col items-center justify-end pb-20 px-6 text-center">
                    <div class="scroll-animate">
                        <p class="text-xs uppercase tracking-[0.4em] text-stone-300 mb-4">
                            {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : 'Özel Davetiye' }}
                        </p>
                        <h1 class="text-5xl sm:text-6xl font-serif text-white mb-4">
                            {{ event.title }}
                        </h1>
                        <div class="w-20 h-px bg-stone-400 mx-auto mb-6"></div>
                        <p class="text-lg text-white/80">{{ formattedDate }}</p>
                        <p class="text-stone-300 mt-1">Saat {{ formattedTime }}</p>
                    </div>
                </div>
            </section>

            <!-- Countdown - on cream background -->
            <section v-if="!eventPassed" class="py-24 px-6 text-center cream-section">
                <div class="scroll-animate">
                    <div class="flex justify-center gap-10">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="text-5xl font-light text-stone-700 tabular-nums mb-2">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-xs uppercase tracking-widest text-stone-500">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-24 px-6 text-center cream-section">
                <div class="scroll-animate max-w-md mx-auto">
                    <svg class="w-10 h-10 mx-auto mb-6 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    </svg>
                    <h2 class="text-2xl font-serif text-stone-800 mb-2">{{ event.location.name }}</h2>
                    <p class="text-stone-500 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-3 bg-stone-800 text-white hover:bg-stone-700 transition-colors">
                        Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-24 px-6 text-center cream-section">
                <div class="scroll-animate max-w-lg mx-auto">
                    <p class="text-2xl font-light text-stone-600 italic leading-relaxed font-serif">
                        "{{ event.special_message }}"
                    </p>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-24 px-6 cream-section">
                <div class="scroll-animate max-w-md mx-auto text-center">
                    <h2 class="text-2xl font-serif text-stone-800 mb-10">Katılım</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-50 text-green-700 mb-6">
                        {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="cream-input w-full" required>
                        
                        <div class="flex justify-center gap-3">
                            <label v-for="opt in [{v:'attending',t:'Geliyorum'},{v:'not_attending',t:'Gelemiyorum'},{v:'maybe',t:'Belki'}]" :key="opt.v" class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="px-6 py-3 border border-stone-300 text-stone-600 transition-all peer-checked:bg-stone-800 peer-checked:text-white peer-checked:border-stone-800">
                                    {{ opt.t }}
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="cream-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Mesajınız (opsiyonel)" class="cream-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 bg-stone-800 text-white font-medium hover:bg-stone-700 transition-colors disabled:opacity-50">
                            Gönder
                        </button>
                    </form>
                </div>
            </section>

            <ShareSection :event="event" />
        </div>
    </div>
</template>

<style scoped>
.cream-bg {
    background: #faf7f2;
}

.cream-section {
    background: #faf7f2;
}

.cream-pattern {
    background-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23a8a29e' fill-opacity='0.06'%3E%3Ccircle cx='1' cy='1' r='1'/%3E%3C/g%3E%3C/svg%3E");
}

.cream-input {
    padding: 1rem 0;
    background: transparent;
    border: none;
    border-bottom: 1px solid #d6d3d1;
    color: #44403c;
    outline: none;
    font-size: 1rem;
    transition: all 0.3s;
}

.cream-input:focus {
    border-bottom-color: #78716c;
}

.cream-input::placeholder { color: #a8a29e; }
.cream-input option { background: white; }

.scroll-animate {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}

.scroll-animate.animate-in {
    opacity: 1;
    transform: translateY(0);
}
</style>
