<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    event: Object,
});

const invitationUrl = computed(() => `https://davetlink.tr/davet/${props.event.slug}`);
const linkCopied = ref(false);

const shareWhatsApp = () => {
    window.open(`https://wa.me/?text=${encodeURIComponent(props.event.title + '\n' + invitationUrl.value)}`, '_blank');
};

const copyLink = async () => {
    try {
        await navigator.clipboard.writeText(invitationUrl.value);
        linkCopied.value = true;
        setTimeout(() => linkCopied.value = false, 2000);
    } catch {
        linkCopied.value = true;
        setTimeout(() => linkCopied.value = false, 2000);
    }
};
</script>

<template>
    <section class="share-section py-12 px-6">
        <div class="scroll-animate text-center">
            <p class="share-label text-xs uppercase tracking-widest mb-6">Daveti Paylaş</p>
            <div class="flex justify-center gap-4 mb-6">
                <button 
                    @click="shareWhatsApp" 
                    class="share-button w-14 h-14 rounded-full flex items-center justify-center transition-all hover:scale-110"
                >
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                </button>
                <button 
                    @click="copyLink" 
                    class="share-button w-14 h-14 rounded-full flex items-center justify-center transition-all hover:scale-110"
                    :class="{ 'share-button-success': linkCopied }"
                >
                    <svg v-if="!linkCopied" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.172 13.828a4 4 0 015.656 0l4-4a4 4 0 10-5.656-5.656l-1.102 1.101"/>
                    </svg>
                    <svg v-else class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </button>
            </div>
            <p v-if="linkCopied" class="share-copied text-sm">Link kopyalandı!</p>
            <p class="share-brand text-xs mt-8">Davetlink</p>
        </div>
    </section>
    
    <!-- Floating WhatsApp Button -->
    <div class="fixed bottom-6 right-6 z-50">
        <button 
            @click="shareWhatsApp"
            class="fab-button w-14 h-14 rounded-full flex items-center justify-center shadow-lg transition-all hover:scale-110"
        >
            <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
            </svg>
        </button>
    </div>
</template>

<style scoped>
.share-section {
    background-color: var(--background-color, #fdf2f8);
    border-top: 1px solid rgba(0, 0, 0, 0.05);
}

.share-label {
    color: var(--text-muted, #6b7280);
}

.share-button {
    background-color: var(--primary-color, #f43f5e);
    color: white;
}

.share-button-success {
    background-color: #22c55e !important;
}

.share-copied {
    color: #22c55e;
}

.share-brand {
    color: var(--text-muted, #6b7280);
    opacity: 0.5;
}

.fab-button {
    background: linear-gradient(135deg, #25d366, #128c7e);
}

.scroll-animate {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeUp 0.8s ease forwards;
}

@keyframes fadeUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
