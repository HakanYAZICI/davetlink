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

const backgroundImage = computed(() => props.event.photo || '/images/weddings/jeremy-wong-weddings-464ps_nOflw-unsplash.jpg');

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
    <div class="min-h-screen relative overflow-hidden watercolor-bg">
        <!-- Watercolor texture overlay -->
        <div class="fixed inset-0 watercolor-texture pointer-events-none opacity-40"></div>
        <div class="fixed top-0 left-0 w-96 h-96 watercolor-blob-1 pointer-events-none"></div>
        <div class="fixed bottom-0 right-0 w-96 h-96 watercolor-blob-2 pointer-events-none"></div>

        <div class="relative z-10">
            
            <!-- Hero -->
            <section class="min-h-screen flex flex-col items-center justify-center text-center px-6">
                <div class="scroll-animate">
                    <div class="text-6xl mb-6">🌸</div>
                    <p class="text-xs uppercase tracking-[0.4em] text-pink-400 mb-4">
                        {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : 'Özel Davetiye' }}
                    </p>
                    <h1 class="text-5xl sm:text-7xl font-script text-pink-700 mb-6 leading-tight">
                        {{ event.title }}
                    </h1>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <span class="watercolor-line w-16"></span>
                        <span class="text-pink-400">✿</span>
                        <span class="watercolor-line w-16"></span>
                    </div>
                    <p class="text-xl font-light text-pink-600">{{ formattedDate }}</p>
                    <p class="text-pink-400 mt-2">Saat {{ formattedTime }}</p>
                </div>
            </section>

            <!-- Photo -->
            <section class="py-16 px-6">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="aspect-[4/5] rounded-[3rem] overflow-hidden shadow-2xl shadow-pink-200/50 watercolor-frame">
                        <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
                    </div>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-20 px-6 text-center">
                <div class="scroll-animate">
                    <p class="text-xs uppercase tracking-[0.3em] text-pink-400 mb-8">Mutlu Güne Kalan</p>
                    <div class="flex justify-center gap-8">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="text-5xl font-light text-pink-600 tabular-nums mb-2">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-xs uppercase tracking-wider text-pink-400">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="text-4xl mb-6">🌷</div>
                    <h2 class="text-2xl font-serif text-pink-700 mb-3">{{ event.location.name }}</h2>
                    <p class="text-pink-500 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-4 bg-pink-500 text-white rounded-full hover:bg-pink-600 transition-colors">
                        Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <div class="text-pink-300 text-5xl mb-6">❝</div>
                    <p class="text-2xl font-light text-pink-600 italic leading-relaxed font-serif">
                        {{ event.special_message }}
                    </p>
                    <div class="text-pink-300 text-5xl mt-6">❞</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-20 px-6">
                <div class="scroll-animate max-w-md mx-auto text-center">
                    <h2 class="text-3xl font-script text-pink-700 mb-10">Katılım Bildiriminiz</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-50 text-green-700 rounded-2xl mb-6">
                        ✓ {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="watercolor-input w-full" required>
                        
                        <div class="flex justify-center gap-4">
                            <label v-for="opt in [{v:'attending',e:'💕',t:'Geliyorum'},{v:'not_attending',e:'😢',t:'Gelemiyorum'},{v:'maybe',e:'🤔',t:'Belki'}]" :key="opt.v" class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="w-24 h-24 rounded-full bg-pink-50 border-2 border-pink-200 flex flex-col items-center justify-center gap-1 transition-all peer-checked:bg-pink-100 peer-checked:border-pink-400">
                                    <span class="text-2xl">{{ opt.e }}</span>
                                    <span class="text-xs text-pink-600">{{ opt.t }}</span>
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="watercolor-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Mesajınız (opsiyonel)" class="watercolor-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 bg-gradient-to-r from-pink-500 to-rose-500 text-white text-lg font-medium rounded-full hover:from-pink-400 hover:to-rose-400 transition-all disabled:opacity-50">
                            🌸 Yanıtı Gönder
                        </button>
                    </form>
                </div>
            </section>

            <ShareSection :event="event" />
        </div>
    </div>
</template>

<style scoped>
.watercolor-bg {
    background: linear-gradient(180deg, #fdf2f8 0%, #fce7f3 30%, #fbcfe8 60%, #fdf2f8 100%);
}

.watercolor-texture {
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence baseFrequency='0.7' numOctaves='3'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.1'/%3E%3C/svg%3E");
}

.watercolor-blob-1 {
    background: radial-gradient(circle, rgba(251, 113, 133, 0.15) 0%, transparent 60%);
}

.watercolor-blob-2 {
    background: radial-gradient(circle, rgba(244, 114, 182, 0.15) 0%, transparent 60%);
}

.watercolor-line {
    height: 2px;
    background: linear-gradient(90deg, transparent, #f472b6 30%, #f472b6 70%, transparent);
}

.watercolor-frame {
    border: 8px solid rgba(251, 207, 232, 0.6);
}

.font-script {
    font-family: 'Playfair Display', 'Georgia', serif;
    font-style: italic;
}

.watercolor-input {
    padding: 1rem 0;
    background: transparent;
    border: none;
    border-bottom: 2px solid rgba(244, 114, 182, 0.3);
    color: #9d174d;
    outline: none;
    font-size: 1rem;
    transition: all 0.3s;
    text-align: center;
}

.watercolor-input:focus {
    border-bottom-color: #ec4899;
}

.watercolor-input::placeholder { color: rgba(157, 23, 77, 0.3); }
.watercolor-input option { background: white; color: #9d174d; }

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
