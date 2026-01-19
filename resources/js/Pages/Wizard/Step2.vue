<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    eventType: String,
    wizardData: Object,
});

const typeLabels = {
    dugun: { title: 'Düğün Bilgileri', icon: '💒' },
    nisan: { title: 'Nişan Bilgileri', icon: '💍' },
    kina: { title: 'Kına Gecesi Bilgileri', icon: '💃' },
    'bekarliga-veda': { title: 'Bekarlığa Veda Bilgileri', icon: '🍾' },
};

const typeInfo = typeLabels[props.eventType] || typeLabels.dugun;

const form = useForm({
    title: props.wizardData?.step2?.title || '',
    date: props.wizardData?.step2?.date || '',
    time: props.wizardData?.step2?.time || '',
    location_name: props.wizardData?.step2?.location_name || '',
    location_address: props.wizardData?.step2?.location_address || '',
});

const submit = () => {
    form.post(route('wizard.step2'));
};
</script>

<template>
    <Head title="Davetiye Oluştur - Adım 2" />

    <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white">
        <!-- Progress Bar -->
        <div class="bg-white shadow-sm">
            <div class="max-w-lg mx-auto px-4 py-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-sm font-medium text-gray-600">Adım 2/4</span>
                </div>
                <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full w-2/4 bg-gradient-to-r from-rose-500 to-pink-500 rounded-full"></div>
                </div>
            </div>
        </div>

        <div class="max-w-lg mx-auto px-4 py-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="text-5xl mb-3">{{ typeInfo.icon }}</div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ typeInfo.title }}</h1>
                <p class="text-gray-600">Etkinlik detaylarını girin.</p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Universal Title Field -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Davetiye Başlığı *</label>
                    <input 
                        v-model="form.title" 
                        type="text" 
                        placeholder="Örn: Ayşe & Mehmet, Elif'in Doğum Günü, Zeynep'in Bekarlığa Veda Partisi" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200" 
                        required
                    >
                    <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                    <p v-else class="mt-1 text-sm text-gray-500">Davetiyenizde görünecek başlık</p>
                </div>

                <!-- Date & Time -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tarih *</label>
                        <input v-model="form.date" type="date" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200" required>
                        <p v-if="form.errors.date" class="mt-1 text-sm text-red-600">{{ form.errors.date }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Saat *</label>
                        <input v-model="form.time" type="time" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200" required>
                        <p v-if="form.errors.time" class="mt-1 text-sm text-red-600">{{ form.errors.time }}</p>
                    </div>
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mekan Adı</label>
                    <input v-model="form.location_name" type="text" placeholder="Grand Ballroom Hotel" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mekan Adresi</label>
                    <textarea v-model="form.location_address" rows="2" placeholder="Atatürk Caddesi No:123, Kadıköy, İstanbul" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 resize-none"></textarea>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <Link :href="route('wizard.step1')" class="flex-1 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-center hover:bg-gray-300 transition-colors">
                        ← Geri
                    </Link>
                    <button type="submit" :disabled="form.processing" class="flex-[2] py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold text-lg disabled:opacity-50 hover:shadow-lg active:scale-[0.98] transition-all">
                        Devam Et →
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
