<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
    guests: Array,
});

const form = useForm({
    name: '',
    phone: '',
    email: '',
    plus_one: 0,
});

const submit = () => {
    form.post(route('guests.store'), {
        onSuccess: () => form.reset(),
    });
};

const deleteGuest = (id) => {
    if (confirm('Silmek istediğinize emin misiniz?')) {
        useForm({}).delete(route('guests.destroy', id));
    }
};
</script>

<template>
    <Head title="Davetli Listesi" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Davetli Listesi ({{ event.title }})
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Metrics -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm">Toplam Davetli</div>
                        <div class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ guests.length }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm">Katılacak</div>
                        <div class="text-3xl font-bold text-green-500">
                            {{ guests.filter(g => g.status === 'attending').length }}
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-gray-500 text-sm">Bekleyen</div>
                        <div class="text-3xl font-bold text-yellow-500">
                            {{ guests.filter(g => g.status === 'pending').length }}
                        </div>
                    </div>
                </div>

                <!-- Add Guest Form -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Yeni Davetli Ekle</h3>
                    <form @submit.prevent="submit" class="flex flex-col md:flex-row gap-4">
                        <input v-model="form.name" type="text" placeholder="Ad Soyad" class="rounded-md border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:ring-indigo-500" required>
                        <input v-model="form.phone" type="text" placeholder="Telefon (Opsiyonel)" class="rounded-md border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:ring-indigo-500">
                        <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                            Ekle
                        </button>
                    </form>
                </div>

                <!-- Guest List Table -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">İsim</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Telefon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">İşlem</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="guest in guests" :key="guest.id">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">{{ guest.name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ guest.phone || '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                        :class="{
                                            'bg-green-100 text-green-800': guest.status === 'attending',
                                            'bg-red-100 text-red-800': guest.status === 'not_attending',
                                            'bg-yellow-100 text-yellow-800': guest.status === 'pending' || guest.status === 'maybe'
                                        }">
                                        {{ guest.status === 'attending' ? 'Katılıyor' : (guest.status === 'pending' ? 'Bekliyor' : 'Katılmıyor') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button @click="deleteGuest(guest.id)" class="text-red-600 hover:text-red-900">Sil</button>
                                </td>
                            </tr>
                            <tr v-if="guests.length === 0">
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Henüz davetli yok.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
