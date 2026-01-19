<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    event: Object,
});

const form = useForm({
    title: props.event.title || '',
    type: props.event.type || 'dugun',
    date: props.event.date || '',
    time: props.event.time || '',
    location_name: props.event.location?.name || '',
    location_address: props.event.location?.address || '',
});

const eventTypes = [
    { value: 'dugun', label: 'Düğün', icon: '💒' },
    { value: 'nisan', label: 'Nişan', icon: '💍' },
    { value: 'kina', label: 'Kına', icon: '💃' },
    { value: 'bekarliga-veda', label: 'Bekarlığa Veda', icon: '🥂' },
    { value: 'dogum-gunu', label: 'Doğum Günü', icon: '🎂' },
    { value: 'sunnet', label: 'Sünnet', icon: '👦' },
];

const isValid = computed(() => {
    return form.title.trim() && form.type && form.date && form.time;
});

const submit = () => {
    form.put(route('events.update', props.event.id));
};
</script>

<template>
    <Head :title="`${event.title} - Davetiye Düzenle`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-2xl font-bold text-gray-900">✏️ Davetiye Bilgilerini Düzenle</h2>
        </template>

        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/20 p-8">
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-rose-500 to-pink-500 rounded-2xl flex items-center justify-center mb-4">
                            <span class="text-3xl">📝</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Davetiyenizi Güncelleyin</h3>
                        <p class="text-gray-600">Başlık, tarih ve mekan bilgilerini düzenleyin.</p>
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-3">🎊 Etkinlik Türü</label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <button
                                    v-for="type in eventTypes"
                                    :key="type.value"
                                    type="button"
                                    @click="form.type = type.value"
                                    :class="[
                                        'p-4 rounded-2xl border-2 transition-all text-center hover:shadow-lg',
                                        form.type === type.value
                                            ? 'border-rose-500 bg-rose-50 shadow-md ring-2 ring-rose-200'
                                            : 'border-gray-200 hover:border-gray-300 bg-white',
                                    ]"
                                >
                                    <span class="text-3xl block mb-2">{{ type.icon }}</span>
                                    <p class="font-medium text-gray-900 text-sm">{{ type.label }}</p>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">💕 Etkinlik Başlığı</label>
                            <input
                                v-model="form.title"
                                type="text"
                                class="w-full px-4 py-3.5 rounded-2xl border-2 border-gray-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all text-lg font-medium placeholder:text-gray-400"
                                required
                            >
                            <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">{{ form.errors.title }}</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">📅 Tarih</label>
                                <input
                                    v-model="form.date"
                                    type="date"
                                    class="w-full px-4 py-3.5 rounded-2xl border-2 border-gray-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all"
                                    required
                                >
                                <p v-if="form.errors.date" class="mt-2 text-sm text-red-600">{{ form.errors.date }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">⏰ Saat</label>
                                <input
                                    v-model="form.time"
                                    type="time"
                                    class="w-full px-4 py-3.5 rounded-2xl border-2 border-gray-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all"
                                    required
                                >
                                <p v-if="form.errors.time" class="mt-2 text-sm text-red-600">{{ form.errors.time }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">📍 Mekan Adı (opsiyonel)</label>
                            <input
                                v-model="form.location_name"
                                type="text"
                                class="w-full px-4 py-3.5 rounded-2xl border-2 border-gray-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">🏠 Açık Adres (opsiyonel)</label>
                            <textarea
                                v-model="form.location_address"
                                rows="2"
                                class="w-full px-4 py-3.5 rounded-2xl border-2 border-gray-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all resize-none"
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            :disabled="!isValid || form.processing"
                            :class="[
                                'w-full px-8 py-4 rounded-2xl font-bold text-lg transition-all flex items-center justify-center gap-2',
                                isValid && !form.processing
                                    ? 'bg-gradient-to-r from-rose-500 to-pink-500 text-white shadow-lg shadow-rose-200 hover:shadow-xl hover:scale-105'
                                    : 'bg-gray-200 text-gray-400 cursor-not-allowed',
                            ]"
                        >
                            {{ form.processing ? 'Kaydediliyor...' : 'Değişiklikleri Kaydet' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
