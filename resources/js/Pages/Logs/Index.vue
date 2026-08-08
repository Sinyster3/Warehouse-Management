<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineOptions({
    layout: AuthenticatedLayout
})

defineProps({
    logs: Array
})

</script>

<template>
    <h1 class="text-3xl font-bold mb-6">
        📋 Activity Log
    </h1>

    <div
        v-if="$page.props.flash.success"
        class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg"
    >
        {{ $page.props.flash.success }}
    </div>

    <div class="bg-white rounded-xl shadow">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Tanggal</th>
                    <th>Produk</th>
                    <th>Jenis</th>
                    <th>Qty</th>
                    <th>User</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>
                <tr
                v-for="item in logs"
                :key="item.id"
                class="border-b"
                >
                    <td class="p-3">
                    {{ new Date(item.created_at).toLocaleString('id-ID') }}
                    </td>

                    <td>
                    {{ new Date(item.created_at).toLocaleString('id-ID') }}
                    </td>

                    <td>
                        <span
                            v-if="item.type === 'IN'"
                            class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold"
                        >
                            Barang Masuk
                        </span>

                        <span
                            v-else
                            class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold"
                        >
                            Barang Keluar
                        </span>
                    </td>

                    <td>
                        {{ item.qty }}
                    </td>

                    <td>
                        {{ item.user.name }}
                    </td>

                    <td>
                        {{ item.note }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>