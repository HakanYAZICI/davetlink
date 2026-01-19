<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    users: Object,
    stats: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const role = ref(props.filters?.role || '');
const status = ref(props.filters?.status || '');

const applyFilters = () => {
    router.get(route('admin.users.index'), {
        search: search.value,
        role: role.value,
        status: status.value,
    }, { preserveState: true });
};

const deleteUser = (user) => {
    if (confirm(`${user.name} kullanıcısını silmek istediğinize emin misiniz?`)) {
        router.delete(route('admin.users.destroy', user.id));
    }
};

const isAdmin = (user) => user.roles?.some((role) => role.name === 'admin');
</script>

<template>
    <Head title="Kullanıcı Yönetimi" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Kullanıcılar 👥</h2>
                    <p class="text-gray-500 text-sm mt-1">Tüm kullanıcıları yönetin</p>
                </div>
                <Link :href="route('admin.dashboard')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                    ← Dashboard'a Dön
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Toplam Kullanıcı</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.total }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Doğrulanmış</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.verified }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Bu Ay</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.this_month }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-xl shadow border border-gray-100 p-4">
                    <div class="flex flex-wrap gap-4">
                        <div class="flex-1 min-w-[200px]">
                            <input 
                                v-model="search"
                                type="text" 
                                placeholder="Ad, e-posta veya telefon ara..." 
                                class="w-full rounded-lg border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                                @keyup.enter="applyFilters"
                            />
                        </div>
                        <select v-model="role" @change="applyFilters" class="rounded-lg border-gray-200 text-sm">
                            <option value="">Tüm Roller</option>
                            <option value="admin">Admin</option>
                            <option value="dealer">Bayi</option>
                            <option value="user">Kullanıcı</option>
                        </select>
                        <select v-model="status" @change="applyFilters" class="rounded-lg border-gray-200 text-sm">
                            <option value="">Tüm Durumlar</option>
                            <option value="verified">Doğrulanmış</option>
                            <option value="unverified">Doğrulanmamış</option>
                        </select>
                        <button @click="applyFilters" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                            Filtrele
                        </button>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kullanıcı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paket</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kayıt Tarihi</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="user in users.data" :key="user.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                                            {{ user.name.charAt(0).toUpperCase() }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                                            <div class="text-sm text-gray-500">{{ user.email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span 
                                        v-for="role in user.roles" 
                                        :key="role.id"
                                        :class="{
                                            'bg-red-100 text-red-800': role.name === 'admin',
                                            'bg-amber-100 text-amber-800': role.name === 'dealer',
                                            'bg-blue-100 text-blue-800': role.name === 'user',
                                            'bg-purple-100 text-purple-800': role.name === 'moderator',
                                        }"
                                        class="px-2 py-1 text-xs font-medium rounded-full"
                                    >
                                        {{ role.name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span v-if="user.package" :class="{
                                        'bg-blue-100 text-blue-800': user.package.slug === 'temel',
                                        'bg-purple-100 text-purple-800': user.package.slug === 'premium',
                                        'bg-amber-100 text-amber-800': user.package.slug === 'ozel-tasarim',
                                    }" class="px-2 py-1 text-xs font-medium rounded-full">
                                        {{ user.package.name }}
                                    </span>
                                    <span v-else class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                                        Temel
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span v-if="user.email_verified_at" class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                        ✓ Doğrulanmış
                                    </span>
                                    <span v-else class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                        Bekliyor
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ new Date(user.created_at).toLocaleDateString('tr-TR') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <Link :href="route('admin.users.show', user.id)" class="text-blue-600 hover:text-blue-900 mr-3">Görüntüle</Link>
                                    <Link
                                        v-if="!isAdmin(user)"
                                        :href="route('admin.users.impersonate', user.id)"
                                        method="post"
                                        as="button"
                                        class="text-indigo-600 hover:text-indigo-900 mr-3"
                                    >
                                        Paneli Gör
                                    </Link>
                                    <button @click="deleteUser(user)" class="text-red-600 hover:text-red-900">Sil</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div v-if="users.links && users.links.length > 3" class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500">
                                {{ users.from }} - {{ users.to }} / {{ users.total }} kullanıcı
                            </p>
                            <div class="flex gap-2">
                                <Link 
                                    v-for="link in users.links" 
                                    :key="link.label"
                                    :href="link.url || '#'"
                                    :class="[
                                        'px-3 py-1 rounded text-sm',
                                        link.active ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100',
                                        !link.url && 'opacity-50 cursor-not-allowed'
                                    ]"
                                    v-html="link.label"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
