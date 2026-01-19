<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
    giftSettings: Object,
    registryItems: Array,
    flowerOrders: Array,
});

const formIban = useForm({
    iban: props.giftSettings?.iban || '',
    bank_name: props.giftSettings?.bank_name || '',
    account_holder: props.giftSettings?.account_holder || '',
});

const formItem = useForm({
    name: '',
    link: '',
});

const submitIban = () => {
    formIban.post(route('gifts.updateSettings'), {
        preserveScroll: true,
    });
};

const submitItem = () => {
    formItem.post(route('gifts.storeRegistryItem'), {
        onSuccess: () => formItem.reset(),
        preserveScroll: true,
    });
};

const deleteItem = (id) => {
    if(confirm('Silmek istediğinize emin misiniz?')) {
        useForm({}).delete(route('gifts.destroyRegistryItem', id));
    }
}
</script>

<template>
    <Head title="Hediye ve Takı Yönetimi" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Hediye ve Çiçek Yönetimi
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- IBAN Settings -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">IBAN / Hediye Bilgileri</h3>
                    <p class="text-sm text-gray-500 mb-4">Bu bilgiler davetiyenizde "Hediye Gönder" kısmında görünecektir.</p>
                    
                    <form @submit.prevent="submitIban" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Banka Adı</label>
                            <input v-model="formIban.bank_name" type="text" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alıcı Adı Soyadı</label>
                            <input v-model="formIban.account_holder" type="text" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">IBAN</label>
                            <input v-model="formIban.iban" type="text" placeholder="TR..." class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600">
                        </div>
                        <div class="md:col-span-3 text-right">
                             <button type="submit" :disabled="formIban.processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Kaydet</button>
                        </div>
                    </form>
                </div>

                <!-- Wishlist -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Hediye Listesi (Wishlist)</h3>
                    <p class="text-sm text-gray-500 mb-4">İhtiyacınız olan ürünlerin linklerini ekleyin.</p>

                    <form @submit.prevent="submitItem" class="flex gap-4 mb-6">
                        <input v-model="formItem.name" type="text" placeholder="Ürün Adı (Örn: Kahve Makinesi)" class="flex-1 rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
                        <input v-model="formItem.link" type="url" placeholder="Link (https://...)" class="flex-1 rounded-md border-gray-300 dark:bg-gray-700 dark:text-white">
                        <button type="submit" :disabled="formItem.processing" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Ekle</button>
                    </form>

                    <div class="space-y-2">
                        <div v-for="item in registryItems" :key="item.id" class="flex justify-between items-center bg-gray-50 dark:bg-gray-700 p-3 rounded-lg">
                            <div>
                                <div class="font-medium dark:text-white">{{ item.name }}</div>
                                <a :href="item.link" target="_blank" class="text-sm text-blue-500 truncate block max-w-xs">{{ item.link }}</a>
                            </div>
                            <button @click="deleteItem(item.id)" class="text-red-500 hover:text-red-700">Sil</button>
                        </div>
                         <div v-if="registryItems.length === 0" class="text-center text-sm text-gray-400">Listeniz boş.</div>
                    </div>
                </div>

                <!-- Received Flower Orders -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                     <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Gelen Çiçek Siparişleri</h3>
                     <div v-if="flowerOrders.length === 0" class="text-center text-sm text-gray-400 py-4">Henüz çiçek siparişi gelmedi.</div>
                     <table v-else class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">Gönderen</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">Çiçek</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">Mesaj</th>
                                <th class="text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="order in flowerOrders" :key="order.id">
                                <td class="py-2 text-sm dark:text-white">{{ order.sender_name }}</td>
                                <td class="py-2 text-sm dark:text-gray-300">{{ order.flower_code }}</td>
                                <td class="py-2 text-sm dark:text-gray-300">{{ order.message }}</td>
                                <td class="py-2 text-sm">
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">{{ order.status }}</span>
                                </td>
                            </tr>
                        </tbody>
                     </table>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
