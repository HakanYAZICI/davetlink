<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    event: Object,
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

onMounted(() => {
    updateCountdown();
    countdownInterval.value = setInterval(updateCountdown, 1000);
});

onUnmounted(() => {
    if (countdownInterval.value) clearInterval(countdownInterval.value);
});
</script>

<template>
    <section v-if="!eventPassed" class="countdown-section py-16 px-6">
        <div class="scroll-animate max-w-lg mx-auto">
            <p class="text-center countdown-label text-xs uppercase tracking-[0.2em] mb-8">
                Kalan Süre
            </p>
            <div class="grid grid-cols-4 gap-4">
                <div v-for="(val, key) in { Gün: countdown.days, Saat: countdown.hours, Dakika: countdown.minutes, Saniye: countdown.seconds }" 
                     :key="key" 
                     class="countdown-item text-center p-4 rounded-2xl">
                    <div class="countdown-number text-3xl sm:text-4xl font-bold tabular-nums mb-1">
                        {{ String(val).padStart(2, '0') }}
                    </div>
                    <div class="countdown-text text-xs uppercase tracking-wider">{{ key }}</div>
                </div>
            </div>
        </div>
    </section>
    
    <section v-else class="countdown-section py-16 px-6 text-center">
        <div class="scroll-animate">
            <span class="text-4xl mb-4 block">🎉</span>
            <p class="countdown-passed">Etkinlik gerçekleşti!</p>
        </div>
    </section>
</template>

<style scoped>
.countdown-section {
    background-color: var(--background-color, #fdf2f8);
}

.countdown-label {
    color: var(--text-muted, #6b7280);
}

.countdown-item {
    background: rgba(255, 255, 255, 0.5);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.countdown-number {
    color: var(--primary-color, #f43f5e);
}

.countdown-text {
    color: var(--text-muted, #6b7280);
}

.countdown-passed {
    color: var(--text-color, #1f2937);
    font-size: 1.25rem;
}

.scroll-animate {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeUp 0.8s ease forwards;
}

@keyframes fadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
