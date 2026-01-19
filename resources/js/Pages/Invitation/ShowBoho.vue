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

const backgroundImage = computed(() => props.event.photo || '/images/weddings/katelyn-macmillan-MtwNya-3mac-unsplash.jpg');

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
    <div class="min-h-screen relative overflow-hidden boho-bg">
        <!-- Kraft paper texture -->
        <div class="fixed inset-0 kraft-texture pointer-events-none"></div>

        <div class="relative z-10">
            
            <!-- Hero -->
            <section class="min-h-screen flex flex-col items-center justify-center text-center px-6">
                <div class="scroll-animate">
                    <div class="text-5xl mb-6">🌾</div>
                    <p class="text-xs uppercase tracking-[0.4em] text-amber-700 mb-4 handwritten">
                        {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : 'Özel Davetiye' }}
                    </p>
                    <h1 class="text-5xl sm:text-6xl font-handwritten text-amber-900 mb-6 leading-relaxed">
                        {{ event.title }}
                    </h1>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <span class="boho-leaf">🍂</span>
                        <span class="boho-leaf">🌿</span>
                        <span class="boho-leaf">🍂</span>
                    </div>
                    <p class="text-xl font-light text-amber-800">{{ formattedDate }}</p>
                    <p class="text-amber-600 mt-2 handwritten">Saat {{ formattedTime }}</p>
                </div>
            </section>

            <!-- Photo -->
            <section class="py-16 px-6">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="aspect-[4/5] boho-frame">
                        <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
                    </div>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-20 px-6 text-center">
                <div class="scroll-animate">
                    <p class="text-xs uppercase tracking-wider text-amber-700 mb-8 handwritten">Özel Güne Kalan</p>
                    <div class="flex justify-center gap-8">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="text-4xl font-handwritten text-amber-900 tabular-nums mb-1">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-xs text-amber-600 handwritten">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="text-3xl mb-4">📍</div>
                    <h2 class="text-2xl font-handwritten text-amber-900 mb-3">{{ event.location.name }}</h2>
                    <p class="text-amber-700 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-4 boho-button text-white font-medium hover:brightness-110 transition-all">
                        🌿 Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <div class="text-amber-500 text-4xl mb-4">✧</div>
                    <p class="text-xl font-handwritten text-amber-800 leading-relaxed">
                        {{ event.special_message }}
                    </p>
                    <div class="text-amber-500 text-4xl mt-4">✧</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-20 px-6">
                <div class="scroll-animate max-w-md mx-auto text-center">
                    <h2 class="text-3xl font-handwritten text-amber-900 mb-10">Katılım Bildiriminiz</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-100 text-green-800 rounded-xl mb-6">
                        ✓ {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="boho-input w-full" required>
                        
                        <div class="flex justify-center gap-3">
                            <label v-for="opt in [{v:'attending',e:'🌿',t:'Geliyorum'},{v:'not_attending',e:'🍂',t:'Gelemiyorum'},{v:'maybe',e:'🌾',t:'Belki'}]" :key="opt.v" class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="w-24 h-24 rounded-full bg-amber-100/50 border-2 border-amber-300 flex flex-col items-center justify-center gap-1 transition-all peer-checked:bg-amber-200 peer-checked:border-amber-600">
                                    <span class="text-2xl">{{ opt.e }}</span>
                                    <span class="text-xs text-amber-800 handwritten">{{ opt.t }}</span>
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="boho-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Mesajınız (opsiyonel)" class="boho-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 boho-button text-white text-lg font-medium rounded-full hover:brightness-110 transition-all disabled:opacity-50">
                            🌾 Gönder
                        </button>
                    </form>
                </div>
            </section>

            <ShareSection :event="event" />
        </div>
    </div>
</template>

<style scoped>
.boho-bg {
    background: linear-gradient(180deg, #fef7ed 0%, #fed7aa 30%, #fdba74 60%, #fef7ed 100%);
}

.kraft-texture {
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence baseFrequency='0.8' numOctaves='4'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.08'/%3E%3C/svg%3E");
}

.boho-frame {
    border: 6px solid #92400e;
    border-radius: 1rem;
    padding: 6px;
    background: #fef7ed;
}

.boho-button {
    background: linear-gradient(135deg, #92400e 0%, #b45309 100%);
}

.font-handwritten {
    font-family: 'Caveat', 'Brush Script MT', cursive;
}

.handwritten {
    font-family: 'Caveat', 'Brush Script MT', cursive;
}

.boho-leaf {
    font-size: 1.5rem;
    animation: sway 3s ease-in-out infinite;
}

.boho-leaf:nth-child(2) { animation-delay: 0.5s; }
.boho-leaf:nth-child(3) { animation-delay: 1s; }

@keyframes sway {
    0%, 100% { transform: rotate(-5deg); }
    50% { transform: rotate(5deg); }
}

.boho-input {
    padding: 1rem;
    background: rgba(255, 255, 255, 0.6);
    border: 2px dashed #d97706;
    border-radius: 0.5rem;
    color: #78350f;
    outline: none;
    font-size: 1rem;
    text-align: center;
    transition: all 0.3s;
}

.boho-input:focus {
    border-style: solid;
    background: rgba(255, 255, 255, 0.8);
}

.boho-input::placeholder { color: rgba(120, 53, 15, 0.5); }
.boho-input option { background: #fef7ed; color: #78350f; }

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
