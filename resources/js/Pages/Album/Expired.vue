<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
    event: Object,
});
</script>

<template>
    <Head title="Albüm Süresi Doldu" />

    <div class="min-h-screen bg-gray-900 flex items-center justify-center p-4">
        <div class="bg-gray-800 p-8 rounded-lg shadow-xl max-w-md w-full text-center">
            <svg class="w-16 h-16 text-gray-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h1 class="text-2xl font-bold text-white mb-2">Süre Doldu</h1>
            <p class="text-gray-400 mb-6">
                Bu etkinliğin fotoğraf albüm süresi dolmuştur. Fotoğraflara erişmek için etkinlik sahibinin arşiv paketini satın alması gerekmektedir.
            </p>
        </div>
    </div>
</template>
