<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineOptions({
    layout: AuthenticatedLayout
})

defineProps({
    products: Array
})
</script>

<template>

    <div class="p-8">

    <h1 class="text-3xl font-bold mb-6">
        📦 Products
    </h1>
    <div
        v-if="$page.props.flash.success"
        class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg"
    >
        {{ $page.props.flash.success }}
    </div>

        <table class="w-full border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">Code</th>
                    <th>Nama</th>
                    <th>Stock</th>
                    <th>Unit</th>
                </tr>
            </thead>
        
            <tbody>
                <tr
                    v-for="item in products"
                    :key="item.id"
                    class="border-b"
                    >

                    <td class="p-3">{{ item.code }}</td>
                    <td>{{ item.name }}</td>
                    <td>{{ item.stock }}</td>
                    <td>{{ item.unit }}</td>
                </tr>
            </tbody>
            <div class="mt-4 text-gray-500">
                Total Produk :
                <span class="font-bold">
                    {{ products.length }}
                </span>
            </div>
        </table>
    </div>
</template>