<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    application: Object,
    partnerTypes: Object,
});

const showRejectModal = ref(false);

const approveForm = useForm({
    admin_notes: '',
});

const rejectForm = useForm({
    admin_notes: '',
});

const approve = () => {
    approveForm.post(route('admin.partner-applications.approve', props.application.id));
};

const reject = () => {
    rejectForm.post(route('admin.partner-applications.reject', props.application.id), {
        onSuccess: () => showRejectModal.value = false,
    });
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
    <Head :title="`${application.company_name} - Partner Başvurusu`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('admin.partner-applications.index')" class="p-2 hover:bg-gray-100 rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ application.company_name }}</h2>
                    <p class="text-gray-500 text-sm mt-1">Partner Başvuru Detayı</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
                <!-- Status & Actions -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <span :class="getStatusBadge(application.status)" class="px-4 py-2 rounded-full text-sm font-medium">
                                {{ getStatusLabel(application.status) }}
                            </span>
                            <span class="text-gray-500 text-sm">
                                Başvuru: {{ new Date(application.created_at).toLocaleDateString('tr-TR') }}
                            </span>
                        </div>
                        <div v-if="application.status === 'pending'" class="flex gap-3">
                            <button @click="showRejectModal = true" class="px-6 py-2 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition-colors font-medium">
                                Reddet
                            </button>
                            <button @click="approve" :disabled="approveForm.processing" class="px-6 py-2 bg-green-500 text-white rounded-xl hover:bg-green-600 transition-colors font-medium disabled:opacity-50">
                                {{ approveForm.processing ? 'Onaylanıyor...' : 'Onayla' }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Application Details -->
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Company Info -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <span>🏢</span> Şirket Bilgileri
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <div class="text-sm text-gray-500">Şirket Adı</div>
                                <div class="font-medium text-gray-900">{{ application.company_name }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Partner Tipi</div>
                                <div class="font-medium text-gray-900 flex items-center gap-2">
                                    <span>{{ getTypeIcon(application.partner_type) }}</span>
                                    {{ partnerTypes[application.partner_type] }}
                                </div>
                            </div>
                            <div v-if="application.city">
                                <div class="text-sm text-gray-500">Şehir</div>
                                <div class="font-medium text-gray-900">{{ application.city }}</div>
                            </div>
                            <div v-if="application.tax_no">
                                <div class="text-sm text-gray-500">Vergi No</div>
                                <div class="font-medium text-gray-900">{{ application.tax_no }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <span>👤</span> İletişim Bilgileri
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <div class="text-sm text-gray-500">Yetkili</div>
                                <div class="font-medium text-gray-900">{{ application.contact_name }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">E-posta</div>
                                <a :href="`mailto:${application.email}`" class="font-medium text-rose-600 hover:underline">{{ application.email }}</a>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Telefon</div>
                                <a :href="`tel:${application.phone}`" class="font-medium text-rose-600 hover:underline">{{ application.phone }}</a>
                            </div>
                            <div v-if="application.website">
                                <div class="text-sm text-gray-500">Website</div>
                                <a :href="application.website" target="_blank" class="font-medium text-rose-600 hover:underline">{{ application.website }}</a>
                            </div>
                            <div v-if="application.social_media">
                                <div class="text-sm text-gray-500">Sosyal Medya</div>
                                <div class="font-medium text-gray-900">{{ application.social_media }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <span>📝</span> Ek Bilgiler
                    </h3>
                    <div class="space-y-4">
                        <div v-if="application.expected_monthly_sales">
                            <div class="text-sm text-gray-500">Tahmini Aylık Satış</div>
                            <div class="font-medium text-gray-900">{{ application.expected_monthly_sales }}+ adet</div>
                        </div>
                        <div v-if="application.message">
                            <div class="text-sm text-gray-500">Mesaj</div>
                            <div class="font-medium text-gray-900 bg-gray-50 p-4 rounded-xl mt-2">{{ application.message }}</div>
                        </div>
                        <div v-if="application.admin_notes">
                            <div class="text-sm text-gray-500">Admin Notu</div>
                            <div class="font-medium text-gray-900 bg-gray-50 p-4 rounded-xl mt-2">{{ application.admin_notes }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <Teleport to="body">
            <div v-if="showRejectModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-black/50" @click="showRejectModal = false"></div>
                <div class="relative bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Başvuruyu Reddet</h3>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Red Sebebi *</label>
                        <textarea 
                            v-model="rejectForm.admin_notes"
                            rows="4"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100"
                            placeholder="Lütfen red sebebini yazın..."
                        ></textarea>
                        <p v-if="rejectForm.errors.admin_notes" class="text-red-500 text-sm mt-1">{{ rejectForm.errors.admin_notes }}</p>
                    </div>
                    <div class="flex gap-3 justify-end">
                        <button @click="showRejectModal = false" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors">
                            İptal
                        </button>
                        <button @click="reject" :disabled="rejectForm.processing" class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition-colors disabled:opacity-50">
                            {{ rejectForm.processing ? 'Reddediliyor...' : 'Reddet' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </AuthenticatedLayout>
</template>
