<script setup>
import { useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
    event: Object,
});

const page = usePage();

const form = useForm({
    name: '',
    status: 'attending',
    plus_one: 0,
    notes: '',
});

const submit = () => {
    form.post(route('invitation.rsvp', props.event.slug), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <section class="rsvp-section py-16 px-6">
        <div class="scroll-animate max-w-md mx-auto">
            <h2 class="rsvp-title text-2xl font-serif text-center mb-8">Katılım Bildirimi</h2>
            
            <!-- Success Message -->
            <div v-if="page.props.flash?.success" class="rsvp-success p-6 rounded-2xl text-center mb-6">
                <span class="text-2xl mb-2 block">✓</span>
                <p>{{ page.props.flash.success }}</p>
            </div>

            <!-- Form -->
            <form v-else @submit.prevent="submit" class="space-y-6">
                <div>
                    <input 
                        v-model="form.name" 
                        type="text" 
                        placeholder="Adınız Soyadınız" 
                        class="rsvp-input w-full px-4 py-4 rounded-xl text-center" 
                        required
                    >
                </div>
                
                <div class="flex justify-center gap-3">
                    <label v-for="opt in [{v:'attending', t:'Geliyorum', icon:'✓'}, {v:'not_attending', t:'Gelemiyorum', icon:'✗'}, {v:'maybe', t:'Belki', icon:'?'}]" 
                           :key="opt.v" 
                           class="cursor-pointer flex-1">
                        <input type="radio" v-model="form.status" :value="opt.v" class="peer sr-only">
                        <div class="rsvp-option p-4 rounded-xl text-center transition-all
                                    peer-checked:rsvp-option-active">
                            <span class="text-lg block mb-1">{{ opt.icon }}</span>
                            <span class="text-sm">{{ opt.t }}</span>
                        </div>
                    </label>
                </div>

                <div v-if="form.status === 'attending'">
                    <select v-model="form.plus_one" class="rsvp-input w-full px-4 py-4 rounded-xl text-center">
                        <option :value="0">1 Kişi (Sadece Ben)</option>
                        <option :value="1">2 Kişi</option>
                        <option :value="2">3 Kişi</option>
                        <option :value="3">4 Kişi</option>
                    </select>
                </div>

                <div>
                    <textarea 
                        v-model="form.notes" 
                        rows="3" 
                        placeholder="Mesajınız (opsiyonel)" 
                        class="rsvp-input w-full px-4 py-4 rounded-xl resize-none"
                    ></textarea>
                </div>

                <button 
                    type="submit" 
                    :disabled="form.processing" 
                    class="rsvp-button w-full py-4 rounded-xl font-bold text-lg transition-all disabled:opacity-50"
                >
                    Gönder
                </button>
            </form>
        </div>
    </section>
</template>

<style scoped>
.rsvp-section {
    background-color: var(--background-color, #fdf2f8);
}

.rsvp-title {
    color: var(--text-color, #1f2937);
}

.rsvp-success {
    background-color: rgba(34, 197, 94, 0.1);
    color: #16a34a;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.rsvp-input {
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(0, 0, 0, 0.1);
    color: var(--text-color, #1f2937);
    outline: none;
    transition: all 0.3s;
}

.rsvp-input:focus {
    border-color: var(--primary-color, #f43f5e);
    box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.1);
}

.rsvp-input::placeholder {
    color: var(--text-muted, #6b7280);
}

.rsvp-input option {
    background: white;
}

.rsvp-option {
    background: rgba(255, 255, 255, 0.5);
    border: 1px solid rgba(0, 0, 0, 0.1);
    color: var(--text-muted, #6b7280);
}

.peer:checked ~ .rsvp-option {
    background-color: var(--primary-color, #f43f5e);
    color: white;
    border-color: var(--primary-color, #f43f5e);
}

.rsvp-button {
    background-color: var(--primary-color, #f43f5e);
    color: white;
}

.rsvp-button:hover:not(:disabled) {
    filter: brightness(1.1);
    transform: translateY(-1px);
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
