<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, watch, computed, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    event: Object,
    design: Object,
    categories: Array,
    palettes: Object,
    fonts: Object,
    currentTheme: Object,
});

// State
const activeTab = ref('theme'); // theme, appearance, content, media
const isSaving = ref(false);
const previewMode = ref('desktop'); // desktop, mobile

// Form Data (Local state for instant feedback)
const localDesign = ref({
    theme_id: props.design.theme_id,
    primary_color: props.design.primary_color,
    secondary_color: props.design.secondary_color,
    background_color: props.design.background_color,
    font_family: props.design.font_family,
    components: props.design.components || {
        hero: true, countdown: true, location: true, rsvp: true, share: true
    },
});

// Auto-save logic
const saveDesign = debounce(async () => {
    isSaving.value = true;
    try {
        await axios.patch(route('builder.patch-design', props.event.id), localDesign.value);
    } catch (error) {
        console.error('Save failed', error);
    } finally {
        isSaving.value = false;
    }
}, 1000);

// Watch for changes
watch(localDesign, () => {
    // Post message to iframe for instant update without reload
    const iframe = document.getElementById('preview-frame');
    if (iframe && iframe.contentWindow) {
        iframe.contentWindow.postMessage({
            type: 'UPDATE_DESIGN',
            design: JSON.parse(JSON.stringify(localDesign.value))
        }, '*');
    }
    saveDesign();
}, { deep: true });

// Theme Selection
const selectTheme = (theme) => {
    localDesign.value.theme_id = theme.id;
    // Apply default colors if needed
    if (theme.default_colors) {
        localDesign.value.primary_color = theme.default_colors.primary;
        localDesign.value.secondary_color = theme.default_colors.secondary;
        localDesign.value.background_color = theme.default_colors.background;
    }
};

const selectPalette = (palette) => {
    localDesign.value.primary_color = palette.primary;
    localDesign.value.secondary_color = palette.secondary;
    localDesign.value.background_color = palette.background;
};

// Toggle Component
const toggleComponent = (key) => {
    localDesign.value.components[key] = !localDesign.value.components[key];
};

// Media State
const heroPreview = ref(props.design.hero_image_url || (props.design.hero_image ? `/storage/${props.design.hero_image}` : null));
const galleryPreviews = ref(props.design.gallery_image_urls || (props.design.gallery_images ? props.design.gallery_images.map(img => `/storage/${img}`) : []));
const isUploading = ref(false);

// Media Handlers
const handleMediaUpload = async (type, event) => {
    const files = event.target.files;
    if (!files || files.length === 0) return;

    const formData = new FormData();
    if (type === 'gallery') {
        Array.from(files).forEach(file => {
            formData.append('gallery_images[]', file);
        });
    } else if (type === 'hero') {
        formData.append('hero_image', files[0]);
    } else if (type === 'music') {
        formData.append('background_music', files[0]);
    }

    // Append other necessary fields if needed (e.g. for validation) or just send what we have
    // The controller validates 'hero_image', 'gallery_images', etc. directly.

    uploadFormData(formData);
};

const removeMedia = async (type, path = null) => {
    if (type === 'gallery' && path) {
         try {
            const response = await axios.delete(route('builder.delete-gallery-image', props.event.id), {
                data: { image_path: path }
            });
            if (response.data.success) {
                 // Remove from local preview
                 const index = galleryPreviews.value.indexOf(`/storage/${path}`);
                 if (index > -1) {
                     galleryPreviews.value.splice(index, 1);
                 }
                 reloadIframe();
            }
        } catch (error) {
            console.error('Delete failed', error);
        }
        return;
    }

    const formData = new FormData();
    if (type === 'hero') formData.append('remove_hero', '1');
    if (type === 'music') formData.append('remove_music', '1');
    
    uploadFormData(formData);
};

const uploadFormData = async (formData) => {
    isUploading.value = true;
    try {
        const response = await axios.post(route('builder.media', props.event.id), formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
                'Accept': 'application/json'
            }
        });
        
        if (response.data.success) {
            const media = response.data.media; // Use media object with URLs
            // Update previews
            if (media.hero_image) heroPreview.value = media.hero_image; // This is now a URL
            else if (formData.has('remove_hero')) heroPreview.value = null;
            
            if (media.gallery_images) galleryPreviews.value = media.gallery_images; // Array of URLs
            
            // Reload iframe to show changes
            reloadIframe();
        }
    } catch (error) {
        console.error('Upload failed', error);
        alert('Yükleme sırasında bir hata oluştu.');
    } finally {
        isUploading.value = false;
    }
};

const reloadIframe = () => {
    const iframe = document.getElementById('preview-frame');
    if (iframe) {
        iframe.src = iframe.src;
    }
};

</script>

<template>
    <Head :title="`Tasarım Stüdyosu - ${event.title}`" />

    <AuthenticatedLayout>
        <div class="h-[calc(100vh-65px)] flex bg-gray-100 overflow-hidden">
            
            <!-- SIDEBAR -->
            <div class="w-80 bg-white shadow-xl z-20 flex flex-col border-r border-gray-200">
                <!-- Header -->
                <div class="p-4 border-b border-gray-100 bg-white">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="font-bold text-gray-900">Tasarım Stüdyosu</h2>
                        <span v-if="isSaving" class="text-xs text-rose-500 animate-pulse">Kaydediliyor...</span>
                        <span v-else class="text-xs text-gray-400">Kaydedildi</span>
                    </div>
                    <div class="flex gap-2">
                         <button @click="activeTab = 'theme'" :class="['flex-1 py-2 text-xs font-medium rounded-lg transition-colors', activeTab === 'theme' ? 'bg-rose-50 text-rose-600' : 'text-gray-500 hover:bg-gray-50']">Tema</button>
                         <button @click="activeTab = 'appearance'" :class="['flex-1 py-2 text-xs font-medium rounded-lg transition-colors', activeTab === 'appearance' ? 'bg-rose-50 text-rose-600' : 'text-gray-500 hover:bg-gray-50']">Görünüm</button>
                         <button @click="activeTab = 'content'" :class="['flex-1 py-2 text-xs font-medium rounded-lg transition-colors', activeTab === 'content' ? 'bg-rose-50 text-rose-600' : 'text-gray-500 hover:bg-gray-50']">İçerik</button>
                         <button @click="activeTab = 'media'" :class="['flex-1 py-2 text-xs font-medium rounded-lg transition-colors', activeTab === 'media' ? 'bg-rose-50 text-rose-600' : 'text-gray-500 hover:bg-gray-50']">Medya</button>

                    </div>
                </div>

                <!-- Scrollable Content -->
                <div class="flex-1 overflow-y-auto p-4 custom-scrollbar">
                    
                    <!-- TAB: THEME -->
                    <div v-show="activeTab === 'theme'" class="space-y-6">
                        <div v-for="category in categories" :key="category.id">
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">{{ category.name }}</h3>
                            <div class="grid grid-cols-2 gap-3">
                                <button 
                                    v-for="theme in category.themes" 
                                    :key="theme.id"
                                    @click="selectTheme(theme)"
                                    :class="['group relative aspect-[3/4] rounded-lg overflow-hidden border-2 transition-all', localDesign.theme_id === theme.id ? 'border-rose-500 ring-2 ring-rose-200' : 'border-transparent hover:border-gray-200']"
                                >
                                    <div class="absolute inset-0 bg-gray-100">
                                        <!-- Placeholder for theme thumb -->
                                        <div class="w-full h-full bg-cover bg-center" :style="{ backgroundImage: `url('/storage/${theme.thumbnail}')` }"></div>
                                    </div>
                                    <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/60 to-transparent p-2">
                                        <span class="text-white text-xs font-medium">{{ theme.name }}</span>
                                    </div>
                                    <div v-if="localDesign.theme_id === theme.id" class="absolute top-2 right-2 w-5 h-5 bg-rose-500 rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- TAB: APPEARANCE -->
                    <div v-show="activeTab === 'appearance'" class="space-y-6">
                        <!-- Color Palettes -->
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 mb-3">Renk Paletleri</h3>
                            <div class="grid grid-cols-3 gap-2">
                                <button 
                                    v-for="(palette, key) in palettes" 
                                    :key="key"
                                    @click="selectPalette(palette)"
                                    class="p-2 border rounded-lg hover:bg-gray-50 transition-colors text-left group"
                                >
                                    <div class="flex gap-1 mb-1">
                                        <div class="w-4 h-4 rounded-full" :style="{ background: palette.primary }"></div>
                                        <div class="w-4 h-4 rounded-full" :style="{ background: palette.secondary }"></div>
                                        <div class="w-4 h-4 rounded-full border" :style="{ background: palette.background }"></div>
                                    </div>
                                    <span class="text-xs text-gray-600 block truncate">{{ palette.name }}</span>
                                </button>
                            </div>
                        </div>

                        <!-- Custom Colors -->
                        <div class="space-y-3 pt-4 border-t border-gray-100">
                            <h3 class="text-sm font-bold text-gray-900">Özel Renkler</h3>
                            <div class="space-y-2">
                                <div>
                                    <label class="text-xs text-gray-500 block mb-1">Ana Renk</label>
                                    <div class="flex gap-2">
                                        <input type="color" v-model="localDesign.primary_color" class="h-8 w-8 rounded border p-0 cursor-pointer">
                                        <input type="text" v-model="localDesign.primary_color" class="flex-1 text-sm border-gray-200 rounded-md focus:border-rose-500 focus:ring-rose-500">
                                    </div>
                                </div>
                                <div>
                                    <label class="text-xs text-gray-500 block mb-1">İkincil Renk</label>
                                    <div class="flex gap-2">
                                        <input type="color" v-model="localDesign.secondary_color" class="h-8 w-8 rounded border p-0 cursor-pointer">
                                        <input type="text" v-model="localDesign.secondary_color" class="flex-1 text-sm border-gray-200 rounded-md focus:border-rose-500 focus:ring-rose-500">
                                    </div>
                                </div>
                                <div>
                                    <label class="text-xs text-gray-500 block mb-1">Arkaplan</label>
                                    <div class="flex gap-2">
                                        <input type="color" v-model="localDesign.background_color" class="h-8 w-8 rounded border p-0 cursor-pointer">
                                        <input type="text" v-model="localDesign.background_color" class="flex-1 text-sm border-gray-200 rounded-md focus:border-rose-500 focus:ring-rose-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fonts -->
                        <div class="pt-4 border-t border-gray-100">
                            <h3 class="text-sm font-bold text-gray-900 mb-3">Yazı Tipi</h3>
                            <div class="space-y-2">
                                <label 
                                    v-for="(desc, font) in fonts" 
                                    :key="font"
                                    class="flex items-center justify-between p-3 rounded-lg border cursor-pointer hover:border-rose-300 transition-colors"
                                    :class="localDesign.font_family === font ? 'border-rose-500 bg-rose-50' : 'border-gray-200'"
                                >
                                    <div>
                                        <div class="font-medium text-gray-900" :style="{ fontFamily: font }">{{ font }}</div>
                                        <div class="text-xs text-gray-500">{{ desc }}</div>
                                    </div>
                                    <input type="radio" :value="font" v-model="localDesign.font_family" class="text-rose-600 focus:ring-rose-500">
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- TAB: CONTENT -->
                    <div v-show="activeTab === 'content'" class="space-y-6">
                        <div class="space-y-4">
                            <div 
                                v-for="(enabled, key) in localDesign.components" 
                                :key="key"
                                class="flex items-center justify-between p-3 bg-gray-50 rounded-lg"
                            >
                                <span class="text-sm font-medium text-gray-700 capitalize">{{ key.replace('_', ' ') }}</span>
                                <button 
                                    @click="toggleComponent(key)"
                                    :class="['relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2', enabled ? 'bg-rose-500' : 'bg-gray-200']"
                                >
                                    <span :class="['inline-block h-4 w-4 transform rounded-full bg-white transition transition-transform', enabled ? 'translate-x-6' : 'translate-x-1']" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- TAB: MEDIA -->
                    <div v-show="activeTab === 'media'" class="space-y-6">
                        <!-- Hero Image -->
                        <div class="space-y-3">
                            <h3 class="text-sm font-bold text-gray-900">Ana Fotoğraf</h3>
                            <div class="relative group">
                                <div v-if="heroPreview" class="relative aspect-video rounded-lg overflow-hidden border border-gray-200">
                                    <img :src="heroPreview" class="w-full h-full object-cover">
                                    <button @click="removeMedia('hero')" class="absolute top-2 right-2 p-1.5 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                <label v-else class="flex flex-col items-center justify-center aspect-video rounded-lg border-2 border-dashed border-gray-300 hover:border-rose-400 hover:bg-rose-50 transition-colors cursor-pointer">
                                    <input type="file" accept="image/*" @change="handleMediaUpload('hero', $event)" class="hidden">
                                    <span class="text-3xl mb-2">📸</span>
                                    <span class="text-xs text-gray-500">Fotoğraf Yükle</span>
                                </label>
                            </div>
                        </div>

                        <!-- Gallery -->
                        <div class="space-y-3 pt-4 border-t border-gray-100">
                            <h3 class="text-sm font-bold text-gray-900">Galeri</h3>
                            <div class="grid grid-cols-2 gap-2">
                                <div v-for="(img, idx) in galleryPreviews" :key="idx" class="relative group aspect-square rounded-lg overflow-hidden border border-gray-200">
                                    <img :src="img" class="w-full h-full object-cover">
                                    <button @click="removeMedia('gallery', img.replace('/storage/', ''))" class="absolute top-1 right-1 p-1 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                <label class="flex flex-col items-center justify-center aspect-square rounded-lg border-2 border-dashed border-gray-300 hover:border-rose-400 hover:bg-rose-50 transition-colors cursor-pointer">
                                    <input type="file" accept="image/*" multiple @change="handleMediaUpload('gallery', $event)" class="hidden">
                                    <span class="text-2xl mb-1">+</span>
                                    <span class="text-[10px] text-gray-500">Ekle</span>
                                </label>
                            </div>
                        </div>

                        <!-- Music -->
                        <div class="space-y-3 pt-4 border-t border-gray-100">
                            <h3 class="text-sm font-bold text-gray-900">Arka Plan Müziği</h3>
                            <div class="flex items-center gap-2">
                                <label class="flex-1 btn-secondary text-center cursor-pointer py-2 px-4 rounded-lg border border-gray-300 hover:bg-gray-50 text-sm">
                                    <input type="file" accept="audio/*" @change="handleMediaUpload('music', $event)" class="hidden">
                                    {{ isUploading ? 'Yükleniyor...' : 'Müzik Seç' }}
                                </label>
                                <button @click="removeMedia('music')" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer Actions -->
                <div class="p-4 border-t border-gray-200 bg-gray-50">
                    <button 
                        @click="router.visit(route('dashboard'))" 
                        class="w-full py-3 bg-gray-900 text-white rounded-xl font-bold hover:bg-gray-800 transition-all flex items-center justify-center gap-2"
                    >
                        <span>Bitir ve Çık</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                    <a :href="route('invitation.show', event.slug)" target="_blank" class="block w-full text-center mt-3 text-sm text-gray-500 hover:text-rose-600">
                        Canlı sayfayı görüntüle ↗
                    </a>
                </div>
            </div>

            <!-- PREVIEW AREA -->
            <div class="flex-1 bg-gray-100 flex flex-col relative">
                <!-- Toolbar -->
                <div class="h-14 bg-white border-b border-gray-200 px-6 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-4">
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Önizleme</span>
                        <div class="flex bg-gray-100 p-1 rounded-lg">
                            <button 
                                @click="previewMode = 'desktop'"
                                :class="['p-1.5 rounded-md transition-all', previewMode === 'desktop' ? 'bg-white shadow text-gray-900' : 'text-gray-400 hover:text-gray-600']"
                            >
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </button>
                            <button 
                                @click="previewMode = 'mobile'"
                                :class="['p-1.5 rounded-md transition-all', previewMode === 'mobile' ? 'bg-white shadow text-gray-900' : 'text-gray-400 hover:text-gray-600']"
                            >
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Canvas -->
                <div class="flex-1 overflow-hidden flex items-center justify-center p-8 bg-gray-200/50 backdrop-blur-sm">
                    <div 
                        :class="['transition-all duration-500 ease-in-out bg-white shadow-2xl overflow-hidden ring-1 ring-black/5', previewMode === 'mobile' ? 'w-[375px] h-[667px] rounded-[32px]' : 'w-full h-full max-w-6xl rounded-none']"
                    >
                        <iframe 
                            id="preview-frame"
                            :src="route('invitation.show', event.slug) + '?preview=true'" 
                            class="w-full h-full border-0"
                        ></iframe>
                    </div>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #e5e7eb;
    border-radius: 20px;
}
</style>
