<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ProgressSteps from '@/Components/Builder/ProgressSteps.vue';
import { ref, watch } from 'vue';

const props = defineProps({
    event: Object,
    design: Object,
    palettes: Object,
    fonts: Object,
});

const form = useForm({
    primary_color: props.design?.primary_color || '#f43f5e',
    secondary_color: props.design?.secondary_color || '#ec4899',
    background_color: props.design?.background_color || '#fdf2f8',
    font_family: props.design?.font_family || 'Inter',
});

const selectedPalette = ref(null);
const showCustomColors = ref(false);

// Find initial palette match
Object.entries(props.palettes).forEach(([key, palette]) => {
    if (palette.primary === form.primary_color) {
        selectedPalette.value = key;
    }
});

const selectPalette = (key) => {
    selectedPalette.value = key;
    const palette = props.palettes[key];
    form.primary_color = palette.primary;
    form.secondary_color = palette.secondary;
    form.background_color = palette.background;
    showCustomColors.value = false;
};

const enableCustomColors = () => {
    selectedPalette.value = null;
    showCustomColors.value = true;
};

const submit = () => {
    form.post(route('builder.colors', props.event.id));
};
</script>

<template>
    <Head :title="`Renkler & Font - ${event.title}`" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white py-8">
            <div class="max-w-4xl mx-auto px-4">
                <!-- Progress Steps -->
                <ProgressSteps :current-step="2" :event-id="event.id" class="mb-8" />

                <!-- Header -->
                <div class="text-center mb-10">
                    <div class="text-5xl mb-4">🌈</div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Renkler & Yazı Tipi</h1>
                    <p class="text-gray-600">Davetiyenizin renk paletini ve yazı tipini seçin</p>
                </div>

                <form @submit.prevent="submit" class="space-y-10">
                    <!-- Color Palettes -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Renk Paleti</h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                            <button
                                v-for="(palette, key) in palettes"
                                :key="key"
                                type="button"
                                @click="selectPalette(key)"
                                :class="[
                                    'p-4 rounded-2xl border-2 transition-all text-left',
                                    selectedPalette === key 
                                        ? 'border-rose-500 bg-rose-50 ring-2 ring-rose-200' 
                                        : 'border-gray-100 hover:border-gray-200 bg-white'
                                ]"
                            >
                                <!-- Color Preview -->
                                <div class="flex gap-2 mb-3">
                                    <div 
                                        class="w-10 h-10 rounded-lg shadow-sm" 
                                        :style="{ backgroundColor: palette.primary }"
                                    ></div>
                                    <div 
                                        class="w-10 h-10 rounded-lg shadow-sm" 
                                        :style="{ backgroundColor: palette.secondary }"
                                    ></div>
                                    <div 
                                        class="w-10 h-10 rounded-lg shadow-sm border" 
                                        :style="{ backgroundColor: palette.background }"
                                    ></div>
                                </div>
                                <p class="font-medium text-gray-900">{{ palette.name }}</p>
                            </button>
                        </div>

                        <!-- Custom Colors Toggle -->
                        <button
                            type="button"
                            @click="enableCustomColors"
                            :class="[
                                'w-full p-4 rounded-xl border-2 border-dashed transition-all text-center',
                                showCustomColors 
                                    ? 'border-rose-400 bg-rose-50' 
                                    : 'border-gray-200 hover:border-gray-300'
                            ]"
                        >
                            <span class="text-gray-600">🎨 Özel Renk Seç</span>
                        </button>

                        <!-- Custom Color Pickers -->
                        <div v-if="showCustomColors" class="mt-4 p-6 bg-white rounded-2xl border border-gray-100">
                            <div class="grid md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Ana Renk</label>
                                    <div class="flex items-center gap-2">
                                        <input 
                                            type="color" 
                                            v-model="form.primary_color"
                                            class="w-12 h-12 rounded-lg border-2 border-gray-200 cursor-pointer"
                                        >
                                        <input 
                                            type="text" 
                                            v-model="form.primary_color"
                                            class="flex-1 px-3 py-2 rounded-lg border border-gray-200 font-mono text-sm"
                                        >
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">İkincil Renk</label>
                                    <div class="flex items-center gap-2">
                                        <input 
                                            type="color" 
                                            v-model="form.secondary_color"
                                            class="w-12 h-12 rounded-lg border-2 border-gray-200 cursor-pointer"
                                        >
                                        <input 
                                            type="text" 
                                            v-model="form.secondary_color"
                                            class="flex-1 px-3 py-2 rounded-lg border border-gray-200 font-mono text-sm"
                                        >
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Arka Plan</label>
                                    <div class="flex items-center gap-2">
                                        <input 
                                            type="color" 
                                            v-model="form.background_color"
                                            class="w-12 h-12 rounded-lg border-2 border-gray-200 cursor-pointer"
                                        >
                                        <input 
                                            type="text" 
                                            v-model="form.background_color"
                                            class="flex-1 px-3 py-2 rounded-lg border border-gray-200 font-mono text-sm"
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Color Preview Box -->
                    <div 
                        class="p-6 rounded-2xl border"
                        :style="{ backgroundColor: form.background_color }"
                    >
                        <div class="text-center">
                            <p class="text-sm text-gray-500 mb-2">Önizleme</p>
                            <h3 
                                class="text-2xl font-bold mb-3" 
                                :style="{ color: form.primary_color }"
                            >
                                {{ event.title }}
                            </h3>
                            <button 
                                type="button"
                                class="px-6 py-2 rounded-full text-white font-medium"
                                :style="{ backgroundColor: form.primary_color }"
                            >
                                Örnek Buton
                            </button>
                        </div>
                    </div>

                    <!-- Font Selection -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Yazı Tipi</h2>
                        <div class="grid md:grid-cols-2 gap-3">
                            <label
                                v-for="(description, fontName) in fonts"
                                :key="fontName"
                                :class="[
                                    'p-4 rounded-xl border-2 cursor-pointer transition-all',
                                    form.font_family === fontName 
                                        ? 'border-rose-500 bg-rose-50' 
                                        : 'border-gray-100 hover:border-gray-200 bg-white'
                                ]"
                            >
                                <input 
                                    type="radio" 
                                    v-model="form.font_family" 
                                    :value="fontName" 
                                    class="sr-only"
                                >
                                <p 
                                    class="text-xl font-medium text-gray-900 mb-1"
                                    :style="{ fontFamily: fontName }"
                                >
                                    {{ fontName }}
                                </p>
                                <p class="text-gray-500 text-sm">{{ description }}</p>
                            </label>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex gap-4">
                        <Link
                            :href="route('builder.themes', event.id)"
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
