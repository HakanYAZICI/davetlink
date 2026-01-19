<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    products: Array,
    eventTypes: Object,
});

const form = useForm({
    customer_name: '',
    customer_phone: '',
    event_type: '',
    product_id: '',
    notes: '',
});

const submit = () => {
    form.post(route('dealer.sales.store'));
};

const selectedProduct = () => {
    if (!form.product_id) return null;
    return props.products.find(p => p.id === parseInt(form.product_id));
};

const calculateCommission = () => {
    const product = selectedProduct();
    if (!product) return { amount: 0, rate: 0 };
    const rate = Number(product.dealer_commission_rate || 0);
    const amount = (Number(product.price || 0) * (rate / 100)).toFixed(2);
    return { amount, rate };
};
</script>

<template>
    <Head title="Yeni Satış - Bayi Paneli" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('dealer.sales')" class="p-2 hover:bg-gray-100 rounded-xl transition-colors">
                    <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </Link>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Yeni Satış Kaydet</h2>
                    <p class="text-gray-500 text-sm mt-1">Müşterinize yaptığınız satışı kaydedin</p>
                </div>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Customer Info -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Müşteri Adı *</label>
                            <input 
                                v-model="form.customer_name"
                                type="text" 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition-all"
                                placeholder="Ahmet Yılmaz"
                            />
                            <p v-if="form.errors.customer_name" class="text-red-500 text-sm mt-1">{{ form.errors.customer_name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Müşteri Telefonu</label>
                            <input 
                                v-model="form.customer_phone"
                                type="tel" 
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition-all"
                                placeholder="0532 123 45 67"
                            />
                        </div>

                        <!-- Event Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Etkinlik Tipi *</label>
                            <div class="grid grid-cols-2 gap-3">
                                <button 
                                    v-for="(label, key) in eventTypes" :key="key"
                                    type="button"
                                    @click="form.event_type = key"
                                    class="p-4 rounded-xl border-2 transition-all text-left"
                                    :class="form.event_type === key 
                                        ? 'border-rose-500 bg-rose-50' 
                                        : 'border-gray-200 hover:border-rose-300'"
                                >
                                    <span class="text-2xl block mb-1">
                                        {{ key === 'wedding' ? '💒' : key === 'engagement' ? '💍' : key === 'birthday' ? '🎂' : '🎉' }}
                                    </span>
                                    <span class="font-medium text-gray-900">{{ label }}</span>
                                </button>
                            </div>
                            <p v-if="form.errors.event_type" class="text-red-500 text-sm mt-1">{{ form.errors.event_type }}</p>
                        </div>

                        <!-- Product -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Satılan Paket *</label>
                            <select 
                                v-model="form.product_id"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition-all"
                            >
                                <option value="">Paket Seçiniz</option>
                                <option v-for="product in products" :key="product.id" :value="product.id">
                                    {{ product.name }} - {{ parseFloat(product.price).toLocaleString('tr-TR') }} ₺
                                </option>
                            </select>
                            <p v-if="form.errors.product_id" class="text-red-500 text-sm mt-1">{{ form.errors.product_id }}</p>
                        </div>

                        <!-- Commission Preview -->
                        <div v-if="form.product_id" class="bg-green-50 rounded-xl p-4 border border-green-100">
                            <div class="flex items-center justify-between">
                                <span class="text-green-700 font-medium">Kazanacağınız Komisyon</span>
                                <span class="text-2xl font-bold text-green-600">{{ calculateCommission().amount }} ₺</span>
                            </div>
                            <p class="text-green-600 text-sm mt-1">(%{{ calculateCommission().rate }} komisyon oranı)</p>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notlar</label>
                            <textarea 
                                v-model="form.notes"
                                rows="3"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-rose-500 focus:ring-2 focus:ring-rose-100 transition-all resize-none"
                                placeholder="Ek bilgiler..."
                            ></textarea>
                        </div>

                        <!-- Submit -->
                        <button 
                            type="submit"
                            :disabled="form.processing"
                            class="w-full py-4 bg-rose-500 text-white rounded-xl font-bold text-lg hover:bg-rose-600 transition-all disabled:opacity-50"
                        >
                            {{ form.processing ? 'Kaydediliyor...' : 'Satışı Kaydet' }}
                        </button>

                        <p class="text-center text-sm text-gray-500">
                            Satış kaydı onaylandıktan sonra komisyonunuz bakiyenize eklenecektir.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
