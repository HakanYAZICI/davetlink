<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    packages: Array,
});

const editingProduct = ref(null);
const showCreateModal = ref(false);
const showDeleteConfirm = ref(null);

const editForm = useForm({
    name: '',
    description: '',
    icon: '📦',
    price: 0,
    original_price: null,
    dealer_commission_rate: 15,
    is_active: true,
    is_popular: false,
    is_refundable: true,
    features: [],
});

const createForm = useForm({
    slug: '',
    name: '',
    description: '',
    icon: '📦',
    price: 0,
    original_price: null,
    dealer_commission_rate: 15,
    is_active: true,
    is_popular: false,
    is_refundable: true,
    features: [],
});

const startEdit = (product) => {
    editingProduct.value = product.id;
    editForm.name = product.name;
    editForm.description = product.description || '';
    editForm.icon = product.icon || '📦';
    editForm.price = product.price;
    editForm.original_price = product.original_price;
    editForm.dealer_commission_rate = product.dealer_commission_rate;
    editForm.is_active = product.is_active;
    editForm.is_popular = product.is_popular;
    editForm.is_refundable = product.is_refundable ?? true;
    editForm.features = product.features || [];
};

const cancelEdit = () => {
    editingProduct.value = null;
    editForm.reset();
};

const saveProduct = (product) => {
    editForm.put(route('admin.products.update', product.id), {
        preserveScroll: true,
        onSuccess: () => {
            editingProduct.value = null;
        },
    });
};

const toggleActive = (product) => {
    router.post(route('admin.products.toggle-active', product.id), {}, {
        preserveScroll: true,
    });
};

const createProduct = () => {
    createForm.post(route('admin.products.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showCreateModal.value = false;
            createForm.reset();
        },
    });
};

const deleteProduct = (product) => {
    router.delete(route('admin.products.destroy', product.id), {
        preserveScroll: true,
        onSuccess: () => {
            showDeleteConfirm.value = null;
        },
    });
};

const calculateCommission = (price, rate) => {
    return (price * (rate / 100)).toFixed(2);
};
</script>

<template>
    <Head title="Ürün Yönetimi" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Ürün & Fiyat Yönetimi 💰</h2>
                    <p class="text-gray-500 text-sm mt-1">Paket fiyatlarını ve özelliklerini buradan yönetin</p>
                </div>
                <button @click="showCreateModal = true" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-rose-500 to-pink-600 text-white rounded-xl hover:from-rose-600 hover:to-pink-700 transition-all font-medium shadow-lg shadow-rose-200">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Yeni Paket
                </button>
            </div>
        </template>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <!-- Main Packages -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-rose-500 to-pink-600">
                        <h3 class="text-xl font-bold text-white">📦 Ana Paketler</h3>
                    </div>
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="text-left text-sm text-gray-500 border-b">
                                        <th class="pb-3 font-medium">Ürün</th>
                                        <th class="pb-3 font-medium">Fiyat</th>
                                        <th class="pb-3 font-medium">Komisyon %</th>
                                        <th class="pb-3 font-medium">Komisyon ₺</th>
                                        <th class="pb-3 font-medium">İade</th>
                                        <th class="pb-3 font-medium">Durum</th>
                                        <th class="pb-3 font-medium">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="product in packages" :key="product.id" class="hover:bg-gray-50">
                                        <td class="py-4">
                                            <div class="flex items-center gap-3">
                                                <span class="text-2xl">{{ product.icon }}</span>
                                                <div v-if="editingProduct !== product.id">
                                                    <p class="font-medium text-gray-900">{{ product.name }}</p>
                                                    <p class="text-xs text-gray-500">{{ product.slug }}</p>
                                                </div>
                                                <input v-else v-model="editForm.name" class="px-2 py-1 border rounded text-sm" />
                                            </div>
                                        </td>
                                        <td class="py-4">
                                            <span v-if="editingProduct !== product.id" class="font-bold text-gray-900">₺{{ product.price }}</span>
                                            <input v-else v-model="editForm.price" type="number" step="0.01" class="w-24 px-2 py-1 border rounded text-sm" />
                                            <div v-if="editForm.errors.price" class="text-red-500 text-xs mt-1">{{ editForm.errors.price }}</div>
                                        </td>
                                        <td class="py-4">
                                            <span v-if="editingProduct !== product.id" class="text-gray-600">%{{ product.dealer_commission_rate }}</span>
                                            <input v-else v-model="editForm.dealer_commission_rate" type="number" step="0.1" class="w-20 px-2 py-1 border rounded text-sm" />
                                            <div v-if="editForm.errors.dealer_commission_rate" class="text-red-500 text-xs mt-1">{{ editForm.errors.dealer_commission_rate }}</div>
                                        </td>
                                        <td class="py-4">
                                            <span class="text-green-600 font-medium">
                                                +₺{{ editingProduct === product.id ? calculateCommission(editForm.price, editForm.dealer_commission_rate) : calculateCommission(product.price, product.dealer_commission_rate) }}
                                            </span>
                                        </td>
                                        <td class="py-4">
                                            <span v-if="editingProduct !== product.id" :class="product.is_refundable ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" class="px-2 py-1 rounded-full text-xs font-medium">
                                                {{ product.is_refundable ? '✓ İade Var' : '✗ İade Yok' }}
                                            </span>
                                            <label v-else class="flex items-center gap-2 text-sm">
                                                <input type="checkbox" v-model="editForm.is_refundable" class="rounded text-rose-500" />
                                                İade
                                            </label>
                                        </td>
                                        <td class="py-4">
                                            <button @click="toggleActive(product)" :class="product.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'" class="px-2 py-1 rounded-full text-xs font-medium">
                                                {{ product.is_active ? 'Aktif' : 'Pasif' }}
                                            </button>
                                        </td>
                                        <td class="py-4">
                                            <div v-if="editingProduct !== product.id" class="flex gap-2">
                                                <button @click="startEdit(product)" class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">Düzenle</button>
                                                <button @click="showDeleteConfirm = product.id" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">Sil</button>
                                            </div>
                                            <div v-else class="flex gap-2">
                                                <button @click="saveProduct(product)" class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">Kaydet</button>
                                                <button @click="cancelEdit" class="px-3 py-1 bg-gray-400 text-white text-xs rounded hover:bg-gray-500">İptal</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div v-if="showDeleteConfirm" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4 shadow-2xl">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">⚠️ Silme Onayı</h3>
                        <p class="text-gray-600 mb-6">Bu paketi silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.</p>
                        <div class="flex gap-3">
                            <button @click="deleteProduct(packages.find(p => p.id === showDeleteConfirm))" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 font-medium">Evet, Sil</button>
                            <button @click="showDeleteConfirm = null" class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 font-medium">İptal</button>
                        </div>
                    </div>
                </div>

                <!-- Create Modal -->
                <div v-if="showCreateModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-2xl p-6 max-w-lg w-full mx-4 shadow-2xl max-h-[90vh] overflow-y-auto">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">➕ Yeni Paket Ekle</h3>
                        
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug (URL)</label>
                                    <input v-model="createForm.slug" type="text" class="w-full px-3 py-2 border rounded-lg" placeholder="ornek-paket" />
                                    <div v-if="createForm.errors.slug" class="text-red-500 text-xs mt-1">{{ createForm.errors.slug }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">İkon</label>
                                    <input v-model="createForm.icon" type="text" class="w-full px-3 py-2 border rounded-lg" placeholder="📦" />
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Paket Adı</label>
                                <input v-model="createForm.name" type="text" class="w-full px-3 py-2 border rounded-lg" placeholder="Premium" />
                                <div v-if="createForm.errors.name" class="text-red-500 text-xs mt-1">{{ createForm.errors.name }}</div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Açıklama</label>
                                <input v-model="createForm.description" type="text" class="w-full px-3 py-2 border rounded-lg" placeholder="En popüler seçim" />
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Fiyat (₺)</label>
                                    <input v-model="createForm.price" type="number" step="0.01" class="w-full px-3 py-2 border rounded-lg" />
                                    <div v-if="createForm.errors.price" class="text-red-500 text-xs mt-1">{{ createForm.errors.price }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Komisyon (%)</label>
                                    <input v-model="createForm.dealer_commission_rate" type="number" step="0.1" class="w-full px-3 py-2 border rounded-lg" />
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-6">
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" v-model="createForm.is_active" class="rounded text-rose-500" />
                                    Aktif
                                </label>
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" v-model="createForm.is_popular" class="rounded text-rose-500" />
                                    Popüler
                                </label>
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" v-model="createForm.is_refundable" class="rounded text-rose-500" />
                                    İade Var
                                </label>
                            </div>
                        </div>
                        
                        <div class="flex gap-3 mt-6">
                            <button @click="createProduct" :disabled="createForm.processing" class="flex-1 px-4 py-2 bg-gradient-to-r from-rose-500 to-pink-600 text-white rounded-xl hover:from-rose-600 hover:to-pink-700 font-medium disabled:opacity-50">
                                {{ createForm.processing ? 'Kaydediliyor...' : 'Kaydet' }}
                            </button>
                            <button @click="showCreateModal = false; createForm.reset()" class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 font-medium">İptal</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
