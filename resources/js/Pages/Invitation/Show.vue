<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import ShareSection from '@/Components/ShareSection.vue';

const props = defineProps({ 
    event: Object, 
    flowerProducts: Array 
});

// Date formatting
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

// Countdown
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
    if (diff <= 0) { 
        eventPassed.value = true; 
        countdown.value = { days: 0, hours: 0, minutes: 0, seconds: 0 }; 
        return; 
    }
    countdown.value = {
        days: Math.floor(diff / (1000 * 60 * 60 * 24)),
        hours: Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)),
        minutes: Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60)),
        seconds: Math.floor((diff % (1000 * 60)) / 1000)
    };
};

// Directions
const directionsUrl = computed(() => {
    return props.event.location?.address 
        ? `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(props.event.location.name + ', ' + props.event.location.address)}` 
        : null;
});

// RSVP Form
const form = useForm({ 
    name: '', 
    status: 'attending', 
    plus_one: 0, 
    notes: '' 
});

const submit = () => {
    form.post(route('invitation.rsvp', props.event.slug), {
        preserveScroll: true,
        onSuccess: () => form.reset()
    });
};

// Background image
const backgroundImage = computed(() => props.event.photo || '/images/weddings/default-wedding.jpg');

onMounted(() => {
    updateCountdown();
    countdownInterval.value = setInterval(updateCountdown, 1000);
});

onUnmounted(() => {
    if (countdownInterval.value) clearInterval(countdownInterval.value);
});
</script>

<template>
    <Head :title="event.title" />

    <div class="min-h-screen bg-gradient-to-b from-rose-50 via-white to-amber-50">
        <div class="relative">
            
            <!-- Hero Section -->
            <section class="min-h-screen flex flex-col items-center justify-center text-center px-6 relative">
                <div class="absolute inset-0 opacity-10">
                    <img v-if="event.photo" :src="backgroundImage" alt="" class="w-full h-full object-cover">
                </div>
                <div class="relative z-10">
                    <p class="text-xs uppercase tracking-widest text-rose-600 mb-4">
                        {{ event.type === 'dugun' ? 'Düğün Davetiyesi' : event.type === 'nisan' ? 'Nişan Davetiyesi' : 'Özel Davetiye' }}
                    </p>
                    <h1 class="text-5xl sm:text-6xl font-serif text-gray-900 mb-6">
                        {{ event.title }}
                    </h1>
                    <div class="flex items-center justify-center gap-3 mb-6">
                        <span class="h-px w-16 bg-rose-300"></span>
                        <span class="text-rose-400">❤️</span>
                        <span class="h-px w-16 bg-rose-300"></span>
                    </div>
                    <p class="text-xl text-gray-700">{{ formattedDate }}</p>
                    <p class="text-gray-600 mt-2">Saat {{ formattedTime }}</p>
                </div>
            </section>

            <!-- Photo -->
            <section v-if="event.photo" class="py-16 px-6">
                <div class="max-w-md mx-auto">
                    <div class="aspect-[4/5] rounded-2xl overflow-hidden shadow-2xl">
                        <img :src="backgroundImage" alt="" class="w-full h-full object-cover">
                    </div>
                </div>
            </section>

            <!-- Countdown -->
            <section v-if="!eventPassed" class="py-20 px-6 text-center">
                <div class="max-w-2xl mx-auto">
                    <h2 class="text-2xl font-serif text-gray-900 mb-8">Geri Sayım</h2>
                    <div class="grid grid-cols-4 gap-4">
                        <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" 
                             :key="key" 
                             class="bg-white rounded-xl shadow-lg p-6">
                            <div class="text-4xl font-bold text-rose-600 mb-2">
                                {{ String(val).padStart(2, '0') }}
                            </div>
                            <div class="text-xs uppercase tracking-wider text-gray-600">{{ key }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Location -->
            <section v-if="event.location" class="py-20 px-6 text-center bg-white">
                <div class="max-w-md mx-auto">
                    <h2 class="text-2xl font-serif text-gray-900 mb-3">{{ event.location.name }}</h2>
                    <p class="text-gray-600 mb-8">{{ event.location.address }}</p>
                    <a v-if="directionsUrl" :href="directionsUrl" target="_blank" 
                        class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Yol Tarifi Al
                    </a>
                </div>
            </section>

            <!-- Special Message -->
            <section v-if="event.special_message" class="py-20 px-6 text-center">
                <div class="max-w-lg mx-auto">
                    <div class="text-rose-400 text-5xl mb-6">❝</div>
                    <p class="text-2xl font-light text-gray-700 italic leading-relaxed font-serif">
                        {{ event.special_message }}
                    </p>
                    <div class="text-rose-400 text-5xl mt-6">❞</div>
                </div>
            </section>

            <!-- RSVP -->
            <section class="py-20 px-6 bg-gradient-to-br from-rose-50 to-amber-50">
                <div class="max-w-md mx-auto text-center">
                    <h2 class="text-3xl font-serif text-gray-900 mb-10">Katılım Durumu</h2>
                    
                    <div v-if="$page.props.flash?.success" class="p-6 bg-green-100 text-green-800 rounded-lg mb-6">
                        ✓ {{ $page.props.flash.success }}
                    </div>

                    <form v-else @submit.prevent="submit" class="space-y-6 bg-white p-8 rounded-xl shadow-lg">
                        <input 
                            v-model="form.name" 
                            type="text" 
                            placeholder="Adınız Soyadınız" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500" 
                            required
                        >
                        
                        <div class="flex justify-center gap-3">
                            <label v-for="opt in [{v:'attending',t:'Geliyorum'},{v:'not_attending',t:'Gelemiyorum'},{v:'maybe',t:'Belki'}]" 
                                   :key="opt.v" 
                                   class="cursor-pointer">
                                <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                                <div class="px-6 py-3 border-2 border-gray-300 rounded-lg text-gray-700 transition-all peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700">
                                    {{ opt.t }}
                                </div>
                            </label>
                        </div>

                        <select v-if="form.status === 'attending'" v-model="form.plus_one" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                            <option :value="0">1 Kişi</option>
                            <option :value="1">2 Kişi</option>
                            <option :value="2">3 Kişi</option>
                            <option :value="3">4 Kişi</option>
                        </select>

                        <textarea 
                            v-model="form.notes" 
                            rows="3" 
                            placeholder="Mesajınız (opsiyonel)" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 resize-none"
                        ></textarea>

                        <button 
                            type="submit" 
                            :disabled="form.processing" 
                            class="w-full py-4 bg-rose-600 text-white text-lg font-medium rounded-lg hover:bg-rose-700 transition-colors disabled:opacity-50"
                        >
                            Gönder
                        </button>
                    </form>
                </div>
            </section>

            <!-- Share Section -->
            <ShareSection :event="event" />
        </div>
    </div>
</template>

<style scoped>
/* Optional animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
