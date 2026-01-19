<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
    photos: Array,
    storage_path: String,
});

const form = useForm({
    photo: null,
    caption: '',
});

const submit = () => {
    form.post(route('album.public.store', props.event.slug), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head :title="event.title + ' - Düğün Albümü'" />

    <div class="min-h-screen bg-gray-900 text-white">
        <!-- Header -->
        <header class="py-6 px-4 bg-gray-800 shadow-md sticky top-0 z-10">
            <div class="max-w-4xl mx-auto flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold">{{ event.title }}</h1>
                    <p class="text-sm text-gray-400">Online Albüm</p>
                </div>
                <div>
                     <!-- Link to invitation? -->
                </div>
            </div>
        </header>

        <main class="max-w-4xl mx-auto p-4 pb-24">
            
            <!-- Upload FAB (Floating Action Button) or Section -->
            <div class="mb-8 bg-gray-800 rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Anılarını Paylaş</h3>
                <form @submit.prevent="submit" class="flex flex-col gap-4">
                     <div class="relative border-2 border-dashed border-gray-600 rounded-lg p-6 hover:border-gray-500 transition cursor-pointer text-center">
                        <input @input="form.photo = $event.target.files[0]" type="file" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <div v-if="!form.photo" class="text-gray-400">
                            <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Fotoğraf Seç veya Çek
                        </div>
                        <div v-else class="text-green-400 font-medium">
                            {{ form.photo.name }}
                        </div>
                     </div>

                     <input v-model="form.caption" type="text" placeholder="Bir not ekle..." class="bg-gray-700 border-none rounded-lg text-white placeholder-gray-400 focus:ring-indigo-500">

                     <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white py-3 rounded-lg font-bold hover:bg-indigo-700 transition">
                        Paylaş
                     </button>
                </form>
                <div v-if="form.progress" class="w-full bg-gray-700 rounded-full h-1 mt-2">
                    <div class="bg-indigo-500 h-1 rounded-full" :style="{ width: form.progress.percentage + '%' }"></div>
                </div>
            </div>

            <!-- Gallery -->
             <div v-if="photos.length === 0" class="text-center text-gray-500 py-10">
                Henüz fotoğraf yüklenmemiş. İlk paylaşan sen ol!
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 gap-1">
                <div v-for="photo in photos" :key="photo.id" class="relative group aspect-square bg-gray-800 overflow-hidden">
                    <img :src="photo.url || '/storage/' + photo.path" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                    <div v-if="photo.caption" class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-2 pt-8">
                        <p class="text-xs text-white truncate">{{ photo.caption }}</p>
                    </div>
                </div>
            </div>

        </main>
    </div>
</template>
