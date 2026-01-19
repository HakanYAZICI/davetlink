<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    settings: Object,
});

const form = useForm({
    default_mail_provider: props.settings.default_mail_provider,
});

const saving = ref(false);

const submit = () => {
    saving.value = true;
    form.put(route('admin.settings.update'), {
        onSuccess: () => {
            saving.value = false;
        },
        onError: () => {
            saving.value = false;
        },
    });
};

const providerOptions = [
    { value: 'failover', label: 'Failover (Resend → Sender)', description: 'Önce Resend dener, başarısız olursa Sender kullanır' },
    { value: 'resend', label: 'Resend', description: 'Sadece Resend kullan' },
    { value: 'sender', label: 'Sender', description: 'Sadece Sender kullan' },
];
</script>

<template>
    <Head title="Genel Ayarlar" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">⚙️ Genel Ayarlar</h2>
                    <p class="text-gray-500 text-sm mt-1">Sistem genelinde kullanılacak ayarları yönetin</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Email Settings Section -->
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900">📧 E-posta Ayarları</h3>
                            <p class="text-sm text-gray-500 mt-1">Varsayılan mail sağlayıcısını belirleyin</p>
                        </div>

                        <div class="p-6 space-y-6">
                            <!-- Mail Provider Selection -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                    Varsayılan Mail Sağlayıcı
                                </label>
                                <div class="space-y-3">
                                    <div 
                                        v-for="option in providerOptions" 
                                        :key="option.value"
                                        class="relative"
                                    >
                                        <label 
                                            :class="[
                                                'flex items-start p-4 rounded-xl border-2 cursor-pointer transition-all',
                                                form.default_mail_provider === option.value
                                                    ? 'border-blue-500 bg-blue-50'
                                                    : 'border-gray-200 hover:border-gray-300 bg-white'
                                            ]"
                                        >
                                            <input
                                                type="radio"
                                                v-model="form.default_mail_provider"
                                                :value="option.value"
                                                class="mt-1 h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                                            />
                                            <div class="ml-3 flex-1">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm font-semibold text-gray-900">{{ option.label }}</span>
                                                    <span 
                                                        v-if="form.default_mail_provider === option.value"
                                                        class="px-2 py-0.5 text-xs font-medium bg-blue-600 text-white rounded-full"
                                                    >
                                                        Seçili
                                                    </span>
                                                </div>
                                                <p class="text-sm text-gray-600 mt-1">{{ option.description }}</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                <p v-if="form.errors.default_mail_provider" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.default_mail_provider }}
                                </p>
                            </div>

                            <!-- Info Box -->
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex gap-3">
                                <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div class="text-sm text-blue-800">
                                    <p class="font-medium mb-1">Önemli Bilgi</p>
                                    <p>Mail sağlayıcı ayarlarını (API anahtarları, gönderen adresleri vb.) ayrı olarak yapılandırmanız gerekir. Bu ayar sadece hangi sağlayıcının varsayılan olarak kullanılacağını belirler.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="flex items-center justify-end gap-4">
                        <button
                            type="submit"
                            :disabled="saving || form.processing"
                            :class="[
                                'px-6 py-3 rounded-xl font-semibold text-white transition-all shadow-lg',
                                saving || form.processing
                                    ? 'bg-gray-400 cursor-not-allowed'
                                    : 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 hover:shadow-xl'
                            ]"
                        >
                            <span v-if="saving || form.processing" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Kaydediliyor...
                            </span>
                            <span v-else>💾 Değişiklikleri Kaydet</span>
                        </button>
                    </div>
                </form>

                <!-- Success Message -->
                <div 
                    v-if="$page.props.flash?.success"
                    class="mt-6 bg-green-50 border border-green-200 rounded-xl p-4 flex items-center gap-3"
                >
                    <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-green-800 font-medium">{{ $page.props.flash.success }}</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
