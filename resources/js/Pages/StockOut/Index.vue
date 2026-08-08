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
        form.post(route('stock.out.store'))
    }

</script>

<template>

    <div class="p-8">

    <h1 class="text-3xl font-bold mb-8">
    📤 Barang Keluar
    </h1>

    <div
        v-if="$page.props.flash.success"
        class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg"
    >
        {{ $page.props.flash.success }}
    </div>

        <form
            @submit.prevent="submit"
            class="bg-white p-6 rounded-xl shadow max-w-xl space-y-4"
        >

            <div>

                <label class="block mb-1">
                Produk
                </label>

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

                <label class="block mb-1">
                Jumlah
                </label>

                <input
                type="number"
                v-model="form.qty"
                class="w-full border rounded-lg p-2"
                />

            </div>

            <div>

                <label class="block mb-1">
                Catatan
                </label>

                <textarea
                rows="4"
                v-model="form.note"
                class="w-full border rounded-lg p-2"
                ></textarea>

            </div>

            <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700">

                Simpan Barang Keluar

            </button>

        </form>

    </div>

</template>