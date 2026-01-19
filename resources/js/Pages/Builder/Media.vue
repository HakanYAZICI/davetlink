<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ProgressSteps from '@/Components/Builder/ProgressSteps.vue';
import { ref } from 'vue';

const props = defineProps({
    event: Object,
    design: Object,
});

const heroPreview = ref(props.design?.hero_image ? `/storage/${props.design.hero_image}` : null);
const galleryPreviews = ref(
    props.design?.gallery_images?.map(img => `/storage/${img}`) || []
);

const form = useForm({
    hero_image: null,
    gallery_images: [],
    background_music: null,
    remove_hero: false,
    remove_music: false,
});

const handleHeroChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.hero_image = file;
        form.remove_hero = false;
        heroPreview.value = URL.createObjectURL(file);
    }
};

const removeHero = () => {
    form.hero_image = null;
    form.remove_hero = true;
    heroPreview.value = null;
};

const handleGalleryChange = (e) => {
    const files = Array.from(e.target.files);
    form.gallery_images = files;
    galleryPreviews.value = [...galleryPreviews.value, ...files.map(f => URL.createObjectURL(f))];
};

const handleMusicChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.background_music = file;
        form.remove_music = false;
    }
};

const removeMusic = () => {
    form.background_music = null;
    form.remove_music = true;
};

const submit = () => {
    form.post(route('builder.media', props.event.id), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head :title="`Medya - ${event.title}`" />

    <AuthenticatedLayout>
        <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white py-8">
            <div class="max-w-4xl mx-auto px-4">
                <!-- Progress Steps -->
                <ProgressSteps :current-step="3" :event-id="event.id" class="mb-8" />

                <!-- Header -->
                <div class="text-center mb-10">
                    <div class="text-5xl mb-4">📸</div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Medya Ekleyin</h1>
                    <p class="text-gray-600">Fotoğraf ve müzik ile davetiyenizi kişiselleştirin</p>
                </div>

                <form @submit.prevent="submit" class="space-y-8">
                    <!-- Hero Image -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Ana Fotoğraf</h2>
                        <p class="text-gray-500 text-sm mb-4">Davetiyenizin üst kısmında görünecek ana fotoğraf</p>
                        
                        <div 
                            v-if="heroPreview"
                            class="relative aspect-video rounded-xl overflow-hidden mb-4"
                        >
                            <img :src="heroPreview" alt="Hero Preview" class="w-full h-full object-cover">
                            <button 
                                type="button"
                                @click="removeHero"
                                class="absolute top-3 right-3 w-10 h-10 rounded-full bg-red-500 text-white flex items-center justify-center hover:bg-red-600 transition-colors"
                            >
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <label 
                            class="block w-full p-8 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-rose-300 hover:bg-rose-50 transition-colors text-center"
                        >
                            <input 
                                type="file" 
                                accept="image/*"
                                @change="handleHeroChange"
                                class="hidden"
                            >
                            <div class="text-4xl mb-2">📷</div>
                            <p class="text-gray-600 font-medium">Fotoğraf Yükle</p>
                            <p class="text-gray-400 text-sm mt-1">JPG, PNG • Maks. 5MB</p>
                        </label>
                    </div>

                    <!-- Gallery Images -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Galeri Fotoğrafları</h2>
                        <p class="text-gray-500 text-sm mb-4">Ek fotoğraflar ekleyebilirsiniz (opsiyonel)</p>
                        
                        <div v-if="galleryPreviews.length > 0" class="grid grid-cols-3 gap-3 mb-4">
                            <div 
                                v-for="(img, index) in galleryPreviews" 
                                :key="index"
                                class="relative aspect-square rounded-lg overflow-hidden"
                            >
                                <img :src="img" alt="Gallery" class="w-full h-full object-cover">
                            </div>
                        </div>

                        <label 
                            class="block w-full p-6 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-rose-300 hover:bg-rose-50 transition-colors text-center"
                        >
                            <input 
                                type="file" 
                                accept="image/*"
                                multiple
                                @change="handleGalleryChange"
                                class="hidden"
                            >
                            <p class="text-gray-600">+ Galeri Fotoğrafı Ekle</p>
                        </label>
                    </div>

                    <!-- Background Music -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Arka Plan Müziği</h2>
                        <p class="text-gray-500 text-sm mb-4">Davetiye açıldığında çalacak müzik (opsiyonel)</p>
                        
                        <div v-if="design?.background_music && !form.remove_music" class="flex items-center justify-between p-4 bg-gray-50 rounded-xl mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center text-xl">🎵</div>
                                <span class="font-medium text-gray-700">Müzik yüklendi</span>
                            </div>
                            <button 
                                type="button"
                                @click="removeMusic"
                                class="text-red-500 hover:text-red-600"
                            >
                                Kaldır
                            </button>
                        </div>

                        <label 
                            class="block w-full p-6 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-rose-300 hover:bg-rose-50 transition-colors text-center"
                        >
                            <input 
                                type="file" 
                                accept="audio/mp3,audio/wav,audio/ogg"
                                @change="handleMusicChange"
                                class="hidden"
                            >
                            <div class="text-4xl mb-2">🎶</div>
                            <p class="text-gray-600 font-medium">Müzik Yükle</p>
                            <p class="text-gray-400 text-sm mt-1">MP3, WAV • Maks. 10MB</p>
                        </label>

                        <p v-if="form.background_music" class="mt-3 text-sm text-green-600">
                            ✓ {{ form.background_music.name }} seçildi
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
                            {{ form.processing ? 'Yükleniyor...' : 'Önizleme →' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
