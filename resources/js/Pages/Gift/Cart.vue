<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
    cartItems: Array,
    total: Number,
});

const updateQuantity = (flowerId, quantity) => {
    router.post(route('flower.cart.update', props.event.slug), {
        flower_id: flowerId,
        quantity: quantity,
    }, {
        preserveScroll: true,
    });
};

const removeItem = (flowerId) => {
    updateQuantity(flowerId, 0);
};
</script>

<template>
    <Head :title="`Sepet - ${event.title}`" />

    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white border-b">
            <div class="max-w-4xl mx-auto px-6 py-4">
                <Link :href="`/davet/${event.slug}`" class="text-gray-600 hover:text-gray-900 inline-flex items-center gap-2">
                    ← {{ event.title }}
                </Link>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6 py-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">🛒 Sepetim</h1>

            <div v-if="cartItems.length === 0" class="bg-white rounded-xl p-12 text-center shadow">
                <div class="text-6xl mb-4">🌸</div>
                <p class="text-gray-500 mb-6">Sepetiniz boş</p>
                <Link :href="`/davet/${event.slug}/cicek-gonder`" 
                      class="inline-block px-6 py-3 bg-rose-600 text-white rounded-lg hover:bg-rose-700">
                    Çiçek Seçmeye Başla
                </Link>
            </div>

            <div v-else class="space-y-6">
                <!-- Cart Items -->
                <div class="bg-white rounded-xl shadow divide-y">
                    <div v-for="item in cartItems" :key="item.id" class="p-6 flex gap-4">
                        <img v-if="item.image_url" :src="item.image_url" :alt="item.name" 
                             class="w-24 h-24 object-cover rounded-lg">
                        <div v-else class="w-24 h-24 bg-rose-100 rounded-lg flex items-center justify-center text-4xl">
                            🌸
                        </div>

                        <div class="flex-1">
                            <h3 class="font-semibold text-lg text-gray-900">{{ item.name }}</h3>
                            <p class="text-rose-600 font-semibold mt-1">{{ item.price }}₺</p>
                            
                            <div class="flex items-center gap-3 mt-4">
                                <label class="text-sm text-gray-600">Adet:</label>
                                <select :value="item.quantity" 
                                        @change="updateQuantity(item.id, $event.target.value)"
                                        class="border border-gray-300 rounded px-3 py-1">
                                    <option v-for="n in 10" :key="n" :value="n">{{ n }}</option>
                                </select>
                                <button @click="removeItem(item.id)" 
                                        class="text-red-600 hover:text-red-800 text-sm ml-auto">
                                    Sil
                                </button>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="font-bold text-lg text-gray-900">
                                {{ (item.price * item.quantity).toFixed(2) }}₺
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Total -->
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex justify-between items-center text-xl font-bold">
                        <span>Toplam:</span>
                        <span class="text-rose-600">{{ total.toFixed(2) }}₺</span>
                    </div>

                    <Link :href="route('flower.checkout', event.slug)"
                          class="w-full mt-6 py-4 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors font-medium text-center block">
                        Ödemeye Geç →
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
