<script setup>
import RestaurantLayout from "@/Layouts/RestaurantLayout.vue";
import { useForm, Link } from "@inertiajs/vue3";

const props = defineProps({
    table: Object,
});

const form = useForm({
    name: props.table.name,
    status: props.table.status,
});

const submit = () => {
    form.put(route("tables.update", props.table.id), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <RestaurantLayout>
        <div class="max-w-lg mx-auto p-6">
            <h1 class="text-xl font-bold mb-4">Edit Table</h1>

            <form @submit.prevent="submit" class="space-y-4">
                <input v-model="form.name" class="border p-2 rounded w-full" />
                <select v-model="form.status" class="border p-2 rounded w-full">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                <button
                    type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded"
                >
                    Save
                </button>
            </form>
        </div>
    </RestaurantLayout>
</template>
