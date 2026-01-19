<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    order: Object,
});

const statusForm = useForm({
    order_status: props.order.order_status,
    admin_notes: props.order.admin_notes || '',
});

const updateStatus = () => {
    statusForm.post(route('admin.flower-orders.updateStatus', props.order.id));
};
</script>

<template>
    <Head title="Sipariş Detayı" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Sipariş #{{ order.order_number }}</h2>
                </div>
                <Link :href="route('admin.flower-orders.index')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200">
                    ← Geri Dön
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-3 gap-6">
                    
                    <!-- Order Info -->
                    <div class="md:col-span-2 space-y-6">
                        <!-- Items -->
                        <div class="bg-white rounded-xl shadow p-6">
                            <h3 class="font-semibold text-lg mb-4">Sipariş Ürünleri</h3>
                            <div class="space-y-3">
                                <div v-for="item in order.items" :key="item.id" class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                    <div>
                                        <p class="font-medium">{{ item.product?.name }}</p>
                                        <p class="text-sm text-gray-600">Adet: {{ item.quantity }} x {{ item.price_per_item }}₺</p>
                                    </div>
                                    <p class="font-bold">{{ item.subtotal }}₺</p>
                                </div>
                            </div>
                            <div class="border-t mt-4 pt-4 flex justify-between font-bold text-lg">
                                <span>Toplam:</span>
                                <span class="text-rose-600">{{ order.total_amount }}₺</span>
                            </div>
                        </div>

                        <!-- Delivery Info -->
                        <div class="bg-white rounded-xl shadow p-6">
                            <h3 class="font-semibold text-lg mb-4">Teslimat Bilgileri</h3>
                            <div class="space-y-3 text-sm">
                                <div><span class="text-gray-600">Alıcı:</span> <strong>{{ order.recipient_name }}</strong></div>
                                <div><span class="text-gray-600">Telefon:</span> <strong>{{ order.recipient_phone }}</strong></div>
                                <div><span class="text-gray-600">Adres:</span> <p class="mt-1">{{ order.delivery_address }}</p></div>
                                <div><span class="text-gray-600">Tarih:</span> <strong>{{ new Date(order.delivery_date).toLocaleDateString('tr-TR') }}</strong></div>
                                <div v-if="order.delivery_time"><span class="text-gray-600">Saat:</span> <strong>{{ order.delivery_time }}</strong></div>
                                <div v-if="order.message" class="pt-3 border-t"><span class="text-gray-600">Mesaj:</span> <p class="mt-1 italic">"{{ order.message }}"</p></div>
                            </div>
                        </div>
                    </div>

                    <!-- Status & Actions -->
                    <div class="md:col-span-1 space-y-6">
                        <!-- Update Status -->
                        <div class="bg-white rounded-xl shadow p-6">
                            <h3 class="font-semibold text-lg mb-4">Durum Güncelle</h3>
                            <form @submit.prevent="updateStatus" class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Sipariş Durumu</label>
                                    <select v-model="statusForm.order_status" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                        <option value="pending">Beklemede</option>
                                        <option value="confirmed">Onaylandı</option>
                                        <option value="preparing">Hazırlanıyor</option>
                                        <option value="shipped">Kargoda</option>
                                        <option value="delivered">Teslim Edildi</option>
                                        <option value="cancelled">İptal</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Admin Notu</label>
                                    <textarea v-model="statusForm.admin_notes" rows="3" 
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg resize-none"></textarea>
                                </div>

                                <button type="submit" :disabled="statusForm.processing"
                                        class="w-full py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50">
                                    {{ statusForm.processing ? 'Kaydediliyor...' : 'Güncelle' }}
                                </button>
                            </form>
                        </div>

                        <!-- Payment Info -->
                        <div class="bg-white rounded-xl shadow p-6">
                            <h3 class="font-semibold text-lg mb-4">Ödeme Bilgisi</h3>
                            <div class="space-y-2 text-sm">
                                <div><span class="text-gray-600">Durum:</span> <strong>{{ order.payment_status }}</strong></div>
                                <div v-if="order.payment_method"><span class="text-gray-600">Yöntem:</span> <strong>{{ order.payment_method }}</strong></div>
                                <div v-if="order.payment_transaction_id"><span class="text-gray-600">İşlem ID:</span> <p class="font-mono text-xs mt-1">{{ order.payment_transaction_id }}</p></div>
                            </div>
                        </div>

                        <!-- Meta -->
                        <div class="bg-white rounded-xl shadow p-6">
                            <h3 class="font-semibold text-lg mb-4">Bilgi</h3>
                            <div class="space-y-2 text-xs text-gray-600">
                                <div>Oluşturulma: {{ new Date(order.created_at).toLocaleString('tr-TR') }}</div>
                                <div>Gönderen: {{ order.sender_name }}</div>
                                <div>Davetiye: {{ order.event?.title }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
