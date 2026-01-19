<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ProgressSteps from '@/Components/Builder/ProgressSteps.vue';
import { ref, computed } from 'vue';

const props = defineProps({
    event: Object,
    design: Object,
    categories: Array,
    themes: Object,
    currentTheme: String,
    currentThemeId: Number,
});

const form = useForm({
    theme: props.currentTheme || 'modern',
    theme_id: props.currentThemeId || null,
});

const selectedCategory = ref(null);

// Get all themes flattened
const allThemes = computed(() => {
    if (!props.categories) return [];
    return props.categories.flatMap(cat => cat.themes || []);
});

// Filtered themes by category
const displayedThemes = computed(() => {
    if (!selectedCategory.value) return allThemes.value;
    const cat = props.categories?.find(c => c.slug === selectedCategory.value);
    return cat?.themes || [];
});

const selectTheme = (theme) => {
    form.theme_id = theme.id;
    // Map to old theme string for backward compatibility
    const themeSlugMap = {
        'minimalist': 'minimal',
        'soft-floral': 'romantic',
        'classic-palace': 'classic',
        'boho': 'bohemian',
    };
    form.theme = themeSlugMap[theme.slug] || 'modern';
};

const isSelected = (theme) => {
    return form.theme_id === theme.id;
};

const submit = () => {
    form.post(route('builder.themes', props.event.id));
};
</script>

<template>
    <Head :title="`Tema Seçimi - ${event.title}`" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white py-8">
            <div class="max-w-6xl mx-auto px-4">
                <!-- Progress Steps -->
                <ProgressSteps :current-step="1" :event-id="event.id" class="mb-8" />

                <!-- Header -->
                <div class="text-center mb-10">
                    <div class="text-5xl mb-4">🎨</div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Tema Seçin</h1>
                    <p class="text-gray-600">Davetiyenizin tarzını belirleyen temayı seçin</p>
                </div>

                <!-- Category Tabs -->
                <div class="flex flex-wrap justify-center gap-2 mb-8">
                    <button
                        @click="selectedCategory = null"
                        :class="[
                            'px-4 py-2 rounded-full text-sm font-medium transition-all',
                            !selectedCategory 
                                ? 'bg-rose-500 text-white' 
                                : 'bg-white text-gray-600 hover:bg-rose-50'
                        ]"
                    >
                        Tümü
                    </button>
                    <button
                        v-for="category in categories"
                        :key="category.slug"
                        @click="selectedCategory = category.slug"
                        :class="[
                            'px-4 py-2 rounded-full text-sm font-medium transition-all',
                            selectedCategory === category.slug 
                                ? 'bg-rose-500 text-white' 
                                : 'bg-white text-gray-600 hover:bg-rose-50'
                        ]"
                    >
                        {{ category.icon }} {{ category.name }}
                    </button>
                </div>

                <!-- Themes Grid -->
                <form @submit.prevent="submit">
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
                        <button
                            v-for="theme in displayedThemes"
                            :key="theme.id"
                            type="button"
                            @click="selectTheme(theme)"
                            :class="[
                                'relative bg-white rounded-2xl overflow-hidden transition-all hover:shadow-lg',
                                isSelected(theme) 
                                    ? 'ring-4 ring-rose-500 ring-offset-2 scale-[1.02]' 
                                    : 'hover:ring-2 hover:ring-rose-200'
                            ]"
                        >
                            <!-- Theme Preview Image -->
                            <div class="aspect-[3/4] relative overflow-hidden">
                                <div 
                                    class="absolute inset-0 bg-gradient-to-br"
                                    :style="{
                                        background: `linear-gradient(135deg, ${theme.default_colors?.background || '#fdf2f8'} 0%, ${theme.default_colors?.primary || '#f43f5e'}20 100%)`
                                    }"
                                >
                                    <!-- Mock content -->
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
                                
                                <!-- Premium Badge -->
                                <div 
                                    v-if="theme.is_premium" 
                                    class="absolute top-2 right-2 bg-gradient-to-r from-amber-400 to-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full"
                                >
                                    PRO
                                </div>
                                
                                <!-- Selected Check -->
                                <div 
                                    v-if="isSelected(theme)"
                                    class="absolute top-2 left-2 w-6 h-6 rounded-full bg-rose-500 flex items-center justify-center"
                                >
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                            
                            <!-- Theme Info -->
                            <div class="p-3 text-left">
                                <h3 class="font-bold text-gray-900 text-sm">{{ theme.name }}</h3>
                                <p class="text-gray-500 text-xs mt-0.5 line-clamp-1">{{ theme.description }}</p>
                            </div>
                        </button>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex gap-4 max-w-xl mx-auto">
                        <Link
                            :href="route('builder.index', event.id)"
                            class="flex-1 py-4 bg-gray-200 text-gray-700 rounded-xl font-bold text-center hover:bg-gray-300 transition-colors"
                        >
                            ← Geri
                        </Link>
                        <button
                            type="submit"
                            :disabled="form.processing || !form.theme_id"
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
