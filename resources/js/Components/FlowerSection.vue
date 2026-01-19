<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    event: Object,
    flowerProducts: Array,
});

const form = useForm({
    sender_name: '',
    flower_code: '',
    message: '',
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
    <section v-if="event.show_flower_section && flowerProducts.length" class="py-16 px-6 bg-gradient-to-b from-white to-rose-50">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-10">
                <div class="text-4xl mb-4">🌸</div>
                <h2 class="text-3xl font-serif text-gray-900 mb-2">Çiçek Gönder</h2>
                <p class="text-gray-600">Sevginizi bir çiçekle gösterin</p>
            </div>
            
            <form @submit.prevent="submit" class="space-y-6 bg-white p-8 rounded-xl shadow-lg">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Adınız Soyadınız</label>
                    <input 
                        v-model="form.sender_name"
                        type="text"
                        required
                        placeholder="Adınız Soyadınız"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-4">Çiçek Seçin</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div 
                            v-for="product in flowerProducts" 
                            :key="product.id"
                            @click="form.flower_code = product.code"
                            :class="{
                                'ring-2 ring-rose-500 bg-rose-50': form.flower_code === product.code,
                                'hover:shadow-md': form.flower_code !== product.code
                            }"
                            class="cursor-pointer p-4 border border-gray-200 rounded-lg transition-all"
                        >
                            <img 
                                v-if="product.image_url" 
                                :src="product.image_url" 
                                :alt="product.name"
                                class="w-full h-32 object-cover mb-3 rounded"
                            />
                            <h3 class="font-medium text-gray-900 mb-1">{{ product.name }}</h3>
                            <p class="text-rose-600 font-semibold">{{ product.price }} ₺</p>
                            <p v-if="product.description" class="text-xs text-gray-500 mt-2">{{ product.description }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mesajınız (Opsiyonel)</label>
                    <textarea 
                        v-model="form.message"
                        rows="3"
                        placeholder="Çiçekle birlikte iletmek istediğiniz mesajınız..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 resize-none"
                    ></textarea>
                </div>

                <button 
                    type="submit"
                    :disabled="form.processing || !form.flower_code"
                    class="w-full py-4 bg-rose-600 text-white font-medium rounded-lg hover:bg-rose-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center justify-center gap-2"
                >
                    <svg v-if="!form.processing" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                    </svg>
                    <span v-if="form.processing">Gönderiliyor...</span>
                    <span v-else>Sipariş Ver</span>
                </button>
            </form>
        </div>
    </section>
</template>
