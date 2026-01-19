<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
    flowerProducts: Array,
});

const showModal = ref(false);
const selectedFlower = ref(null);

const form = useForm({
    sender_name: '',
    flower_code: '',
    message: '',
});

const selectFlower = (product) => {
    selectedFlower.value = product;
    form.flower_code = product.code;
    showModal.value = true;
};

const submit = () => {
    form.post(route('gifts.public.flower', props.event.slug), {
        preserveScroll: true,
        onSuccess: () => {
            showModal.value = false;
            form.reset();
            selectedFlower.value = null;
        },
    });
};
</script>

<template>
    <section v-if="flowerProducts && flowerProducts.length" class="flower-section py-16 px-6">
        <div class="scroll-animate max-w-lg mx-auto">
            <div class="text-center mb-10">
                <span class="text-4xl mb-4 block">💐</span>
                <h2 class="text-2xl font-serif flower-title mb-2">Çiçek Gönder</h2>
                <p class="flower-subtitle text-sm">Mutluluklarına çiçekle ortak olun</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <button
                    v-for="product in flowerProducts"
                    :key="product.id"
                    @click="selectFlower(product)"
                    class="flower-card p-4 rounded-2xl text-center transition-all hover:scale-105"
                >
                    <img :src="product.image" :alt="product.name" class="w-full aspect-square object-cover rounded-xl mb-3">
                    <h3 class="font-semibold flower-name">{{ product.name }}</h3>
                    <p class="flower-price text-lg font-bold mt-1">{{ product.price }}₺</p>
                </button>
            </div>
        </div>

        <!-- Order Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="showModal = false"></div>
            <div class="relative flower-modal w-full max-w-md rounded-3xl p-6">
                <button @click="showModal = false" class="absolute top-4 right-4 text-2xl hover:scale-110 transition-transform">✕</button>
                
                <div class="text-center mb-6">
                    <img :src="selectedFlower?.image" :alt="selectedFlower?.name" class="w-24 h-24 object-cover rounded-2xl mx-auto mb-4">
                    <h3 class="text-xl font-bold">{{ selectedFlower?.name }}</h3>
                    <p class="text-2xl font-bold flower-price mt-2">{{ selectedFlower?.price }}₺</p>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <input
                        v-model="form.sender_name"
                        type="text"
                        placeholder="Gönderen Adı"
                        class="flower-input w-full"
                        required
                    >
                    <textarea
                        v-model="form.message"
                        rows="3"
                        placeholder="Mesajınız (opsiyonel)"
                        class="flower-input w-full resize-none"
                    ></textarea>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-4 flower-button rounded-xl font-bold text-lg transition-all disabled:opacity-50"
                    >
                        Siparişi Tamamla
                    </button>
                </form>
                <p class="text-center text-xs flower-note mt-4">Demo amaçlı - ödeme alınmaz</p>
            </div>
        </div>
    </section>
</template>

<style scoped>
.flower-section {
    background-color: var(--background-color, #fdf2f8);
}

.flower-title {
    color: var(--text-color, #1f2937);
}

.flower-subtitle {
    color: var(--text-muted, #6b7280);
}

.flower-card {
    background: rgba(255, 255, 255, 0.6);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.flower-card:hover {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

.flower-name {
    color: var(--text-color, #1f2937);
}

.flower-price {
    color: var(--primary-color, #f43f5e);
}

.flower-modal {
    background: var(--background-color, #ffffff);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
}

.flower-input {
    padding: 1rem;
    background: rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 0.75rem;
    outline: none;
    color: var(--text-color, #1f2937);
}

.flower-input:focus {
    border-color: var(--primary-color, #f43f5e);
}

.flower-input::placeholder {
    color: var(--text-muted, #6b7280);
}

.flower-button {
    background-color: var(--primary-color, #f43f5e);
    color: white;
}

.flower-button:hover:not(:disabled) {
    filter: brightness(1.1);
}

.flower-note {
    color: var(--text-muted, #6b7280);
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
