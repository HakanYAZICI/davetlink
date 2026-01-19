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

const backgroundImage = computed(() => props.event.photo || '/images/weddings/elvis-bekmanis-WJc87MVcDaA-unsplash.jpg');

// Magic sparkles
const sparkles = ref([]);
onMounted(() => { 
    updateCountdown(); 
    countdownInterval.value = setInterval(updateCountdown, 1000); 
    initScrollAnimations();
    for (let i = 0; i < 30; i++) {
        sparkles.value.push({
            left: Math.random() * 100,
            top: Math.random() * 100,
            delay: Math.random() * 4,
            size: 2 + Math.random() * 3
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
    <div class="min-h-screen relative overflow-hidden fairytale-bg">
        <!-- Magic sparkles -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden">
            <div 
                v-for="(s, i) in sparkles" 
                :key="i" 
                class="sparkle"
                :style="{ left: s.left + '%', top: s.top + '%', animationDelay: s.delay + 's', width: s.size + 'px', height: s.size + 'px' }"
            ></div>
        </div>

        <div class="relative z-10">
            
            <!-- Hero -->
            <section class="min-h-screen flex flex-col items-center justify-center text-center px-6">
                <div class="scroll-animate">
                    <div class="text-6xl mb-6 floating">🏰</div>
                    <p class="text-xs uppercase tracking-[0.4em] text-purple-300 mb-4">
                        {{ event.type === 'dugun' ? 'Masalsı Düğün Davetiyesi' : 'Özel Davetiye' }}
                    </p>
                    <h1 class="text-5xl sm:text-6xl font-fairytale text-white mb-6 leading-relaxed magic-glow">
                        {{ event.title }}
                    </h1>
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <span class="text-pink-300">✨</span>
                        <span class="text-purple-300">💫</span>
                        <span class="text-pink-300">✨</span>
                    </div>
                    <p class="text-xl font-light text-purple-200">{{ formattedDate }}</p>
                    <p class="text-pink-300 mt-2">Saat {{ formattedTime }}</p>
                </div>
            </section>

            <!-- Photo -->
            <section class="py-16 px-6">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="aspect-[4/5] fairytale-frame">
                        <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
                    </div>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-20 px-6 text-center">
                <div class="scroll-animate">
                    <p class="text-xs uppercase tracking-wider text-purple-300/70 mb-8">✨ Masalın Başlamasına ✨</p>
                    <div class="flex justify-center gap-8">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="text-5xl font-light text-white tabular-nums mb-2 magic-glow">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-xs text-purple-300/60">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-md mx-auto">
                    <div class="text-4xl mb-6 floating">🏯</div>
                    <h2 class="text-2xl font-fairytale text-white mb-3">{{ event.location.name }}</h2>
                    <p class="text-purple-200/70 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-4 fairytale-button font-medium hover:brightness-110 transition-all">
                        ✨ Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-20 px-6 text-center">
                <div class="scroll-animate max-w-lg mx-auto">
                    <div class="text-pink-400/50 text-5xl mb-6">✦</div>
                    <p class="text-2xl font-light text-white/90 italic leading-relaxed font-serif">
                        {{ event.special_message }}
                    </p>
                    <div class="text-pink-400/50 text-5xl mt-6">✦</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-20 px-6">
                <div class="scroll-animate max-w-md mx-auto text-center">
                    <h2 class="text-3xl font-fairytale text-white mb-10 magic-glow">Katılım Bildiriminiz</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-500/20 text-green-300 border border-green-400/30 rounded-2xl mb-6">
                        ✓ {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6">
                        <input v-model="form.name" type="text" placeholder="Adınız Soyadınız" class="fairytale-input w-full" required>
                        
                        <div class="flex justify-center gap-4">
                            <label v-for="opt in [{v:'attending',e:'👑',t:'Geliyorum'},{v:'not_attending',e:'💔',t:'Gelemiyorum'},{v:'maybe',e:'🦋',t:'Belki'}]" :key="opt.v" class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="w-24 h-24 rounded-full bg-purple-500/20 border border-purple-400/30 flex flex-col items-center justify-center gap-1 transition-all peer-checked:bg-pink-500/30 peer-checked:border-pink-400">
                                    <span class="text-2xl">{{ opt.e }}</span>
                                    <span class="text-xs text-purple-200">{{ opt.t }}</span>
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="fairytale-input w-full">
                            <option :value="0">1 Kişi</option><option :value="1">2 Kişi</option><option :value="2">3 Kişi</option><option :value="3">4 Kişi</option>
                        </select>

                        <textarea v-model="form.notes" rows="3" placeholder="Dilek mesajınız..." class="fairytale-input w-full resize-none"></textarea>

                        <button type="submit" :disabled="form.processing" 
                            class="w-full py-4 fairytale-button font-medium hover:brightness-110 transition-all disabled:opacity-50">
                            ✨ Gönder
                        </button>
                    </form>
                </div>
            </section>

            <ShareSection :event="event" />
        </div>
    </div>
</template>

<style scoped>
.fairytale-bg {
    background: linear-gradient(180deg, #1e1b4b 0%, #312e81 30%, #4c1d95 60%, #1e1b4b 100%);
}

.sparkle {
    position: absolute;
    background: white;
    border-radius: 50%;
    animation: twinkle 3s ease-in-out infinite;
}

@keyframes twinkle {
    0%, 100% { opacity: 0; transform: scale(0); }
    50% { opacity: 1; transform: scale(1); }
}

.floating {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.magic-glow {
    text-shadow: 0 0 20px rgba(216, 180, 254, 0.5), 0 0 40px rgba(216, 180, 254, 0.3);
}

.font-fairytale {
    font-family: 'Playfair Display', 'Fantasy', serif;
    font-style: italic;
}

.fairytale-frame {
    border: 4px solid rgba(216, 180, 254, 0.5);
    border-radius: 2rem;
    padding: 6px;
    background: linear-gradient(135deg, rgba(168, 85, 247, 0.2), rgba(236, 72, 153, 0.2));
    box-shadow: 0 0 30px rgba(168, 85, 247, 0.3);
}

.fairytale-button {
    background: linear-gradient(135deg, #a855f7, #ec4899);
    color: white;
    border-radius: 9999px;
}

.fairytale-input {
    padding: 1rem;
    background: rgba(168, 85, 247, 0.1);
    border: 1px solid rgba(216, 180, 254, 0.3);
    border-radius: 1rem;
    color: white;
    outline: none;
    font-size: 1rem;
    text-align: center;
    transition: all 0.3s;
}

.fairytale-input:focus {
    border-color: rgba(236, 72, 153, 0.6);
    box-shadow: 0 0 20px rgba(236, 72, 153, 0.2);
}

.fairytale-input::placeholder { color: rgba(216, 180, 254, 0.4); }
.fairytale-input option { background: #1e1b4b; color: white; }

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
