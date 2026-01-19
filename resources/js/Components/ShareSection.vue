<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
});

const invitationUrl = computed(() => `https://davetlink.tr/davet/${props.event.slug}`);
const linkCopied = ref(false);

const shareWhatsApp = () => {
    const text = encodeURIComponent(`${props.event.title}\n${invitationUrl.value}`);
    window.open(`https://wa.me/?text=${text}`, '_blank');
};

const copyLink = async () => {
    try {
        await navigator.clipboard.writeText(invitationUrl.value);
        linkCopied.value = true;
        setTimeout(() => linkCopied.value = false, 2000);
    } catch (err) {
        console.error('Failed to copy:', err);
    }
};
</script>

<template>
    <section class="py-12 px-6 text-center">
        <div class="max-w-xl mx-auto">
            <div class="grid grid-cols-2 gap-3">
                <!-- WhatsApp Share -->
                <button 
                    @click="shareWhatsApp"
                    class="flex items-center justify-center gap-2 px-6 py-4 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-sm"
                >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                    <span class="font-medium text-sm">WhatsApp'tan Paylaş</span>
                </button>

                <!-- Copy Link -->
                <button 
                    @click="copyLink"
                    :class="linkCopied ? 'bg-green-600' : 'bg-gray-700'"
                    class="flex items-center justify-center gap-2 px-6 py-4 text-white rounded-lg hover:bg-gray-800 transition-colors shadow-sm"
                >
                    <svg v-if="!linkCopied" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/>
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="font-medium text-sm">{{ linkCopied ? 'Kopyalandı!' : 'Linki Kopyala' }}</span>
                </button>

                <!-- Send Flower -->
                <Link 
                    v-if="event.show_flower_section"
                    :href="`/davet/${event.slug}/cicek-gonder`"
                    class="flex items-center justify-center gap-2 px-6 py-4 text-white rounded-lg transition-all shadow-sm hover:brightness-90"
                    style="background-color: var(--primary-color, #e11d48)"
                >
                    <span class="text-xl">🌸</span>
                    <span class="font-medium text-sm">Çiçek Gönder</span>
                </Link>

                <!-- Send Gift -->
                <Link 
                    v-if="event.show_gift_section"
                    :href="`/davet/${event.slug}/hediye`"
                    class="flex items-center justify-center gap-2 px-6 py-4 text-white rounded-lg transition-all shadow-sm hover:brightness-90"
                    style="background-color: var(--secondary-color, #d97706)"
                >
                    <span class="text-xl">🎁</span>
                    <span class="font-medium text-sm">Hediye Gönder</span>
                </Link>
            </div>
            
            <!-- Davetlink Attribution -->
            <p class="text-gray-400 text-xs mt-6">Davetlink ile oluşturuldu</p>
        </div>
    </section>
</template>
