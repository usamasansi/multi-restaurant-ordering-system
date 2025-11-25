<script setup>
import RestaurantLayout from "@/Layouts/RestaurantLayout.vue";
import { useForm, Link } from "@inertiajs/vue3";

const props = defineProps({
    menus: Array,
    tables: Array,
    username: String,
});

const form = useForm({
    table_id: "",
    name: "",
    description: "",
    price: "",
    image: null,
});

const submit = () => {
    form.post(route("menus.store"), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <RestaurantLayout>
        <div class="max-w-5xl mx-auto p-6">
            <h1 class="text-2xl font-bold mb-4">My Menus {{ username }}</h1>

            <!-- ✅ Add Menu Form -->
            <form
                @submit.prevent="submit"
                class="grid gap-4 mb-8"
                enctype="multipart/form-data"
            >
                <!-- Table -->
                <div>
                    <select
                        v-model="form.table_id"
                        class="border p-2 rounded w-full"
                        :class="{
                            'border-red-500 bg-red-50': form.errors.table_id,
                        }"
                    >
                        <option value="">Select Table</option>
                        <option v-for="t in tables" :key="t.id" :value="t.id">
                            {{ t.name }}
                        </option>
                    </select>
                    <p
                        v-if="form.errors.table_id"
                        class="text-red-500 text-sm mt-1"
                    >
                        {{ form.errors.table_id }}
                    </p>
                </div>

                <!-- Name -->
                <div>
                    <input
                        v-model="form.name"
                        placeholder="Dish Name"
                        class="border p-2 rounded w-full"
                        :class="{
                            'border-red-500 bg-red-50': form.errors.name,
                        }"
                    />
                    <p
                        v-if="form.errors.name"
                        class="text-red-500 text-sm mt-1"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <!-- Description -->
                <div>
                    <textarea
                        v-model="form.description"
                        placeholder="Description"
                        class="border p-2 rounded w-full"
                        :class="{
                            'border-red-500 bg-red-50': form.errors.description,
                        }"
                    ></textarea>
                    <p
                        v-if="form.errors.description"
                        class="text-red-500 text-sm mt-1"
                    >
                        {{ form.errors.description }}
                    </p>
                </div>

                <!-- Price -->
                <div>
                    <input
                        v-model="form.price"
                        placeholder="Price"
                        type="number"
                        step="0.01"
                        class="border p-2 rounded w-full"
                        :class="{
                            'border-red-500 bg-red-50': form.errors.price,
                        }"
                    />
                    <p
                        v-if="form.errors.price"
                        class="text-red-500 text-sm mt-1"
                    >
                        {{ form.errors.price }}
                    </p>
                </div>

                <!-- Image -->
                <div>
                    <input
                        type="file"
                        @change="(e) => (form.image = e.target.files[0])"
                        class="border p-2 rounded w-full"
                        :class="{
                            'border-red-500 bg-red-50': form.errors.image,
                        }"
                    />
                    <p
                        v-if="form.errors.image"
                        class="text-red-500 text-sm mt-1"
                    >
                        {{ form.errors.image }}
                    </p>
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition"
                    :disabled="form.processing"
                >
                    {{ form.processing ? "Submitting..." : "Add Menu" }}
                </button>
            </form>

            <!-- ✅ Menus List -->
            <div v-if="menus.length">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div
                        v-for="menu in menus"
                        :key="menu.id"
                        class="border rounded-lg p-4 shadow-sm"
                    >
                        <img
                            v-if="menu.image_url"
                            :src="menu.image_url"
                            class="w-full h-40 object-cover rounded mb-3"
                        />
                        <h2 class="font-bold text-lg">{{ menu.name }}</h2>
                        <p class="text-gray-600">{{ menu.description }}</p>
                        <p class="text-blue-600 font-semibold mt-1">
                            $ {{ menu.price }}
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            Table: {{ menu.table?.name }}
                        </p>

                        <Link
                            :href="route('menus.edit', menu.id)"
                            class="bg-green-600 text-white text-sm px-3 py-1 rounded mt-3 inline-block"
                        >
                            Edit
                        </Link>
                    </div>
                </div>
            </div>
            <p v-else>No menus added yet.</p>
        </div>
    </RestaurantLayout>
</template>
