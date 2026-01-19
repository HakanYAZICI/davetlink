<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const form = useForm({
    title: '',
    type: 'dugun',
    date: '',
    time: '',
    location_name: '',
    location_address: '',
});

// Event types
const eventTypes = [
    { value: 'dugun', label: 'Düğün', icon: '💒', color: 'rose' },
    { value: 'nisan', label: 'Nişan', icon: '💍', color: 'pink' },
    { value: 'kina', label: 'Kına', icon: '💃', color: 'purple' },
    { value: 'bekarliga-veda', label: 'Bekarlığa Veda', icon: '🥂', color: 'amber' },
    { value: 'dogum-gunu', label: 'Doğum Günü', icon: '🎂', color: 'yellow' },
    { value: 'sunnet', label: 'Sünnet', icon: '👦', color: 'blue' },
];

// Form validation
const isValid = computed(() => {
    return form.title.trim() && form.type && form.date && form.time;
});

// Submit
const submit = () => {
    form.post(route('events.store'));
};
</script>

<template>
    <Head title="Yeni Etkinlik Oluştur" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-2xl font-bold text-gray-900">✨ Yeni Etkinlik Oluştur</h2>
        </template>

        <div class="py-8">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Main Form Card -->
                <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/20 p-8">
                    
                    <div class="text-center mb-8">
                        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-rose-500 to-pink-500 rounded-2xl flex items-center justify-center mb-4">
                            <span class="text-3xl">🎉</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Sihirli Davetiyenizi Oluşturun</h3>
                        <p class="text-gray-600">Birkaç basit adımda modern davetiyeniz hazır!</p>
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        
                        <!-- Event Type Selection -->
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
                                            : 'border-gray-200 hover:border-gray-300 bg-white'
                                    ]"
                                >
                                    <span class="text-3xl block mb-2">{{ type.icon }}</span>
                                    <p class="font-medium text-gray-900 text-sm">{{ type.label }}</p>
                                </button>
                            </div>
                        </div>

                        <!-- Event Title -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">💕 Etkinlik Başlığı</label>
                            <input 
                                v-model="form.title" 
                                type="text" 
                                placeholder="Örn: Ayşe & Ali'nin Düğünü"
                                class="w-full px-4 py-3.5 rounded-2xl border-2 border-gray-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all text-lg font-medium placeholder:text-gray-400"
                                required
                            >
                            <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">{{ form.errors.title }}</p>
                        </div>

                        <!-- Date and Time -->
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

                        <!-- Location -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">📍 Mekan Adı (opsiyonel)</label>
                            <input 
                                v-model="form.location_name" 
                                type="text"
                                placeholder="Örn: Grand Pera Balo Salonu"
                                class="w-full px-4 py-3.5 rounded-2xl border-2 border-gray-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">🏠 Açık Adres (opsiyonel)</label>
                            <textarea 
                                v-model="form.location_address" 
                                rows="2"
                                placeholder="Tam adres"
                                class="w-full px-4 py-3.5 rounded-2xl border-2 border-gray-200 focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition-all resize-none"
                            ></textarea>
                        </div>

                        <!-- Info Box -->
                        <div class="bg-gradient-to-r from-blue-50 to-cyan-50 border-2 border-blue-100 rounded-2xl p-4">
                            <div class="flex gap-3">
                                <span class="text-2xl flex-shrink-0">💡</span>
                                <div>
                                    <p class="font-medium text-blue-900 mb-1">Sonraki adımlar:</p>
                                    <p class="text-sm text-blue-700">Etkinlik oluşturduktan sonra tema seçimi yapabilir, davetiyenizi özelleştirebilirsiniz.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            :disabled="!isValid || form.processing"
                            :class="[
                                'w-full px-8 py-4 rounded-2xl font-bold text-lg transition-all flex items-center justify-center gap-2',
                                isValid && !form.processing
                                    ? 'bg-gradient-to-r from-rose-500 to-pink-500 text-white shadow-lg shadow-rose-200 hover:shadow-xl hover:scale-105' 
                                    : 'bg-gray-200 text-gray-400 cursor-not-allowed'
                            ]"
                        >
                            <svg v-if="!form.processing" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <svg v-else class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            {{ form.processing ? 'Oluşturuluyor...' : 'Etkinliği Oluştur' }}
                        </button>

                    </form>
                </div>

                <!-- Features Info -->
                <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="text-center p-4 bg-white/60 backdrop-blur-xl rounded-2xl border border-white/20">
                        <span class="text-3xl block mb-2">⚡</span>
                        <p class="font-medium text-gray-900">1 Dakikada Hazır</p>
                        <p class="text-sm text-gray-600">Hemen başlayın</p>
                    </div>
                    <div class="text-center p-4 bg-white/60 backdrop-blur-xl rounded-2xl border border-white/20">
                        <span class="text-3xl block mb-2">🎨</span>
                        <p class="font-medium text-gray-900">27 Modern Tema</p>
                        <p class="text-sm text-gray-600">Size özel tasarım</p>
                    </div>
                    <div class="text-center p-4 bg-white/60 backdrop-blur-xl rounded-2xl border border-white/20">
                        <span class="text-3xl block mb-2">📱</span>
                        <p class="font-medium text-gray-900">Mobil Uyumlu</p>
                        <p class="text-sm text-gray-600">Her cihazda mükemmel</p>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
