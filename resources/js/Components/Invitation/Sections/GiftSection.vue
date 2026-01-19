<script setup>
import { computed } from 'vue';

const props = defineProps({
    event: Object,
    giftTemplates: Object,
});

const hasGiftSettings = computed(() => props.event?.gift_settings?.iban);

const categories = {
    kitchen: { name: 'Mutfak', icon: '🍳' },
    home: { name: 'Ev', icon: '🏠' },
    decoration: { name: 'Dekorasyon', icon: '🎨' },
};
</script>

<template>
    <section v-if="giftTemplates && Object.keys(giftTemplates).length" class="gift-section py-16 px-6">
        <div class="scroll-animate max-w-lg mx-auto">
            <div class="text-center mb-10">
                <span class="text-4xl mb-4 block">🎁</span>
                <h2 class="text-2xl font-serif gift-title mb-2">Hediye Önerileri</h2>
                <p class="gift-subtitle text-sm">Çiftin hediye listesinden ilham alın</p>
            </div>

            <!-- IBAN Info -->
            <div v-if="hasGiftSettings" class="gift-iban-card p-6 rounded-2xl text-center mb-8">
                <p class="text-sm gift-subtitle mb-2">Banka Hesabı</p>
                <p class="font-mono text-lg gift-iban">{{ event.gift_settings.iban }}</p>
                <p v-if="event.gift_settings.bank_name" class="text-sm mt-2 gift-subtitle">
                    {{ event.gift_settings.bank_name }} - {{ event.gift_settings.account_holder }}
                </p>
            </div>

            <!-- Gift Categories -->
            <div v-for="(items, category) in giftTemplates" :key="category" class="mb-8">
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-2xl">{{ categories[category]?.icon || '🎁' }}</span>
                    <h3 class="font-semibold gift-category">{{ categories[category]?.name || category }}</h3>
                </div>
                
                <div class="grid grid-cols-2 gap-3">
                    <div
                        v-for="item in items"
                        :key="item.id"
                        class="gift-card p-3 rounded-xl"
                    >
                        <img :src="item.image" :alt="item.name" class="w-full aspect-square object-cover rounded-lg mb-2">
                        <h4 class="font-medium text-sm gift-name">{{ item.name }}</h4>
                        <p v-if="item.suggested_price" class="text-xs gift-price mt-1">~{{ item.suggested_price }}₺</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.gift-section {
    background: linear-gradient(180deg, var(--background-color, #fdf2f8) 0%, rgba(255,255,255,0.5) 100%);
}

.gift-title {
    color: var(--text-color, #1f2937);
}

.gift-subtitle {
    color: var(--text-muted, #6b7280);
}

.gift-iban-card {
    background: rgba(255, 255, 255, 0.6);
    border: 2px dashed var(--primary-color, #f43f5e);
}

.gift-iban {
    color: var(--text-color, #1f2937);
    letter-spacing: 0.1em;
}

.gift-category {
    color: var(--text-color, #1f2937);
}

.gift-card {
    background: rgba(255, 255, 255, 0.6);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.gift-name {
    color: var(--text-color, #1f2937);
}

.gift-price {
    color: var(--primary-color, #f43f5e);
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
