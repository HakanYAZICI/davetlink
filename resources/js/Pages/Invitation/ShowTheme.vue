<script setup>
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

// Section Components
import HeroSection from '@/Components/Invitation/Sections/HeroSection.vue';
import CountdownSection from '@/Components/Invitation/Sections/CountdownSection.vue';
import LocationSection from '@/Components/Invitation/Sections/LocationSection.vue';
import RsvpSection from '@/Components/Invitation/Sections/RsvpSection.vue';
import MessageSection from '@/Components/Invitation/Sections/MessageSection.vue';
import ShareSection from '@/Components/Invitation/Sections/ShareSection.vue';
import FlowerSection from '@/Components/Invitation/Sections/FlowerSection.vue';
import GiftSection from '@/Components/Invitation/Sections/GiftSection.vue';

const props = defineProps({
    event: Object,
    design: Object,
    theme: Object,
    cssVariables: String,
    flowerProducts: Array,
    giftTemplates: Object,
});

// Live Preview State
import { onMounted, onUnmounted, ref } from 'vue';
const designOverrides = ref(null);

const activeDesign = computed(() => {
    return designOverrides.value || props.design;
});

const activeCssVariables = computed(() => {
    if (designOverrides.value) {
        // Generating CSS string from overrides
        const d = designOverrides.value;
        return `
            --primary-color: ${d.primary_color};
            --secondary-color: ${d.secondary_color};
            --background-color: ${d.background_color};
            --font-family: ${d.font_family};
            --text-color: #1f2937;
        `;
    }
    return props.cssVariables;
});

// Listen for studio updates
const handleMessage = (event) => {
    if (event.data && event.data.type === 'UPDATE_DESIGN') {
        designOverrides.value = event.data.design;
    }
};

onMounted(() => {
    window.addEventListener('message', handleMessage);
});

onUnmounted(() => {
    window.removeEventListener('message', handleMessage);
});


// Turkish date formatting
const formattedDate = computed(() => {
    if (!props.event.date) return '';
    const date = new Date(props.event.date);
    const days = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
    const months = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];
    return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}, ${days[date.getDay()]}`;
});

const formattedTime = computed(() => {
    if (!props.event.time) return '';
    const time = props.event.time;
    if (time.includes('T')) return time.split('T')[1].slice(0, 5);
    return time.slice(0, 5);
});

// Check if section is enabled
const hasSection = (section) => {
    const d = activeDesign.value;
    if (!d?.components) return true; // Default: show all
    return d.components[section] !== false;
};
</script>

<template>
    <Head :title="event.title" />

    <div 
        class="min-h-screen theme-container"
        :style="activeCssVariables"
    >
        <!-- Hero Section -->
        <HeroSection 
            v-if="hasSection('hero')"
            :event="event"
            :design="activeDesign"
            :formatted-date="formattedDate"
            :formatted-time="formattedTime"
        />

        <!-- Countdown Section -->
        <CountdownSection 
            v-if="hasSection('countdown')"
            :event="event"
        />

        <!-- Location Section -->
        <LocationSection 
            v-if="hasSection('location')"
            :event="event"
        />

        <!-- Special Message Section -->
        <MessageSection 
            v-if="hasSection('message')"
            :event="event"
        />

        <!-- Gift Section (Premium) -->
        <!-- Flower Section (Premium) -->
        <!-- RSVP Section -->
        <RsvpSection 
            v-if="hasSection('rsvp')"
            :event="event"
        />

        <!-- Share Section -->
        <ShareSection 
            v-if="hasSection('share')"
            :event="event"
        />
    </div>
</template>

<style scoped>
.theme-container {
    background-color: var(--background-color, #fdf2f8);
    color: var(--text-color, #1f2937);
}
</style>

