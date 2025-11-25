<script setup>
import { ref } from "vue";
import { Link, router } from "@inertiajs/vue3";

const drawer = ref(true);

// Logout functionality
const logout = () => {
    router.post("/logout");
};
</script>

<template>
    <v-app>
        <!-- Sidebar -->
        <v-navigation-drawer
            v-model="drawer"
            app
            class="pa-3"
            color="grey-lighten-4"
        >
            <v-list>
                <v-list-item>
                    <v-list-item-title class="text-h6 font-weight-bold">
                        🍽 Restaurant Panel
                    </v-list-item-title>
                </v-list-item>

                <v-divider class="my-3"></v-divider>

                <!-- Dashboard -->
                <Link href="/dashboard">
                    <v-list-item link>
                        <v-list-item-title>Dashboard</v-list-item-title>
                    </v-list-item>
                </Link>

                <!-- Orders -->
                <Link href="/restaurant/orders">
                    <v-list-item link>
                        <v-list-item-title>Orders</v-list-item-title>
                    </v-list-item>
                </Link>

                <!-- Menus -->
                <Link href="/menus">
                    <v-list-item link>
                        <v-list-item-title>Menus</v-list-item-title>
                    </v-list-item>
                </Link>

                <!-- Tables -->
                <Link href="/tables">
                    <v-list-item link>
                        <v-list-item-title>Tables</v-list-item-title>
                    </v-list-item>
                </Link>

                <v-divider class="my-4"></v-divider>

                <!-- Logout -->
                <v-btn block color="red" variant="outlined" @click="logout">
                    Logout
                </v-btn>
            </v-list>
        </v-navigation-drawer>

        <!-- Header -->
        <v-app-bar app color="primary" dark>
            <v-app-bar-nav-icon @click="drawer = !drawer" />
            <v-toolbar-title>Restaurant Dashboard</v-toolbar-title>
        </v-app-bar>

        <!-- Main content -->
        <v-main>
            <v-container class="py-6">
                <slot />
            </v-container>
        </v-main>
    </v-app>
</template>
