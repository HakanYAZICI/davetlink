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
    <div class="min-h-screen relative overflow-hidden art-deco-bg">
        <!-- Art Deco pattern overlays -->
        <div class="fixed inset-0 art-deco-lines pointer-events-none opacity-20"></div>

        <div class="relative z-10">
            
            <!-- Hero -->
            <section class="min-h-screen flex flex-col items-center justify-center text-center px-6">
                <div class="scroll-animate">
                    <div class="art-deco-ornament mb-8">◈◇◈</div>
                    <p class="text-xs uppercase tracking-[0.5em] text-amber-600 mb-4">
                        {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : 'Özel Davetiye' }}
                    </p>
                    <h1 class="text-5xl sm:text-7xl font-art-deco text-amber-900 mb-6 leading-tight">
                        {{ event.title }}
                    </h1>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <span class="art-deco-line w-20"></span>
                        <span class="text-amber-700 text-2xl">✦</span>
                        <span class="art-deco-line w-20"></span>
                    </div>
                    <p class="text-xl font-light text-amber-800">{{ formattedDate }}</p>
                    <p class="text-amber-600 mt-2">Saat {{ formattedTime }}</p>
                </div>
            </section>

            <!-- Photo -->
            <section class="py-16 px-6">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="aspect-[4/5] art-deco-frame">
                        <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
                    </div>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-20 px-6 text-center">
                <div class="scroll-animate">
                    <div class="art-deco-ornament mb-6">◇</div>
                    <div class="flex justify-center gap-10">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="text-5xl font-art-deco text-amber-900 tabular-nums mb-2">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-xs uppercase tracking-widest text-amber-600">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="art-deco-ornament mb-6">◆</div>
                    <h2 class="text-2xl font-serif text-amber-900 mb-3">{{ event.location.name }}</h2>
                    <p class="text-amber-700 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-4 bg-amber-800 text-amber-100 font-medium hover:bg-amber-700 transition-colors">
                        Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <div class="text-amber-500 text-5xl mb-6">❝</div>
                    <p class="text-2xl font-light text-amber-800 italic leading-relaxed font-serif">
                        {{ event.special_message }}
                    </p>
                    <div class="text-amber-500 text-5xl mt-6">❞</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-20 px-6">
                <div class="scroll-animate max-w-md mx-auto text-center">
                    <div class="art-deco-ornament mb-6">◈</div>
                    <h2 class="text-3xl font-art-deco text-amber-900 mb-10">Katılım</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-100 text-green-800 mb-6">
                        ✓ {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="art-deco-input w-full" required>
                        
                        <div class="flex justify-center gap-4">
                            <label v-for="opt in [{v:'attending',t:'Geliyorum'},{v:'not_attending',t:'Gelemiyorum'},{v:'maybe',t:'Belki'}]" :key="opt.v" class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="px-6 py-3 border-2 border-amber-400 text-amber-800 transition-all peer-checked:bg-amber-800 peer-checked:text-amber-100 peer-checked:border-amber-800">
                                    {{ opt.t }}
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="art-deco-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Mesajınız (opsiyonel)" class="art-deco-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 bg-amber-800 text-amber-100 text-lg font-medium hover:bg-amber-700 transition-colors disabled:opacity-50">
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
.art-deco-bg {
    background: linear-gradient(180deg, #fffbeb 0%, #fef3c7 30%, #fde68a 60%, #fffbeb 100%);
}

.art-deco-lines {
    background-image: 
        repeating-linear-gradient(45deg, #92400e 0, #92400e 1px, transparent 1px, transparent 20px),
        repeating-linear-gradient(-45deg, #92400e 0, #92400e 1px, transparent 1px, transparent 20px);
}

.art-deco-ornament {
    font-size: 1.5rem;
    color: #d97706;
    letter-spacing: 0.5em;
}

.art-deco-line {
    height: 2px;
    background: linear-gradient(90deg, transparent, #92400e, transparent);
}

.art-deco-frame {
    border: 4px solid #92400e;
    padding: 8px;
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
}

.font-art-deco {
    font-family: 'Playfair Display', 'Didot', serif;
    font-weight: 700;
    letter-spacing: 0.05em;
}

.art-deco-input {
    padding: 1rem 0;
    background: transparent;
    border: none;
    border-bottom: 2px solid #d97706;
    color: #78350f;
    outline: none;
    font-size: 1rem;
    text-align: center;
    transition: all 0.3s;
}

.art-deco-input:focus {
    border-bottom-color: #92400e;
}

.art-deco-input::placeholder { color: rgba(120, 53, 15, 0.4); }
.art-deco-input option { background: #fffbeb; color: #78350f; }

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
