<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()
</script>

<template>
    <div class="min-h-screen bg-gray-100">

        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-8 py-4 flex justify-between items-center">

                <!-- Logo + Menu -->
                <div class="flex items-center gap-10">

                    <h1 class="text-2xl font-bold text-blue-600">
                        📦 Warehouse Management
                    </h1>

                    <nav class="flex items-center gap-6">

                        <Link
                            :href="route('dashboard')"
                            class="text-gray-700 hover:text-blue-600 font-medium"
                        >
                            Dashboard
                        </Link>

                        <Link
                            :href="route('products.index')"
                            class="text-gray-700 hover:text-blue-600 font-medium"
                        >
                            Produk
                        </Link>

                        <Link
                            :href="route('stock.in')"
                            class="text-gray-700 hover:text-blue-600 font-medium"
                        >
                            Barang Masuk
                        </Link>

                        <Link
                            :href="route('stock.out')"
                            class="text-gray-700 hover:text-blue-600 font-medium"
                        >
                            Barang Keluar
                        </Link>

                        <Link
                            :href="route('logs')"
                            class="text-gray-700 hover:text-blue-600 font-medium"
                        >
                            Activity Log
                        </Link>

                    </nav>

                </div>

                <!-- User -->
                <div class="flex items-center gap-4">

                    <div class="text-right">
                        <div class="font-semibold">
                            {{ page.props.auth.user.name }}
                        </div>

                        <div class="text-sm text-gray-500">
                            {{ page.props.auth.user.role }}
                        </div>
                    </div>

                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg"
                    >
                        Logout
                    </Link>

                </div>

            </div>
        </header>

        <!-- Content -->
        <main class="max-w-7xl mx-auto p-8">

            <!-- Tombol Kembali -->
            <div
                v-if="$page.url !== '/dashboard'"
                class="mb-6"
            >
                <button
                    @click="$inertia.visit(route('dashboard'))"
                    class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg"
                >
                    ← Kembali
                </button>
            </div>

            <slot />

        </main>
        <footer class="text-center text-gray-500 py-6 border-t mt-10">
            © Warehouse Management System 
            <p>Developed by Mohammad Habli Islamy Sholihin</p>
            2026
        </footer>

    </div>
</template>