<template>
    <AppLayout>
        <template #header>
            Product Management
        </template>

        <div class="mb-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold">Product List</h2>
            <Button @click="showCreateModal = true">Add Product</Button>
        </div>

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="product in products" :key="product.id">
                        <td class="px-6 py-4 whitespace-nowrap">{{ product.name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ product.category.name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ formatCurrency(product.price) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ product.stock }}</td>
                        <td class="px-6 py-4 whitespace-nowrap flex space-x-2">
                            <Button variant="secondary" @click="openEditModal(product)">Edit</Button>
                            <Button variant="danger" @click="confirmDelete(product)">Delete</Button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Create Modal -->
        <Modal :show="showCreateModal" title="Add New Product" @close="showCreateModal = false">
            <form @submit.prevent="submitCreate">
                <Input label="Name" v-model="createForm.name" :error="createForm.errors.name" required />
                <Input label="Description" v-model="createForm.description" type="textarea" :error="createForm.errors.description" />
                <Input label="Price" v-model="createForm.price" type="number" :error="createForm.errors.price" required />
                <Input label="Stock" v-model="createForm.stock" type="number" :error="createForm.errors.stock" required />
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select v-model="createForm.category_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                    </select>
                    <p v-if="createForm.errors.category_id" class="mt-1 text-sm text-red-600">{{ createForm.errors.category_id }}</p>
                </div>

                <template #footer>
                    <Button variant="secondary" @click="showCreateModal = false">Cancel</Button>
                    <Button type="submit">Save</Button>
                </template>
            </form>
        </Modal>

        <!-- Edit Modal -->
        <Modal :show="showEditModal" title="Edit Product" @close="showEditModal = false">
            <form @submit.prevent="submitEdit">
                <Input label="Name" v-model="editForm.name" :error="editForm.errors.name" required />
                <Input label="Description" v-model="editForm.description" type="textarea" :error="editForm.errors.description" />
                <Input label="Price" v-model="editForm.price" type="number" :error="editForm.errors.price" required />
                <Input label="Stock" v-model="editForm.stock" type="number" :error="editForm.errors.stock" required />
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select v-model="editForm.category_id" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                    </select>
                    <p v-if="editForm.errors.category_id" class="mt-1 text-sm text-red-600">{{ editForm.errors.category_id }}</p>
                </div>

                <template #footer>
                    <Button variant="secondary" @click="showEditModal = false">Cancel</Button>
                    <Button type="submit">Update</Button>
                </template>
            </form>
        </Modal>

        <!-- Delete Confirmation Modal -->
        <Modal :show="showDeleteModal" title="Confirm Delete" @close="showDeleteModal = false">
            <p>Are you sure you want to delete this product?</p>
            
            <template #footer>
                <Button variant="secondary" @click="showDeleteModal = false">Cancel</Button>
                <Button variant="danger" @click="deleteProduct">Delete</Button>
            </template>
        </Modal>
    </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import Button from '@/Components/Button.vue';
import Modal from '@/Components/Modal.vue';
import Input from '@/Components/Input.vue';

const props = defineProps({
    products: Array,
    categories: Array,
});

const showCreateModal = ref(false);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const productToDelete = ref(null);

const createForm = useForm({
    name: '',
    description: '',
    price: '',
    stock: '',
    category_id: '',
});

const editForm = useForm({
    id: null,
    name: '',
    description: '',
    price: '',
    stock: '',
    category_id: '',
});

const submitCreate = () => {
    createForm.post(route('products.store'), {
        preserveScroll: true,
        onSuccess: () => {
            showCreateModal.value = false;
            createForm.reset();
        },
    });
};

const openEditModal = (product) => {
    editForm.id = product.id;
    editForm.name = product.name;
    editForm.description = product.description;
    editForm.price = product.price;
    editForm.stock = product.stock;
    editForm.category_id = product.category_id;
    showEditModal.value = true;
};

const submitEdit = () => {
    editForm.put(route('products.update', editForm.id), {
        preserveScroll: true,
        onSuccess: () => {
            showEditModal.value = false;
        },
    });
};

const confirmDelete = (product) => {
    productToDelete.value = product.id;
    showDeleteModal.value = true;
};

const deleteProduct = () => {
    router.delete(route('products.destroy', productToDelete.value), {
        preserveScroll: true,
        onSuccess: () => {
            showDeleteModal.value = false;
            productToDelete.value = null;
        },
    };
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(value);
};
</script>