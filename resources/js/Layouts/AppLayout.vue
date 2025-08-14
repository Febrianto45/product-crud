<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-900">
                    <slot name="header"></slot>
                </h1>
                <div class="flex items-center space-x-4">
                    <!-- User dropdown or other header content -->
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <div class="flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-white shadow-md h-screen sticky top-0">
                <div class="p-4">
                    <nav>
                        <ul class="space-y-2">
                            <li>
                                <Link href="/products" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">
                                    Products
                                </Link>
                            </li>
                            <li>
                                <Link href="/categories" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded">
                                    Categories
                                </Link>
                            </li>
                        </ul>
                    </nav>
                </div>
            </aside>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>