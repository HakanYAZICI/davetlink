<script setup>
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
    order: Object,
});
</script>

<template>
    <Head :title="`Sipariş Başarılı - ${event.title}`" />

    <div class="min-h-screen bg-gray-50 flex items-center justify-center px-6">
        <div class="max-w-2xl w-full">
            <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                <div class="text-6xl mb-4">✅</div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Siparişiniz Alındı!</h1>
                <p class="text-gray-600 mb-6">Çiçek siparişiniz başarıyla oluşturuldu.</p>

                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="font-semibold text-lg mb-4">Sipariş Detayları</h3>
 
                    <div class="text-left space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sipariş No:</span>
                            <span class="font-mono font-semibold">{{ order.order_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Alıcı:</span>
                            <span class="font-medium">{{ order.recipient_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Teslimat Tarihi:</span>
                            <span class="font-medium">{{ new Date(order.delivery_date).toLocaleDateString('tr-TR') }}</span>
                        </div>
                        <div class="flex justify-between border-t pt-3">
                            <span class="text-gray-600">Toplam:</span>
                            <span class="font-bold text-rose-600 text-lg">{{ order.total_amount }}₺</span>
                        </div>
                    </div>

                    <div class="mt-4 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                        <p class="text-sm text-amber-800">
                            ⚠️ <strong>Ödeme Durumu:</strong> Beklemede<br>
                            PayTR entegrasyonu tamamlandığında ödeme yapabileceksiniz.
                        </p>
                    </div>
                </div>

                <div class="space-x-3">
                    <Link :href="`/davet/${event.slug}`"
                          class="inline-block px-6 py-3 bg-rose-600 text-white rounded-lg hover:bg-rose-700">
                        Davetiyeye Dön
                    </Link>
                </div>

                <p class="text-xs text-gray-500 mt-6">
                    Sipariş detayları {{ order.recipient_phone }} numarasına SMS ile gönderilecektir.
                </p>
            </div>
        </div>
    </div>
</template>
