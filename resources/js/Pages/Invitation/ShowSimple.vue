<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';

const props = defineProps({ 
    event: Object,
    attributionText: { type: String, default: '' },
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

const eventTypeLabel = computed(() => {
    const types = {
        'dugun': 'Düğün Davetiyesi',
        'nisan': 'Nişan Davetiyesi',
        'sunnet': 'Sünnet Davetiyesi',
        'dogum_gunu': 'Doğum Günü Davetiyesi'
    };
    return types[props.event.type] || 'Davetiye';
});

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

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
        <div class="relative z-10">
            
            <!-- Hero Section - Text Only -->
            <section class="min-h-screen flex flex-col items-center justify-center px-6 py-20 text-center">
                <div class="scroll-animate max-w-2xl mx-auto">
                    <!-- Decorative Line -->
                    <div class="flex items-center justify-center gap-4 mb-8">
                        <div class="w-16 h-px bg-slate-300"></div>
                        <div class="w-2 h-2 rounded-full bg-slate-400"></div>
                        <div class="w-16 h-px bg-slate-300"></div>
                    </div>
                    
                    <!-- Event Type -->
                    <p class="text-xs uppercase tracking-[0.4em] text-slate-500 mb-6">
                        {{ eventTypeLabel }}
                    </p>
                    
                    <!-- Title -->
                    <h1 class="text-4xl sm:text-5xl md:text-6xl font-serif text-slate-800 mb-6 leading-tight">
                        {{ event.title }}
                    </h1>
                    
                    <!-- Decorative Divider -->
                    <div class="w-24 h-0.5 bg-gradient-to-r from-transparent via-slate-400 to-transparent mx-auto mb-8"></div>
                    
                    <!-- Date & Time -->
                    <div class="space-y-2">
                        <p class="text-xl text-slate-700 font-light">{{ formattedDate }}</p>
                        <p class="text-lg text-slate-500">Saat {{ formattedTime }}</p>
                    </div>
                    
                    <!-- Decorative Line -->
                    <div class="flex items-center justify-center gap-4 mt-12">
                        <div class="w-16 h-px bg-slate-300"></div>
                        <div class="w-2 h-2 rounded-full bg-slate-400"></div>
                        <div class="w-16 h-px bg-slate-300"></div>
                    </div>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-16 px-6 text-center bg-slate-50">
                <div class="scroll-animate">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-500 mb-8">Kalan Süre</p>
                    <div class="flex justify-center gap-6 sm:gap-10">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" :key="key" class="text-center">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 border border-slate-300 rounded-lg flex items-center justify-center mb-2 bg-white">
                                <span class="text-2xl sm:text-3xl font-light text-slate-700 tabular-nums">
                                    {{ String(val).padStart(2, '0') }}
                                </span>
                            </div>
                            <div class="text-xs uppercase tracking-wider text-slate-500">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-20 px-6 text-center bg-white">
                <div class="scroll-animate max-w-md mx-auto">
                    <svg class="w-10 h-10 mx-auto mb-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <h2 class="text-xl font-serif text-slate-800 mb-2">{{ event.location.name }}</h2>
                    <p class="text-slate-600 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-8 py-3 border border-slate-800 text-slate-800 hover:bg-slate-800 hover:text-white transition-all duration-300">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Message -->
            <section v-if="event.special_message" class="py-20 px-6 text-center bg-slate-50">
                <div class="scroll-animate max-w-lg mx-auto">
                    <svg class="w-8 h-8 mx-auto mb-6 text-slate-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                    </svg>
                    <p class="text-xl font-light text-slate-700 italic leading-relaxed font-serif">
                        {{ event.special_message }}
                    </p>
                </div>
            </section>

            <!-- Share -->
            <section class="py-12 px-6 text-center bg-slate-50 border-t border-slate-200">
                <div class="scroll-animate">
                    <p class="text-xs uppercase tracking-widest text-slate-500 mb-6">Paylaş</p>
                    <div class="flex justify-center gap-3">
                        <button @click="shareWhatsApp" class="w-12 h-12 border border-slate-300 bg-white text-slate-600 flex items-center justify-center hover:bg-slate-800 hover:text-white hover:border-slate-800 transition-all">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        </button>
                        <button @click="copyLink" class="w-12 h-12 border border-slate-300 bg-white text-slate-600 flex items-center justify-center hover:bg-slate-800 hover:text-white hover:border-slate-800 transition-all" :class="{ 'bg-green-100 border-green-300 text-green-600': linkCopied }">
                            <svg v-if="!linkCopied" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
                            <svg v-else class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Footer with Attribution -->
            <section class="py-8 px-6 text-center bg-white">
                <p v-if="attributionText" class="text-slate-500 text-sm mb-3">
                    {{ attributionText }}
                </p>
                <p class="text-slate-400 text-xs">
                    <a href="https://davetlink.tr" class="hover:text-slate-600 transition-colors">davetlink.tr</a>
                </p>
            </section>
        </div>
    </div>
</template>

<style scoped>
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
