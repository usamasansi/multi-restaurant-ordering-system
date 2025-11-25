<script setup>
import { ref, watch } from "vue";
import { useForm, router } from "@inertiajs/vue3";
import RestaurantLayout from "@/Layouts/RestaurantLayout.vue";

const props = defineProps({
    menu: Object,
    tables: Array,
});

const form = useForm({
    table_id: props.menu.table_id || "",
    name: props.menu.name || "",
    description: props.menu.description || "",
    price: props.menu.price || "",
    status: props.menu.status || "active",
    image: null,
});

// Watch for changes in props.menu to update form values
watch(
    () => props.menu,
    (menu) => {
        if (menu) {
            form.table_id = menu.table_id || "";
            form.name = menu.name || "";
            form.description = menu.description || "";
            form.price = menu.price || "";
            form.status = menu.status || "active";
        }
    },
    { immediate: true }
);

const submit = () => {
    console.log("Submitting form...", form.data());
    console.log("Image selected:", form.image); // Debug image field

    router.post(route("menus.update", { menu: props.menu.id }), form, {
        onSuccess: () => {
            console.log("✅ Menu updated successfully");
            form.reset("image"); // Reset image field after success
        },
        onError: (errors) => {
            console.log("❌ Error updating menu:", errors);
        },
    });
};

// Clear file input
const clearFileInput = () => {
    form.image = null;
};
</script>

<template>
    <RestaurantLayout>
        <div class="max-w-lg mx-auto p-6">
            <h1 class="text-xl font-bold mb-4">Edit Menu</h1>

            <form @submit.prevent="submit" class="space-y-3">
                <div>
                    <label for="name" class="block text-sm font-medium"
                        >Name</label
                    >
                    <input
                        id="name"
                        v-model="form.name"
                        class="border p-2 rounded w-full"
                        :class="{ 'border-red-500': form.errors.name }"
                    />
                    <p v-if="form.errors.name" class="text-red-500 text-sm">
                        {{ form.errors.name }}
                    </p>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium"
                        >Description</label
                    >
                    <textarea
                        id="description"
                        v-model="form.description"
                        class="border p-2 rounded w-full"
                        :class="{ 'border-red-500': form.errors.description }"
                    ></textarea>
                    <p
                        v-if="form.errors.description"
                        class="text-red-500 text-sm"
                    >
                        {{ form.errors.description }}
                    </p>
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium"
                        >Price</label
                    >
                    <input
                        id="price"
                        v-model="form.price"
                        type="number"
                        step="0.01"
                        class="border p-2 rounded w-full"
                        :class="{ 'border-red-500': form.errors.price }"
                    />
                    <p v-if="form.errors.price" class="text-red-500 text-sm">
                        {{ form.errors.price }}
                    </p>
                </div>

                <div>
                    <label for="table_id" class="block text-sm font-medium"
                        >Table</label
                    >
                    <select
                        id="table_id"
                        v-model="form.table_id"
                        class="border p-2 rounded w-full"
                        :class="{ 'border-red-500': form.errors.table_id }"
                    >
                        <option value="" disabled>Select a table</option>
                        <option v-for="t in tables" :key="t.id" :value="t.id">
                            {{ t.name }}
                        </option>
                    </select>
                    <p v-if="form.errors.table_id" class="text-red-500 text-sm">
                        {{ form.errors.table_id }}
                    </p>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium"
                        >Status</label
                    >
                    <select
                        id="status"
                        v-model="form.status"
                        class="border p-2 rounded w-full"
                        :class="{ 'border-red-500': form.errors.status }"
                    >
                        <option value="">please select status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <p v-if="form.errors.status" class="text-red-500 text-sm">
                        {{ form.errors.status }}
                    </p>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium"
                        >Image</label
                    >
                    <input
                        id="image"
                        type="file"
                        @change="(e) => (form.image = e.target.files[0])"
                        class="border p-2 rounded w-full"
                        :class="{ 'border-red-500': form.errors.image }"
                        accept="image/jpeg,image/png,image/gif"
                    />
                    <button
                        v-if="form.image"
                        type="button"
                        @click="clearFileInput"
                        class="text-sm text-red-500 mt-1"
                    >
                        Clear Image
                    </button>
                    <p v-if="form.errors.image" class="text-red-500 text-sm">
                        {{ form.errors.image }}
                    </p>
                    <div v-if="props.menu.image" class="mt-2">
                        <img
                            :src="'/storage/' + props.menu.image"
                            alt="Current Image"
                            class="w-32 h-32 object-cover"
                        />
                    </div>
                </div>

                <button
                    type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded"
                    :disabled="form.processing"
                >
                    {{ form.processing ? "Updating..." : "Update" }}
                </button>
            </form>
        </div>
    </RestaurantLayout>
</template>
