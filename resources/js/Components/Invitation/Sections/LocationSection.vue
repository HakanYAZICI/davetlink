<script setup>
import { computed } from 'vue';

const props = defineProps({
    event: Object,
});

const directionsUrl = computed(() => {
    if (!props.event.location?.address) return null;
    return `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(props.event.location.name + ', ' + props.event.location.address)}`;
});
</script>

<template>
    <section v-if="event.location" class="location-section py-16 px-6">
        <div class="scroll-animate max-w-md mx-auto text-center">
            <div class="location-icon w-14 h-14 mx-auto mb-6 rounded-full flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h2 class="location-name text-2xl font-serif mb-2">{{ event.location.name }}</h2>
            <p class="location-address mb-8">{{ event.location.address }}</p>
            <a 
                v-if="directionsUrl"
                :href="directionsUrl" 
                target="_blank" 
                class="location-button inline-flex items-center gap-2 px-8 py-4 rounded-full font-medium transition-all hover:shadow-lg"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
                Yol Tarifi Al
            </a>
        </div>
    </section>
</template>

<style scoped>
.location-section {
    background-color: var(--background-color, #fdf2f8);
}

.location-icon {
    background-color: var(--primary-color, #f43f5e);
    color: white;
}

.location-name {
    color: var(--text-color, #1f2937);
}

.location-address {
    color: var(--text-muted, #6b7280);
}

.location-button {
    background-color: var(--primary-color, #f43f5e);
    color: white;
}

.location-button:hover {
    filter: brightness(1.1);
    transform: translateY(-1px);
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
