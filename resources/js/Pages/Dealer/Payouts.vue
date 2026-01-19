<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    payouts: Object,
    availableBalance: Number,
    minimumPayout: Number,
});

const showRequestModal = ref(false);

const form = useForm({
    amount: '',
    iban: '',
    account_holder: '',
});

const submit = () => {
    form.post(route('dealer.payouts.store'), {
        onSuccess: () => {
            showRequestModal.value = false;
            form.reset();
        },
    });
};

const getStatusBadge = (status) => {
    const badges = {
        pending: 'bg-yellow-100 text-yellow-700',
        processing: 'bg-blue-100 text-blue-700',
        completed: 'bg-green-100 text-green-700',
        rejected: 'bg-red-100 text-red-700',
    };
    return badges[status] || 'bg-gray-100 text-gray-700';
};

const getStatusLabel = (status) => {
    const labels = { pending: 'Bekliyor', processing: 'İşleniyor', completed: 'Tamamlandı', rejected: 'Reddedildi' };
    return labels[status] || status;
};

const formatIban = (iban) => {
    return iban.replace(/(.{4})/g, '$1 ').trim();
};
</script>

<template>
    <Head title="Ödemeler - Bayi Paneli" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Ödemeler</h2>
                    <p class="text-gray-500 text-sm mt-1">Komisyon ödemelerinizi talep edin</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
                <!-- Balance Card -->
                <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl p-8 text-white shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-white/70 mb-2">Çekilebilir Bakiye</div>
                            <div class="text-4xl font-bold">{{ parseFloat(availableBalance).toLocaleString('tr-TR') }} ₺</div>
                            <div class="text-white/70 text-sm mt-2">Minimum çekim: {{ minimumPayout }} ₺</div>
                        </div>
                        <button 
                            @click="showRequestModal = true"
                            :disabled="availableBalance < minimumPayout"
                            class="px-8 py-4 bg-white text-green-600 rounded-xl font-bold hover:bg-green-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            Ödeme Talep Et
                        </button>
                    </div>
                </div>

                <!-- Payout History -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Ödeme Geçmişi</h3>
                    </div>
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tutar</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">IBAN</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Durum</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tarih</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="payout in payouts.data" :key="payout.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    {{ parseFloat(payout.amount).toLocaleString('tr-TR') }} ₺
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 font-mono">
                                    {{ formatIban(payout.iban) }}
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="getStatusBadge(payout.status)" class="px-3 py-1 rounded-full text-sm font-medium">
                                        {{ getStatusLabel(payout.status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ new Date(payout.created_at).toLocaleDateString('tr-TR') }}
                                </td>
                            </tr>
                            <tr v-if="!payouts.data?.length">
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    <div class="text-4xl mb-4">💰</div>
                                    <p>Henüz ödeme talebiniz bulunmuyor.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Request Modal -->
        <Teleport to="body">
            <div v-if="showRequestModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-black/50" @click="showRequestModal = false"></div>
                <div class="relative bg-white rounded-2xl p-8 max-w-md w-full shadow-2xl">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Ödeme Talep Et</h3>
                    
                    <form @submit.prevent="submit" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tutar (₺) *</label>
                            <input 
                                v-model="form.amount"
                                type="number"
                                :max="availableBalance"
                                :min="minimumPayout"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                                :placeholder="`Max: ${availableBalance} ₺`"
                            />
                            <p v-if="form.errors.amount" class="text-red-500 text-sm mt-1">{{ form.errors.amount }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">IBAN *</label>
                            <input 
                                v-model="form.iban"
                                type="text"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100 font-mono"
                                placeholder="TR00 0000 0000 0000 0000 0000 00"
                            />
                            <p v-if="form.errors.iban" class="text-red-500 text-sm mt-1">{{ form.errors.iban }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hesap Sahibi *</label>
                            <input 
                                v-model="form.account_holder"
                                type="text"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                                placeholder="Ad Soyad"
                            />
                            <p v-if="form.errors.account_holder" class="text-red-500 text-sm mt-1">{{ form.errors.account_holder }}</p>
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="button" @click="showRequestModal = false" class="flex-1 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                                İptal
                            </button>
                            <button type="submit" :disabled="form.processing" class="flex-1 py-3 bg-green-500 text-white rounded-xl font-medium hover:bg-green-600 transition-colors disabled:opacity-50">
                                {{ form.processing ? 'Gönderiliyor...' : 'Talep Gönder' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </AuthenticatedLayout>
</template>
