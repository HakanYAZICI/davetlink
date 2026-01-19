<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
    cartItems: Array,
    total: Number,
});

const form = useForm({
    sender_name: '',
    recipient_name: '',
    recipient_phone: '',
    delivery_address: '',
    delivery_date: '',
    delivery_time: 'Sabah (09:00-12:00)',
    message: '',
});

const submit = () => {
    form.post(route('flower.order.place', props.event.slug));
};
</script>

<template>
    <Head :title="`Ödeme - ${event.title}`" />

    <div class="min-h-screen bg-gray-50">
        <div class="bg-white border-b">
            <div class="max-w-4xl mx-auto px-6 py-4">
                <Link :href="route('flower.cart.view', event.slug)" class="text-gray-600 hover:text-gray-900 inline-flex items-center gap-2">
                    ← Sepete Dön
                </Link>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6 py-12">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">💳 Teslimat Bilgileri</h1>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Form -->
                <div class="md:col-span-2">
                    <form @submit.prevent="submit" class="bg-white rounded-xl shadow p-6 space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gönderen Adı *</label>
                            <input v-model="form.sender_name" type="text" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500"
                                   placeholder="Adınız Soyadınız">
                            <p v-if="form.errors.sender_name" class="mt-1 text-sm text-red-600">{{ form.errors.sender_name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alıcı Adı *</label>
                            <input v-model="form.recipient_name" type="text" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500"
                                   placeholder="Alıcının Adı Soyadı">
                            <p v-if="form.errors.recipient_name" class="mt-1 text-sm text-red-600">{{ form.errors.recipient_name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alıcı Telefonu *</label>
                            <input v-model="form.recipient_phone" type="tel" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500"
                                   placeholder="05xx xxx xx xx">
                            <p v-if="form.errors.recipient_phone" class="mt-1 text-sm text-red-600">{{ form.errors.recipient_phone }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Teslimat Adresi *</label>
                            <textarea v-model="form.delivery_address" rows="3" required
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 resize-none"
                                      placeholder="Tam adres..."></textarea>
                            <p v-if="form.errors.delivery_address" class="mt-1 text-sm text-red-600">{{ form.errors.delivery_address }}</p>
                        </div>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Teslimat Tarihi *</label>
                                <input v-model="form.delivery_date" type="date" required
                                       :min="new Date().toISOString().split('T')[0]"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500">
                                <p v-if="form.errors.delivery_date" class="mt-1 text-sm text-red-600">{{ form.errors.delivery_date }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Teslimat Saati</label>
                                <select v-model="form.delivery_time"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500">
                                    <option>Sabah (09:00-12:00)</option>
                                    <option>Öğle (12:00-15:00)</option>
                                    <option>İkindi (15:00-18:00)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mesajınız</label>
                            <textarea v-model="form.message" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-rose-500 resize-none"
                                      placeholder="Karta yazılacak mesaj (opsiyonel)..."></textarea>
                        </div>

                        <button type="submit" :disabled="form.processing"
                                class="w-full py-4 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors font-medium disabled:opacity-50">
                            {{ form.processing ? 'İşleniyor...' : 'Siparişi Tamamla' }}
                        </button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="md:col-span-1">
                    <div class="bg-white rounded-xl shadow p-6 sticky top-6">
                        <h3 class="font-semibold text-lg mb-4">Sipariş Özeti</h3>
                        
                        <div class="space-y-3 mb-4">
                            <div v-for="item in cartItems" :key="item.id" class="flex justify-between text-sm">
                                <span>{{ item.name }} x{{ item.quantity }}</span>
                                <span class="font-medium">{{ (item.price * item.quantity).toFixed(2) }}₺</span>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <div class="flex justify-between font-bold text-lg">
                                <span>Toplam:</span>
                                <span class="text-rose-600">{{ total.toFixed(2) }}₺</span>
                            </div>
                        </div>

                        <p class="text-xs text-gray-500 mt-4">
                            ℹ️ Ödeme sonraki adımda PayTR ile güvenli şekilde yapılacaktır.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
