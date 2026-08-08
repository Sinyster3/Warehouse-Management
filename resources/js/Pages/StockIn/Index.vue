<script setup>
import { useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineOptions({
    layout: AuthenticatedLayout
})

defineProps({
    summary: Object,
    activities: Array,
    products: Array
})


const form = useForm({
    product_id: '',
    qty: '',
    note: ''
})

const submit = () => {
    form.post(route('stock.in.store'))
}

</script>

<template>

    <div class="p-8">

    <h1 class="text-3xl font-bold mb-8">
    📥 Barang Masuk
    </h1>

    <div
        v-if="$page.props.flash.success"
        class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg"
    >
        {{ $page.props.flash.success }}
    </div>

        <form
            @submit.prevent="submit"
            class="bg-white rounded-xl shadow p-6 max-w-xl space-y-4"
        >

            <div>

                <label>Produk</label>

                <select
                    v-model="form.product_id"
                    class="w-full border rounded-lg p-2"
                >

                    <option value="">
                    Pilih Produk
                    </option>

                    <option
                    v-for="item in products"
                    :key="item.id"
                    :value="item.id"
                    >

                    {{ item.name }}

                    </option>

                </select>

            </div>

            <div>

                <label>Jumlah</label>

                <input
                type="number"
                v-model="form.qty"
                class="w-full border rounded-lg p-2"
                />

            </div>

            <div>

                <label>Catatan</label>

                <textarea
                v-model="form.note"
                class="w-full border rounded-lg p-2"
                ></textarea>

            </div>

            <button class="bg-blue-600 text-white px-6 py-2 rounded-lg">

                Simpan

            </button>

        </form>

    </div>

</template>