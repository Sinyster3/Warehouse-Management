<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head } from '@inertiajs/vue3'

defineOptions({
    layout: AuthenticatedLayout
})

defineProps({
    summary: Object,
    activities: Array
})
</script>

<template>

<Head title="Dashboard" />

<div class="p-8 bg-gray-100 min-h-screen">

    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-3xl font-bold">
                📊 Dashboard
            </h1>

            <p class="text-gray-500 mt-1">
                Warehouse Management System
            </p>
        </div>

    </div>

    <!-- Flash Message -->

    <div
        v-if="$page.props.flash?.success"
        class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg"
    >
        {{ $page.props.flash.success }}
    </div>

    <!-- Card -->

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">

            <div class="text-gray-500">
                📦 Total Produk
            </div>

            <div class="text-4xl font-bold mt-3">
                {{ summary.totalProduct }}
            </div>

        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-purple-500">

            <div class="text-gray-500">
                📚 Total Stock
            </div>

            <div class="text-4xl font-bold mt-3">
                {{ summary.totalStock }}
            </div>

        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">

            <div class="text-gray-500">
                📥 Barang Masuk Hari Ini
            </div>

            <div class="text-4xl font-bold text-green-600 mt-3">
                {{ summary.stockInToday }}
            </div>

        </div>

        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-500">

            <div class="text-gray-500">
                📤 Barang Keluar Hari Ini
            </div>

            <div class="text-4xl font-bold text-red-600 mt-3">
                {{ summary.stockOutToday }}
            </div>

        </div>

    </div>

    <!-- Activity -->

    <div class="bg-white rounded-xl shadow">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold">
                📋 Aktivitas Terbaru
            </h2>

        </div>

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="p-4 text-left">Produk</th>
                    <th class="text-left">Jenis</th>
                    <th class="text-left">Qty</th>
                    <th class="text-left">User</th>
                    <th class="text-left">Tanggal</th>

                </tr>

            </thead>

            <tbody>

                <tr
                    v-for="item in activities"
                    :key="item.id"
                    class="border-b hover:bg-gray-50 transition"
                >

                    <td class="p-4">

                        {{ item.product.name }}

                    </td>

                    <td>

                        <span
                            v-if="item.type=='IN'"
                            class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold"
                        >
                            🟢 Masuk
                        </span>

                        <span
                            v-else
                            class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold"
                        >
                            🔴 Keluar
                        </span>

                    </td>

                    <td>

                        {{ item.qty }}

                    </td>

                    <td>

                        {{ item.user.name }}

                    </td>

                    <td>

                        {{ new Date(item.created_at).toLocaleString('id-ID') }}

                    </td>

                </tr>

                <tr v-if="activities.length === 0">

                    <td
                        colspan="5"
                        class="text-center py-10 text-gray-400"
                    >

                        Belum ada aktivitas.

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

</template>