<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    applications: Object,
    stats: Object,
    partnerTypes: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const status = ref(props.filters?.status || '');
const type = ref(props.filters?.type || '');

const applyFilters = () => {
    router.get(route('admin.partner-applications.index'), {
        search: search.value || undefined,
        status: status.value || undefined,
        type: type.value || undefined,
    }, { preserveState: true });
};

const getStatusBadge = (s) => {
    const badges = {
        pending: 'bg-yellow-100 text-yellow-700',
        approved: 'bg-green-100 text-green-700',
        rejected: 'bg-red-100 text-red-700',
    };
    return badges[s] || 'bg-gray-100 text-gray-700';
};

const getStatusLabel = (s) => {
    const labels = { pending: 'Bekliyor', approved: 'Onaylandı', rejected: 'Reddedildi' };
    return labels[s] || s;
};

const getTypeIcon = (t) => {
    const icons = { organizer: '🎊', venue: '🏛️', dealer: '🤝', photographer: '📸' };
    return icons[t] || '👤';
};
</script>

<template>
    <Head title="Partner Başvuruları - Admin" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Partner Başvuruları</h2>
                    <p class="text-gray-500 text-sm mt-1">Bekleyen partner başvurularını yönetin</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <div class="text-3xl font-bold text-gray-900">{{ stats.total }}</div>
                        <div class="text-gray-500 text-sm">Toplam Başvuru</div>
                    </div>
                    <div class="bg-yellow-50 rounded-2xl p-6 border border-yellow-100">
                        <div class="text-3xl font-bold text-yellow-600">{{ stats.pending }}</div>
                        <div class="text-yellow-600 text-sm">Bekliyor</div>
                    </div>
                    <div class="bg-green-50 rounded-2xl p-6 border border-green-100">
                        <div class="text-3xl font-bold text-green-600">{{ stats.approved }}</div>
                        <div class="text-green-600 text-sm">Onaylanan</div>
                    </div>
                    <div class="bg-red-50 rounded-2xl p-6 border border-red-100">
                        <div class="text-3xl font-bold text-red-600">{{ stats.rejected }}</div>
                        <div class="text-red-600 text-sm">Reddedilen</div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
                    <div class="flex flex-wrap gap-4">
                        <input 
                            v-model="search"
                            @keyup.enter="applyFilters"
                            type="text" 
                            placeholder="Şirket adı, isim veya e-posta ara..."
                            class="flex-1 min-w-[200px] px-4 py-2 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                        />
                        <select v-model="status" @change="applyFilters" class="px-4 py-2 rounded-xl border border-gray-200">
                            <option value="">Tüm Durumlar</option>
                            <option value="pending">Bekliyor</option>
                            <option value="approved">Onaylandı</option>
                            <option value="rejected">Reddedildi</option>
                        </select>
                        <select v-model="type" @change="applyFilters" class="px-4 py-2 rounded-xl border border-gray-200">
                            <option value="">Tüm Tipler</option>
                            <option v-for="(label, key) in partnerTypes" :key="key" :value="key">{{ label }}</option>
                        </select>
                        <button @click="applyFilters" class="px-6 py-2 bg-rose-500 text-white rounded-xl hover:bg-rose-600 transition-colors">
                            Filtrele
                        </button>
                    </div>
                </div>

                <!-- Applications Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Şirket</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tip</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">İletişim</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Durum</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tarih</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600">İşlem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="app in applications.data" :key="app.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ app.company_name }}</div>
                                    <div class="text-sm text-gray-500">{{ app.city }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1">
                                        <span>{{ getTypeIcon(app.partner_type) }}</span>
                                        <span class="text-gray-700">{{ partnerTypes[app.partner_type] }}</span>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-900">{{ app.contact_name }}</div>
                                    <div class="text-sm text-gray-500">{{ app.email }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="getStatusBadge(app.status)" class="px-3 py-1 rounded-full text-sm font-medium">
                                        {{ getStatusLabel(app.status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ new Date(app.created_at).toLocaleDateString('tr-TR') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="route('admin.partner-applications.show', app.id)" 
                                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">
                                        İncele
                                    </Link>
                                </td>
                            </tr>
                            <tr v-if="!applications.data?.length">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    Henüz başvuru bulunmuyor
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div v-if="applications.links?.length > 3" class="px-6 py-4 border-t border-gray-100 flex justify-center gap-2">
                        <template v-for="link in applications.links" :key="link.label">
                            <Link v-if="link.url" 
                                :href="link.url" 
                                class="px-3 py-1 rounded-lg text-sm"
                                :class="link.active ? 'bg-rose-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                v-html="link.label"
                            />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
