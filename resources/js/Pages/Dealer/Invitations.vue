<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    invitations: Object,
});

const getTypeIcon = (type) => {
    const icons = { dugun: '💒', nisan: '💍', dogum_gunu: '🎂', sunnet: '🎉' };
    return icons[type] || '🎊';
};

const getTypeLabel = (type) => {
    const labels = { dugun: 'Düğün', nisan: 'Nişan', dogum_gunu: 'Doğum Günü', sunnet: 'Sünnet' };
    return labels[type] || type;
};

const copyLink = async (slug) => {
    try {
        await navigator.clipboard.writeText(`https://davetlink.tr/davet/${slug}`);
        alert('Link kopyalandı!');
    } catch {
        // Fallback
    }
};
</script>

<template>
    <Head title="Oluşturduğum Davetiyeler" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Oluşturduğum Davetiyeler</h2>
                    <p class="text-gray-500 text-sm mt-1">Müşterileriniz için oluşturduğunuz ücretsiz davetiyeler</p>
                </div>
                <Link :href="route('dealer.invitations.create')" class="px-6 py-3 bg-rose-500 text-white rounded-xl font-medium hover:bg-rose-600 transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Yeni Davetiye Oluştur
                </Link>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Success Message -->
                <div v-if="$page.props.flash?.success" class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
                    ✅ {{ $page.props.flash.success }}
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Davetiye</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tip</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Tarih</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Link</th>
                                <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600">İşlem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="inv in invitations.data" :key="inv.id" class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ inv.title }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1">
                                        <span>{{ getTypeIcon(inv.type) }}</span>
                                        <span class="text-gray-700">{{ getTypeLabel(inv.type) }}</span>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ new Date(inv.date).toLocaleDateString('tr-TR') }}
                                </td>
                                <td class="px-6 py-4">
                                    <code class="text-xs bg-gray-100 px-2 py-1 rounded">davetlink.tr/davet/{{ inv.slug }}</code>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <button @click="copyLink(inv.slug)" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition-colors">
                                        Kopyala
                                    </button>
                                    <a :href="`/davet/${inv.slug}`" target="_blank" class="px-3 py-1 bg-rose-100 text-rose-700 rounded-lg text-sm hover:bg-rose-200 transition-colors">
                                        Görüntüle
                                    </a>
                                </td>
                            </tr>
                            <tr v-if="!invitations.data?.length">
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <div class="text-4xl mb-4">📋</div>
                                    <p>Henüz davetiye oluşturmadınız.</p>
                                    <Link :href="route('dealer.invitations.create')" class="inline-block mt-4 px-6 py-2 bg-rose-500 text-white rounded-xl hover:bg-rose-600 transition-colors">
                                        İlk Davetiyeyi Oluştur
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
