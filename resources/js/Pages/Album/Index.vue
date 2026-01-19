<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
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
    form.post(route('album.store'), {
        onSuccess: () => form.reset(),
    });
};

const deletePhoto = (id) => {
    if (confirm('Silmek istediğinize emin misiniz?')) {
        useForm({}).delete(route('album.destroy', id));
    }
};
</script>

<template>
    <Head title="Düğün Albümü" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Düğün Albümü
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                
                <!-- Upload Section -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Yeni Fotoğraf Ekle</h3>
                    <form @submit.prevent="submit" class="flex flex-col md:flex-row gap-4 items-end">
                        <div class="w-full">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fotoğraf Seç</label>
                            <input @input="form.photo = $event.target.files[0]" type="file" accept="image/*" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
                        </div>
                        <div class="w-full">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Açıklama</label>
                            <input v-model="form.caption" type="text" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:ring-indigo-500">
                        </div>
                        <button type="submit" :disabled="form.processing" class="px-6 py-2.5 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                            Yükle
                        </button>
                    </form>
                    <div v-if="form.progress" class="w-full bg-gray-200 rounded-full h-2.5 mt-2 dark:bg-gray-700">
                        <div class="bg-indigo-600 h-2.5 rounded-full" :style="{ width: form.progress.percentage + '%' }"></div>
                    </div>
                </div>

                <!-- Gallery Grid -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div v-if="photos.length === 0" class="text-center text-gray-500 py-10">
                        Henüz fotoğraf yüklenmemiş.
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <div v-for="photo in photos" :key="photo.id" class="relative group aspect-square bg-gray-100 rounded-lg overflow-hidden">
                            <img :src="photo.url || '/storage/' + photo.path" class="w-full h-full object-cover">
                            
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <button @click="deletePhoto(photo.id)" class="text-white bg-red-600 p-2 rounded-full hover:bg-red-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                            
                            <div v-if="photo.caption" class="absolute bottom-0 left-0 right-0 bg-black/60 text-white text-xs p-2 truncate">
                                {{ photo.caption }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
