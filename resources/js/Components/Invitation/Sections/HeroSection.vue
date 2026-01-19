<script setup>
import { computed } from 'vue';

const props = defineProps({
    event: Object,
    design: Object,
    formattedDate: String,
    formattedTime: String,
});

const eventTypeLabel = computed(() => {
    const types = {
        'dugun': 'Düğün Davetiyesi',
        'nisan': 'Nişan Davetiyesi',
        'sunnet': 'Sünnet Davetiyesi',
        'dogum-gunu': 'Doğum Günü Davetiyesi',
    };
    return types[props.event.type] || 'Özel Davetiye';
});

const backgroundImage = computed(() => {
    // Prefer design hero image (S3 or local)
    if (props.design?.hero_image_url) {
        return props.design.hero_image_url;
    }
    // Fallback to older photo field or default
    return props.event.photo || '/images/weddings/katelyn-macmillan-MtwNya-3mac-unsplash.jpg';
});
</script>

<template>
    <section class="hero-section min-h-screen relative flex flex-col">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img 
                :src="backgroundImage" 
                alt="" 
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 hero-overlay"></div>
        </div>
        
        <!-- Content -->
        <div class="relative flex-1 flex flex-col items-center justify-end pb-16 px-6 text-center">
            <div class="scroll-animate">
                <p class="hero-subtitle text-xs uppercase tracking-[0.3em] mb-4">
                    {{ eventTypeLabel }}
                </p>
                <h1 class="hero-title text-5xl sm:text-6xl font-serif mb-6 leading-tight">
                    {{ event.title }}
                </h1>
                <div class="hero-divider flex items-center justify-center gap-4 mb-6">
                    <span class="h-px w-16 bg-current opacity-30"></span>
                    <span class="text-xl">💍</span>
                    <span class="h-px w-16 bg-current opacity-30"></span>
                </div>
                <p class="hero-date text-xl">{{ formattedDate }}</p>
                <p class="hero-time mt-2">Saat {{ formattedTime }}</p>
            </div>
        </div>
        
        <!-- Scroll indicator -->
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 hero-scroll-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>
</template>

<style scoped>
.hero-section {
    color: var(--text-color, #1f2937);
}

.hero-overlay {
    background: linear-gradient(
        to bottom,
        transparent 0%,
        rgba(0,0,0,0.1) 50%,
        var(--background-color, #fdf2f8) 100%
    );
}

.hero-subtitle {
    color: var(--primary-color, #f43f5e);
}

.hero-title {
    color: var(--text-color, #1f2937);
}

.hero-date {
    color: var(--text-color, #1f2937);
}

.hero-time {
    color: var(--text-muted, #6b7280);
}

.hero-scroll-icon {
    color: var(--primary-color, #f43f5e);
    opacity: 0.6;
}

.scroll-animate {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeUp 1s ease forwards;
}

@keyframes fadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
