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

const backgroundImage = computed(() => props.event.photo || '/images/weddings/eugenia-pan-kiv-1Bs2sZ9fD2Q-unsplash.jpg');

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
    <div class="min-h-screen relative overflow-hidden oriental-bg">
        <!-- Ottoman pattern overlay -->
        <div class="fixed inset-0 ottoman-pattern pointer-events-none opacity-20"></div>

        <div class="relative z-10">
            
            <!-- Hero -->
            <section class="min-h-screen flex flex-col items-center justify-center text-center px-6">
                <div class="scroll-animate">
                    <div class="ottoman-ornament mb-8">☪</div>
                    <p class="text-xs uppercase tracking-[0.4em] text-amber-400 mb-4">
                        {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : 'Özel Davetiye' }}
                    </p>
                    <h1 class="text-5xl sm:text-6xl font-ottoman text-amber-100 mb-6 leading-relaxed">
                        {{ event.title }}
                    </h1>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <span class="ottoman-line w-16"></span>
                        <span class="text-amber-500 text-2xl">✧</span>
                        <span class="ottoman-line w-16"></span>
                    </div>
                    <p class="text-xl font-light text-amber-200">{{ formattedDate }}</p>
                    <p class="text-amber-400 mt-2">Saat {{ formattedTime }}</p>
                </div>
            </section>

            <!-- Photo -->
            <section class="py-16 px-6">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="aspect-[4/5] ottoman-frame">
                        <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
                    </div>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-20 px-6 text-center">
                <div class="scroll-animate">
                    <div class="ottoman-ornament mb-8 text-3xl">❈</div>
                    <div class="flex justify-center gap-10">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="text-5xl font-light text-amber-100 tabular-nums mb-2">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-xs uppercase tracking-wider text-amber-400/60">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="ottoman-ornament mb-6">🕌</div>
                    <h2 class="text-2xl font-ottoman text-amber-100 mb-3">{{ event.location.name }}</h2>
                    <p class="text-amber-300/70 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-4 ottoman-button font-medium hover:brightness-110 transition-all">
                        Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <div class="text-amber-500/50 text-5xl mb-6">❝</div>
                    <p class="text-2xl font-light text-amber-100 italic leading-relaxed font-serif">
                        {{ event.special_message }}
                    </p>
                    <div class="text-amber-500/50 text-5xl mt-6">❞</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-20 px-6">
                <div class="scroll-animate max-w-md mx-auto text-center">
                    <div class="ottoman-ornament mb-6">✦</div>
                    <h2 class="text-3xl font-ottoman text-amber-100 mb-10">Katılım Bildiriminiz</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-900/30 text-green-300 border border-green-600/30 mb-6">
                        ✓ {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="ottoman-input w-full" required>
                        
                        <div class="flex justify-center gap-3">
                            <label v-for="opt in [{v:'attending',e:'✓',t:'Geliyorum'},{v:'not_attending',e:'✗',t:'Gelemiyorum'},{v:'maybe',e:'?',t:'Belki'}]" :key="opt.v" class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="w-24 h-24 rounded-full bg-amber-900/30 border border-amber-500/30 flex flex-col items-center justify-center gap-1 transition-all peer-checked:bg-amber-600/30 peer-checked:border-amber-400">
                                    <span class="text-2xl text-amber-400">{{ opt.e }}</span>
                                    <span class="text-xs text-amber-200">{{ opt.t }}</span>
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="ottoman-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Mesajınız (opsiyonel)" class="ottoman-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 ottoman-button font-medium hover:brightness-110 transition-all disabled:opacity-50">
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
.oriental-bg {
    background: linear-gradient(180deg, #1a0a0a 0%, #2d0f0f 30%, #3d1515 60%, #1a0a0a 100%);
}

.ottoman-pattern {
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 5L5 30l25 25 25-25L30 5zm0 10l15 15-15 15-15-15 15-15z' fill='%23d4af37' fill-opacity='0.1'/%3E%3C/svg%3E");
}

.ottoman-ornament {
    font-size: 2rem;
    color: #d4af37;
}

.ottoman-line {
    height: 2px;
    background: linear-gradient(90deg, transparent, #d4af37, transparent);
}

.font-ottoman {
    font-family: 'Playfair Display', 'Didot', serif;
    font-weight: 500;
}

.ottoman-frame {
    border: 4px solid #d4af37;
    padding: 6px;
    background: linear-gradient(135deg, #2d0f0f 0%, #3d1515 100%);
}

.ottoman-button {
    background: linear-gradient(135deg, #d4af37, #b8860b);
    color: #1a0a0a;
}

.ottoman-input {
    padding: 1rem 0;
    background: transparent;
    border: none;
    border-bottom: 1px solid rgba(212, 175, 55, 0.3);
    color: #fef3c7;
    outline: none;
    font-size: 1rem;
    text-align: center;
    transition: all 0.3s;
}

.ottoman-input:focus {
    border-bottom-color: #d4af37;
}

.ottoman-input::placeholder { color: rgba(254, 243, 199, 0.3); }
.ottoman-input option { background: #1a0a0a; color: #fef3c7; }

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
