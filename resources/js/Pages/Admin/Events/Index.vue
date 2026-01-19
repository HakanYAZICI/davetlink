<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    events: Object,
    stats: Object,
    types: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const type = ref(props.filters?.type || '');
const status = ref(props.filters?.status || '');

const applyFilters = () => {
    router.get(route('admin.events.index'), {
        search: search.value,
        type: type.value,
        status: status.value,
    }, { preserveState: true });
};

const deleteEvent = (event) => {
    if (confirm(`"${event.title}" davetiyesini silmek istediğinize emin misiniz?`)) {
        router.delete(route('admin.events.destroy', event.id));
    }
};

const typeLabels = {
    dugun: '💍 Düğün',
    nisan: '💎 Nişan',
    dogum_gunu: '🎂 Doğum Günü',
    sunnet: '🎉 Sünnet',
};
</script>

<template>
    <Head title="Davetiye Yönetimi" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Davetiyeler 💌</h2>
                    <p class="text-gray-500 text-sm mt-1">Tüm davetiyeleri görüntüleyin ve yönetin</p>
                </div>
                <Link :href="route('admin.dashboard')" class="px-4 py-2 bg-gray-100 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                    ← Dashboard'a Dön
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-rose-100 rounded-xl flex items-center justify-center text-rose-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Toplam</p>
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
                                <p class="text-sm text-gray-500">Yayında</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.published }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow border border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center text-yellow-600">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Taslak</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.draft }}</p>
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
                                placeholder="Başlık, slug veya kullanıcı ara..." 
                                class="w-full rounded-lg border-gray-200 text-sm focus:border-rose-500 focus:ring-rose-500"
                                @keyup.enter="applyFilters"
                            />
                        </div>
                        <select v-model="type" @change="applyFilters" class="rounded-lg border-gray-200 text-sm">
                            <option value="">Tüm Türler</option>
                            <option v-for="(label, key) in types" :key="key" :value="key">{{ label }}</option>
                        </select>
                        <select v-model="status" @change="applyFilters" class="rounded-lg border-gray-200 text-sm">
                            <option value="">Tüm Durumlar</option>
                            <option value="published">Yayında</option>
                            <option value="draft">Taslak</option>
                            <option value="archived">Arşivlenmiş</option>
                        </select>
                        <button @click="applyFilters" class="px-4 py-2 bg-rose-600 text-white rounded-lg text-sm font-medium hover:bg-rose-700 transition-colors">
                            Filtrele
                        </button>
                    </div>
                </div>

                <!-- Events Table -->
                <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Davetiye</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kullanıcı</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paket</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tür</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Misafir</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tarih</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="event in events.data" :key="event.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ event.title }}</div>
                                        <div class="text-xs text-gray-500">{{ event.slug }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ event.user?.name || 'N/A' }}</div>
                                    <div class="text-xs text-gray-500">{{ event.user?.email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span v-if="event.user?.package" :class="{
                                        'bg-blue-100 text-blue-800': event.user.package.slug === 'temel',
                                        'bg-purple-100 text-purple-800': event.user.package.slug === 'premium',
                                        'bg-amber-100 text-amber-800': event.user.package.slug === 'ozel-tasarim',
                                    }" class="px-2 py-1 text-xs font-medium rounded-full">
                                        {{ event.user.package.name }}
                                    </span>
                                    <span v-else class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-600">
                                        Temel
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    {{ typeLabels[event.type] || event.type }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ event.guests_count || 0 }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="{
                                        'bg-green-100 text-green-800': event.status === 'published',
                                        'bg-yellow-100 text-yellow-800': event.status === 'draft',
                                        'bg-gray-100 text-gray-800': event.status === 'archived',
                                    }" class="px-2 py-1 text-xs font-medium rounded-full">
                                        {{ event.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ new Date(event.date).toLocaleDateString('tr-TR') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a :href="`/davet/${event.slug}`" target="_blank" class="text-gray-600 hover:text-gray-900 mr-3">Önizle</a>
                                    <Link :href="route('admin.events.show', event.id)" class="text-rose-600 hover:text-rose-900 mr-3">Detay</Link>
                                    <button @click="deleteEvent(event)" class="text-red-600 hover:text-red-900">Sil</button>
                                </td>
                            </tr>
                            <tr v-if="!events.data?.length">
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                    Henüz davetiye bulunmuyor.
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div v-if="events.links && events.links.length > 3" class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500">
                                {{ events.from }} - {{ events.to }} / {{ events.total }} davetiye
                            </p>
                            <div class="flex gap-2">
                                <Link 
                                    v-for="link in events.links" 
                                    :key="link.label"
                                    :href="link.url || '#'"
                                    :class="[
                                        'px-3 py-1 rounded text-sm',
                                        link.active ? 'bg-rose-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100',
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
