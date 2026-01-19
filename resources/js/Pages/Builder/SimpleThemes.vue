<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ProgressSteps from '@/Components/Builder/ProgressSteps.vue';
import { computed, ref } from 'vue';

const props = defineProps({
    event: Object,
    design: Object,
    categories: Array,
    themes: Object,
    currentTheme: String,
    currentThemeId: Number,
});

const initialThemeId = props.currentThemeId
    || props.categories?.[0]?.themes?.[0]?.id
    || null;

const form = useForm({
    theme: props.currentTheme || 'modern',
    theme_id: initialThemeId,
});

const selectedCategory = ref(null);

const allThemes = computed(() => {
    if (!props.categories) return [];
    return props.categories.flatMap((category) => category.themes || []);
});

const displayedThemes = computed(() => {
    if (!selectedCategory.value) return allThemes.value;
    const category = props.categories?.find((item) => item.slug === selectedCategory.value);
    return category?.themes || [];
});

const selectTheme = (theme) => {
    form.theme_id = theme.id;
    const themeSlugMap = {
        'minimalist': 'minimal',
        'soft-floral': 'romantic',
        'classic-palace': 'classic',
        'boho': 'bohemian',
    };
    form.theme = themeSlugMap[theme.slug] || 'modern';
    if (!form.processing) {
        form.post(route('builder.themes', props.event.id));
    }
};

const isSelected = (theme) => form.theme_id === theme.id;

const submit = () => {
    form.post(route('builder.themes', props.event.id));
};
</script>

<template>
    <Head :title="`Tema Seçimi - ${event.title}`" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white py-8">
            <div class="max-w-5xl mx-auto px-4">
                <ProgressSteps :current-step="1" :event-id="event.id" class="mb-8" />

                <div class="text-center mb-8">
                    <div class="text-4xl mb-3">🎨</div>
                    <h1 class="text-2xl font-bold text-gray-900">Tema Seçimi</h1>
                    <p class="text-gray-600 text-sm mt-1">
                        Bir temaya tıklayın, seçim otomatik kaydedilir.
                    </p>
                </div>

                <div class="flex flex-wrap justify-center gap-2 mb-6">
                    <button
                        type="button"
                        @click="selectedCategory = null"
                        :class="[
                            'px-3 py-1.5 rounded-full text-xs font-semibold transition-all',
                            !selectedCategory
                                ? 'bg-rose-500 text-white'
                                : 'bg-white text-gray-600 hover:bg-rose-50',
                        ]"
                    >
                        Tümü
                    </button>
                    <button
                        v-for="category in categories"
                        :key="category.slug"
                        type="button"
                        @click="selectedCategory = category.slug"
                        :class="[
                            'px-3 py-1.5 rounded-full text-xs font-semibold transition-all',
                            selectedCategory === category.slug
                                ? 'bg-rose-500 text-white'
                                : 'bg-white text-gray-600 hover:bg-rose-50',
                        ]"
                    >
                        {{ category.icon }} {{ category.name }}
                    </button>
                </div>

                <form @submit.prevent="submit">
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
                        <button
                            v-for="theme in displayedThemes"
                            :key="theme.id"
                            type="button"
                            @click="selectTheme(theme)"
                            :class="[
                                'relative bg-white rounded-2xl overflow-hidden transition-all border',
                                isSelected(theme)
                                    ? 'border-rose-500 ring-2 ring-rose-400'
                                    : 'border-gray-100 hover:border-rose-200 hover:shadow-md',
                            ]"
                        >
                            <div class="aspect-[3/4] relative overflow-hidden">
                                <div
                                    class="absolute inset-0"
                                    :style="{
                                        background: `linear-gradient(135deg, ${theme.default_colors?.background || '#fdf2f8'} 0%, ${theme.default_colors?.primary || '#f43f5e'}25 100%)`,
                                    }"
                                >
                                    <div class="absolute inset-0 flex flex-col items-center justify-center p-4">
                                        <div
                                            class="text-3xl mb-2 opacity-60"
                                            :style="{ color: theme.default_colors?.primary || '#f43f5e' }"
                                        >💍</div>
                                        <div
                                            class="h-2 w-16 rounded mb-1"
                                            :style="{ backgroundColor: theme.default_colors?.primary || '#f43f5e' }"
                                        ></div>
                                        <div
                                            class="h-1.5 w-12 rounded opacity-50"
                                            :style="{ backgroundColor: theme.default_colors?.text || '#1f2937' }"
                                        ></div>
                                    </div>
                                </div>

                                <div
                                    v-if="isSelected(theme)"
                                    class="absolute top-2 left-2 w-6 h-6 rounded-full bg-rose-500 flex items-center justify-center"
                                >
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>

                            <div class="p-3 text-left">
                                <h3 class="font-semibold text-gray-900 text-sm">{{ theme.name }}</h3>
                                <p class="text-gray-500 text-xs mt-0.5 line-clamp-1">
                                    {{ theme.description }}
                                </p>
                            </div>
                        </button>
                    </div>

                    <div class="flex gap-4 max-w-xl mx-auto">
                        <Link
                            :href="route('builder.index', event.id)"
                            class="flex-1 py-3 bg-gray-200 text-gray-700 rounded-xl font-bold text-center hover:bg-gray-300 transition-colors"
                        >
                            ← Geri
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing || !form.theme_id"
                            class="flex-[2] py-3 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold disabled:opacity-50 hover:shadow-lg active:scale-[0.98] transition-all"
                        >
                            Devam Et →
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
