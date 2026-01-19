<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ProgressSteps from '@/Components/Builder/ProgressSteps.vue';

const props = defineProps({
    event: Object,
    design: Object,
    defaultComponents: Object,
    activeComponents: Object,
});

const componentsList = [
    { key: 'countdown', name: 'Geri Sayım', icon: '⏰', description: 'Etkinliğe kalan süreyi gösterir' },
    { key: 'location_map', name: 'Konum Haritası', icon: '📍', description: 'Google Maps ile yol tarifi' },
    { key: 'rsvp_form', name: 'RSVP Formu', icon: '📝', description: 'Misafirlerin katılım bildirmesi' },
    { key: 'gift_section', name: 'Hediye Bölümü', icon: '💝', description: 'IBAN ve hediye listesi' },
    { key: 'flower_order', name: 'Çiçek Siparişi', icon: '🌸', description: 'Misafirler çiçek gönderebilir' },
    { key: 'photo_gallery', name: 'Fotoğraf Galerisi', icon: '📸', description: 'Anılarınızı paylaşın' },
    { key: 'background_music', name: 'Arka Plan Müziği', icon: '🎵', description: 'Davetiyeye özel müzik' },
    { key: 'share_buttons', name: 'Paylaşım Butonları', icon: '📲', description: 'WhatsApp, Facebook vb.' },
    { key: 'add_to_calendar', name: 'Takvime Ekle', icon: '📅', description: 'Google/Apple Calendar' },
    { key: 'special_message', name: 'Özel Mesaj', icon: '💬', description: 'Kişisel mesajınız' },
];

const form = useForm({
    components: { ...props.activeComponents },
});

const toggleComponent = (key) => {
    form.components[key] = !form.components[key];
};

const submit = () => {
    form.post(route('builder.components', props.event.id));
};
</script>

<template>
    <Head :title="`Bileşenler - ${event.title}`" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white py-8">
            <div class="max-w-4xl mx-auto px-4">
                <!-- Progress Steps -->
                <ProgressSteps :current-step="3" :event-id="event.id" class="mb-8" />

                <!-- Header -->
                <div class="text-center mb-10">
                    <div class="text-5xl mb-4">🧩</div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Bileşenleri Seçin</h1>
                    <p class="text-gray-600">Davetiyenizde hangi özelliklerin olmasını istiyorsunuz?</p>
                </div>

                <form @submit.prevent="submit">
                    <!-- Components Grid -->
                    <div class="grid md:grid-cols-2 gap-4 mb-8">
                        <button
                            v-for="component in componentsList"
                            :key="component.key"
                            type="button"
                            @click="toggleComponent(component.key)"
                            :class="[
                                'flex items-center gap-4 p-5 rounded-2xl border-2 transition-all text-left',
                                form.components[component.key] 
                                    ? 'border-rose-500 bg-rose-50' 
                                    : 'border-gray-100 bg-white hover:border-gray-200'
                            ]"
                        >
                            <!-- Icon -->
                            <div 
                                :class="[
                                    'w-14 h-14 rounded-xl flex items-center justify-center text-2xl transition-colors',
                                    form.components[component.key] 
                                        ? 'bg-rose-100' 
                                        : 'bg-gray-100'
                                ]"
                            >
                                {{ component.icon }}
                            </div>

                            <!-- Content -->
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900">{{ component.name }}</h3>
                                <p class="text-gray-500 text-sm">{{ component.description }}</p>
                            </div>

                            <!-- Toggle -->
                            <div 
                                :class="[
                                    'w-12 h-7 rounded-full transition-colors relative',
                                    form.components[component.key] ? 'bg-rose-500' : 'bg-gray-200'
                                ]"
                            >
                                <div 
                                    :class="[
                                        'absolute w-5 h-5 rounded-full bg-white shadow-sm top-1 transition-transform',
                                        form.components[component.key] ? 'translate-x-6' : 'translate-x-1'
                                    ]"
                                ></div>
                            </div>
                        </button>
                    </div>

                    <!-- Summary -->
                    <div class="p-4 bg-gray-50 rounded-xl mb-8">
                        <p class="text-sm text-gray-600 text-center">
                            <span class="font-bold text-rose-600">
                                {{ Object.values(form.components).filter(v => v).length }}
                            </span>
                            bileşen aktif
                        </p>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex gap-4">
                        <Link
                            :href="route('builder.colors', event.id)"
                            class="flex-1 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-center hover:bg-gray-300 transition-colors"
                        >
                            ← Geri
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-[2] py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold text-lg disabled:opacity-50 hover:shadow-lg active:scale-[0.98] transition-all"
                        >
                            Devam Et →
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
