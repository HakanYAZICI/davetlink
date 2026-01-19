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

const backgroundImage = computed(() => props.event.photo || '/images/weddings/dmitry-schemelev-OEnKKXvdbDU-unsplash.jpg');

// Gold shimmer particles
const particles = ref([]);
onMounted(() => { 
    updateCountdown(); 
    countdownInterval.value = setInterval(updateCountdown, 1000); 
    initScrollAnimations();
    for (let i = 0; i < 20; i++) {
        particles.value.push({
            left: Math.random() * 100,
            delay: Math.random() * 5,
            duration: 3 + Math.random() * 4
        });
    }
});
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
    <div class="min-h-screen relative overflow-hidden dark-luxury-bg">
        <!-- Gold shimmer particles -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden z-5">
            <div 
                v-for="(p, i) in particles" 
                :key="i" 
                class="gold-particle"
                :style="{ left: p.left + '%', animationDelay: p.delay + 's', animationDuration: p.duration + 's' }"
            ></div>
        </div>

        <div class="relative z-10">
            
            <!-- Hero -->
            <section class="min-h-screen flex flex-col items-center justify-center text-center px-6">
                <div class="scroll-animate">
                    <div class="text-6xl mb-6">💎</div>
                    <p class="text-xs uppercase tracking-[0.5em] text-amber-400/80 mb-6">
                        {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : 'Özel Davetiye' }}
                    </p>
                    <h1 class="text-5xl sm:text-7xl font-serif text-white mb-6 leading-tight gold-shimmer">
                        {{ event.title }}
                    </h1>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <span class="h-px w-20 bg-gradient-to-r from-transparent to-amber-500/60"></span>
                        <span class="text-amber-400 text-2xl">◆</span>
                        <span class="h-px w-20 bg-gradient-to-l from-transparent to-amber-500/60"></span>
                    </div>
                    <p class="text-xl font-light text-white/80">{{ formattedDate }}</p>
                    <p class="text-amber-400 mt-2">Saat {{ formattedTime }}</p>
                </div>
            </section>

            <!-- Photo -->
            <section class="py-16 px-6">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="aspect-[4/5] overflow-hidden gold-frame">
                        <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
                    </div>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-20 px-6 text-center">
                <div class="scroll-animate">
                    <p class="text-xs uppercase tracking-[0.3em] text-amber-400/60 mb-10">Özel Güne Kalan</p>
                    <div class="flex justify-center gap-10">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="text-5xl font-light text-white tabular-nums mb-2 gold-shimmer">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-xs uppercase tracking-widest text-amber-400/50">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="w-16 h-16 mx-auto mb-8 rounded-full bg-amber-500/20 flex items-center justify-center">
                        <svg class="w-7 h-7 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-serif text-white mb-3">{{ event.location.name }}</h2>
                    <p class="text-white/50 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-4 gold-button text-black font-medium hover:brightness-110 transition-all">
                        Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <div class="text-amber-500/40 text-6xl mb-6">❝</div>
                    <p class="text-2xl font-light text-white/90 italic leading-relaxed font-serif">
                        {{ event.special_message }}
                    </p>
                    <div class="text-amber-500/40 text-6xl mt-6">❞</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-20 px-6">
                <div class="scroll-animate max-w-md mx-auto text-center">
                    <h2 class="text-3xl font-serif text-white mb-10">Katılım Bildiriminiz</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-500/20 text-green-300 mb-6">
                        ✓ {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="dark-input w-full" required>
                        
                        <div class="flex justify-center gap-4">
                            <label v-for="opt in [{v:'attending',e:'✓',t:'Geliyorum'},{v:'not_attending',e:'✗',t:'Gelemiyorum'},{v:'maybe',e:'?',t:'Belki'}]" :key="opt.v" class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="w-24 h-24 rounded-full bg-white/5 border border-amber-500/30 flex flex-col items-center justify-center gap-1 transition-all peer-checked:bg-amber-500/20 peer-checked:border-amber-500">
                                    <span class="text-2xl text-amber-400">{{ opt.e }}</span>
                                    <span class="text-xs text-white/60">{{ opt.t }}</span>
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="dark-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Mesajınız (opsiyonel)" class="dark-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 gold-button text-black text-lg font-medium hover:brightness-110 transition-all disabled:opacity-50">
                            Yanıtı Gönder
                        </button>
                    </form>
                </div>
            </section>

            <ShareSection :event="event" />
        </div>
    </div>
</template>

<style scoped>
.dark-luxury-bg {
    background: linear-gradient(180deg, #0a0a0f 0%, #0f0f18 50%, #0a0a0f 100%);
}

.gold-shimmer {
    background: linear-gradient(135deg, #d4af37 0%, #f4e4bc 25%, #d4af37 50%, #f4e4bc 75%, #d4af37 100%);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shimmer 3s ease-in-out infinite;
}

@keyframes shimmer {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.gold-frame {
    border: 3px solid;
    border-image: linear-gradient(135deg, #d4af37, #f4e4bc, #d4af37) 1;
}

.gold-button {
    background: linear-gradient(135deg, #d4af37 0%, #f4e4bc 50%, #d4af37 100%);
}

.gold-particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: #d4af37;
    border-radius: 50%;
    animation: float-up 6s ease-in-out infinite;
    opacity: 0;
}

@keyframes float-up {
    0% { transform: translateY(100vh); opacity: 0; }
    10% { opacity: 0.8; }
    90% { opacity: 0.8; }
    100% { transform: translateY(-100px); opacity: 0; }
}

.dark-input {
    padding: 1rem 0;
    background: transparent;
    border: none;
    border-bottom: 1px solid rgba(212, 175, 55, 0.3);
    color: white;
    outline: none;
    font-size: 1rem;
    text-align: center;
    transition: all 0.3s;
}

.dark-input:focus {
    border-bottom-color: #d4af37;
}

.dark-input::placeholder { color: rgba(255, 255, 255, 0.3); }
.dark-input option { background: #0a0a0f; color: white; }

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
