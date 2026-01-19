<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    event: Object,
    flowerProducts: Array,
});

const form = useForm({
    sender_name: '',
    flower_code: '',
    message: '',
});

const eventDate = computed(() => {
    if (!props.event.date) return null;
    return new Date(props.event.date);
});

const isEventPassed = computed(() => {
    if (!eventDate.value) return false;
    return eventDate.value < new Date();
});

const isWreathEligible = computed(() => {
    if (!eventDate.value) return false;
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    return eventDate.value >= tomorrow;
});

const selectedProduct = computed(() => {
    return props.flowerProducts.find(p => p.code === form.flower_code);
});

const deliveryNote = computed(() => {
    if (isEventPassed.value) {
        return 'Düğün tarihi geçtiği için çiçeğiniz adrese gönderilecektir.';
    }
    return 'Çiçek düğün gününde teslim edilecektir.';
});

const submit = () => {
    form.post(route('gifts.public.flower', props.event.slug), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <Head :title="`Çiçek Gönder - ${event.title}`" />

    <div class="min-h-screen bg-gradient-to-br from-rose-50 via-pink-50 to-purple-50 relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-gradient-to-br from-pink-200 to-rose-200 rounded-full opacity-20 blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-gradient-to-br from-purple-200 to-pink-200 rounded-full opacity-20 blur-3xl animate-pulse" style="animation-delay: 3s"></div>
        </div>

        <!-- Header with Glassmorphism -->
        <div class="relative backdrop-blur-md bg-white/70 border-b border-white/20 shadow-lg">
            <div class="max-w-5xl mx-auto px-6 py-8">
                <a :href="`/davet/${event.slug}`" class="group inline-flex items-center gap-2 text-gray-600 hover:text-rose-600 transition-all duration-300 mb-6">
                    <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="font-medium">Davetiyeye Dön</span>
                </a>
                <div class="flex items-center gap-4">
                    <div class="text-6xl">🌸</div>
                    <div>
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent">Çiçek Gönder</h1>
                        <p class="text-gray-600 mt-2 text-lg">{{ event.title }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="relative max-w-5xl mx-auto px-6 py-12">
            <!-- Info Card -->
            <div class="backdrop-blur-xl bg-gradient-to-r from-blue-500/10 to-cyan-500/10 border border-blue-200/30 rounded-2xl p-6 mb-8 shadow-lg">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-blue-900 font-medium">{{ deliveryNote }}</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Sender Info Card -->
                <div class="backdrop-blur-xl bg-white/90 rounded-3xl shadow-2xl p-8 border border-white/50">
                    <label class="block text-lg font-bold text-gray-900 mb-4">
                        <span class="flex items-center gap-2">
                            <svg class="w-6 h-6 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Adınız Soyadınız
                        </span>
                    </label>
                    <input 
                        v-model="form.sender_name"
                        type="text"
                        required
                        placeholder="Adınız ve Soyadınız"
                        class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-rose-500/20 focus:border-rose-500 transition-all text-lg"
                    />
                </div>

                <!-- Flower Selection Card -->
                <div class="backdrop-blur-xl bg-white/90 rounded-3xl shadow-2xl p-8 border border-white/50">
                    <label class="block text-lg font-bold text-gray-900 mb-6">
                        <span class="flex items-center gap-2">
                            <span class="text-3xl">🌸</span>
                            Çiçek Seçimi
                        </span>
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div 
                            v-for="product in flowerProducts" 
                            :key="product.id"
                            @click="(product.code !== 'wreath' || isWreathEligible) && (form.flower_code = product.code)"
                            :class="{
                                'ring-4 ring-rose-500 bg-rose-50/50 shadow-2xl shadow-rose-500/20 scale-105': form.flower_code === product.code,
                                'opacity-40 cursor-not-allowed': product.code === 'wreath' && !isWreathEligible,
                            }"
                            class="group cursor-pointer backdrop-blur-sm bg-white/90 rounded-2xl overflow-hidden border-2 border-gray-100 hover:shadow-2xl hover:shadow-rose-200/30 transition-all duration-500 hover:-translate-y-2"
                        >
                            <div v-if="product.code === 'wreath' && !isWreathEligible" 
                                 class="absolute top-3 right-3 bg-gradient-to-r from-red-500 to-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg z-10">
                                Sipariş Kapalı
                            </div>
                            
                            <!-- Image -->
                            <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-rose-100 to-pink-100">
                                <img 
                                    v-if="product.image_url" 
                                    :src="product.image_url" 
                                    :alt="product.name"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                />
                                <div v-else class="w-full h-full flex items-center justify-center">
                                    <span class="text-8xl">🌸</span>
                                </div>
                                <!-- Gradient Overlay on Hover -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <h3 class="font-bold text-xl text-gray-900 mb-2 group-hover:text-rose-600 transition-colors">
                                    {{ product.name }}
                                </h3>
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-full font-bold text-lg shadow-lg">
                                        {{ product.price }} ₺
                                    </span>
                                    <svg v-if="form.flower_code === product.code" class="w-8 h-8 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <p v-if="product.description" class="text-sm text-gray-600 mt-3">
                                    {{ product.description }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message Card -->
                <div class="backdrop-blur-xl bg-white/90 rounded-3xl shadow-2xl p-8 border border-white/50">
                    <label class="block text-lg font-bold text-gray-900 mb-4">
                        <span class="flex items-center gap-2">
                            <svg class="w-6 h-6 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                            </svg>
                            Mesajınız (Opsiyonel)
                        </span>
                    </label>
                    <textarea 
                        v-model="form.message"
                        rows="4"
                        placeholder="Çiçekle birlikte iletmek istediğiniz mesajınız..."
                        class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-rose-500/20 focus:border-rose-500 resize-none transition-all text-lg"
                    ></textarea>
                </div>

                <!-- Submit Card -->
                <div class="backdrop-blur-xl bg-gradient-to-r from-white/90 to-white/70 rounded-3xl shadow-2xl p-8 border border-white/50">
                    <div class="flex items-center justify-between gap-6 flex-wrap">
                        <div v-if="selectedProduct" class="flex items-baseline gap-3">
                            <span class="text-gray-600 font-medium text-lg">Toplam:</span>
                            <span class="text-4xl font-bold bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent">
                                {{ selectedProduct.price }} ₺
                            </span>
                        </div>
                        <button 
                            type="submit"
                            :disabled="form.processing || !form.flower_code || !form.sender_name"
                            class="px-10 py-5 bg-gradient-to-r from-rose-500 to-pink-500 text-white font-bold rounded-2xl hover:from-rose-600 hover:to-pink-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-2xl shadow-rose-500/30 hover:shadow-rose-500/50 hover:scale-105 text-lg"
                        >
                            <span v-if="form.processing" class="flex items-center gap-3">
                                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Gönderiliyor...
                            </span>
                            <span v-else class="flex items-center gap-2">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Sipariş Ver
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>
