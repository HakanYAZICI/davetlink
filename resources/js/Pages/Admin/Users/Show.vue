<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    user: Object,
    payments: Array,
});

const deleteUser = () => {
    if (confirm(`${props.user.name} kullanıcısını silmek istediğinize emin misiniz?`)) {
        router.delete(route('admin.users.destroy', props.user.id));
    }
};

const isAdminUser = computed(() => props.user.roles?.some((role) => role.name === 'admin'));
</script>

<template>
    <Head :title="`Kullanıcı: ${user.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ user.name }}</h2>
                    <p class="text-gray-500 text-sm mt-1">Kullanıcı Detayları</p>
                </div>
                <Link :href="route('admin.users.index')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                    ← Kullanıcılara Dön
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- User Info Card -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 bg-gradient-to-r from-blue-500 to-indigo-600">
                        <div class="flex items-center gap-6">
                            <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center text-white text-3xl font-bold">
                                {{ user.name.charAt(0).toUpperCase() }}
                            </div>
                            <div class="text-white">
                                <h3 class="text-2xl font-bold">{{ user.name }}</h3>
                                <p class="opacity-80">{{ user.email }}</p>
                                <p v-if="user.phone" class="opacity-80">{{ user.phone }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Rol</p>
                            <p class="font-medium">
                                <span 
                                    v-for="role in user.roles" 
                                    :key="role.id"
                                    class="px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-800"
                                >
                                    {{ role.name }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Durum</p>
                            <p class="font-medium">
                                <span v-if="user.email_verified_at" class="text-green-600">✓ Doğrulanmış</span>
                                <span v-else class="text-gray-500">Bekliyor</span>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Kayıt Tarihi</p>
                            <p class="font-medium">{{ new Date(user.created_at).toLocaleDateString('tr-TR') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Davetiye Sayısı</p>
                            <p class="font-medium">{{ user.events?.length || 0 }}</p>
                        </div>
                    </div>
                </div>

                <!-- User Events -->
                <div v-if="user.events?.length" class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Davetiyeler</h3>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Başlık</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tür</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Misafir</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="event in user.events" :key="event.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ event.title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ event.type }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ event.guests_count || 0 }}</td>
                                <td class="px-6 py-4">
                                    <span :class="{
                                        'bg-green-100 text-green-800': event.status === 'published',
                                        'bg-yellow-100 text-yellow-800': event.status === 'draft',
                                        'bg-gray-100 text-gray-800': event.status === 'archived',
                                    }" class="px-2 py-1 text-xs font-medium rounded-full">
                                        {{ event.status }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- User Payments -->
                <div v-if="payments?.length" class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900">Ödemeler</h3>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tutar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sağlayıcı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tarih</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="payment in payments" :key="payment.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">₺{{ payment.amount }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ payment.provider }}</td>
                                <td class="px-6 py-4">
                                    <span :class="{
                                        'bg-green-100 text-green-800': payment.status === 'paid',
                                        'bg-yellow-100 text-yellow-800': payment.status === 'pending',
                                        'bg-red-100 text-red-800': payment.status === 'failed',
                                    }" class="px-2 py-1 text-xs font-medium rounded-full">
                                        {{ payment.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ new Date(payment.created_at).toLocaleDateString('tr-TR') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Actions -->
                <div class="flex gap-4">
                    <Link
                        v-if="!isAdminUser"
                        :href="route('admin.users.impersonate', user.id)"
                        method="post"
                        as="button"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-colors"
                    >
                        Paneli Gör
                    </Link>
                    <button @click="deleteUser" class="px-6 py-3 bg-red-600 text-white rounded-xl font-medium hover:bg-red-700 transition-colors">
                        Kullanıcıyı Sil
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
