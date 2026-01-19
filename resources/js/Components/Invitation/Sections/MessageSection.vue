<script setup>
defineProps({
    event: Object,
});
</script>

<template>
    <section v-if="event.special_message" class="message-section py-16 px-6">
        <div class="scroll-animate max-w-lg mx-auto text-center">
            <div class="message-quote text-4xl mb-4">❝</div>
            <p class="message-text text-xl font-serif italic leading-relaxed">
                {{ event.special_message }}
            </p>
            <div class="message-quote text-4xl mt-4">❞</div>
        </div>
    </section>
</template>

<style scoped>
.message-section {
    background: linear-gradient(
        135deg,
        var(--background-color, #fdf2f8) 0%,
        rgba(255, 255, 255, 0.5) 100%
    );
}

.message-quote {
    color: var(--primary-color, #f43f5e);
    opacity: 0.3;
}

.message-text {
    color: var(--text-color, #1f2937);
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
