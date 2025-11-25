<script setup>
import { ref } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { useForm } from "@inertiajs/vue3";
import { Link } from "@inertiajs/vue3";
import RestaurantLayout from "@/Layouts/RestaurantLayout.vue";

const props = defineProps({
    tables: Array,
});

// Local copy of tables to instantly reflect changes
const localTables = ref([...props.tables]);

// Add Table form
const form = useForm({
    name: "",
    status: "active",
});

// Add new table — instant update (no reload)
const submit = () => {
    if (!form.name.trim()) return;

    // 1️⃣ Optimistic local update
    const tempId = Date.now();
    const newTable = {
        id: tempId,
        name: form.name,
        status: "active",
    };
    localTables.value.push(newTable);

    // 2️⃣ Send request to backend
    form.post(route("tables.store"), {
        preserveScroll: true,
        onSuccess: (page) => {
            // Replace temporary table with actual one returned by backend (if you return it)
            const created = page.props.flash?.table;
            if (created) {
                const index = localTables.value.findIndex(
                    (t) => t.id === tempId
                );
                if (index !== -1) localTables.value[index] = created;
            }
            form.reset();
        },
        onError: () => {
            // Rollback if error
            localTables.value = localTables.value.filter(
                (t) => t.id !== tempId
            );
        },
    });
};

// Toggle table status instantly
const toggleStatus = (table) => {
    const index = localTables.value.findIndex((t) => t.id === table.id);
    if (index === -1) return;

    const newStatus = table.status === "active" ? "inactive" : "active";
    localTables.value[index].status = newStatus;

    Inertia.put(
        route("tables.update", table.id),
        {
            name: table.name,
            status: newStatus,
        },
        {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                Inertia.reload({ only: ["restaurants"] });
            },
            onError: (errors) => {
                console.error(errors);
                // Rollback on error
                localTables.value[index].status = table.status;
            },
        }
    );
};

const deleteTable = (table) => {
    if (!confirm("Are you sure you want to delete this table?")) return;

    const oldTables = [...localTables.value];
    localTables.value = localTables.value.filter((t) => t.id !== table.id);

    Inertia.delete(route("tables.destroy", table.id), {
        preserveScroll: true,
        onError: (errors) => {
            // Rollback if deletion fails
            localTables.value = oldTables;
            alert("Failed to delete the table. Try again.");
        },
    });
};
</script>

<template>
    <RestaurantLayout>
        <div class="max-w-4xl mx-auto p-6">
            <h1 class="text-2xl font-bold mb-4">My Tables</h1>

            <!-- Add New Table -->
            <form @submit.prevent="submit" class="flex gap-2 mb-6">
                <input
                    v-model="form.name"
                    placeholder="Table name"
                    class="border p-2 rounded w-full"
                />
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded"
                >
                    Add
                </button>
            </form>

            <!-- Tables List -->
            <div v-if="localTables.length">
                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-2">Name</th>
                            <th class="p-2">Menus Count</th>
                            <th class="p-2">Status</th>
                            <th class="p-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="table in localTables"
                            :key="table.id"
                            class="border-t"
                        >
                            <td class="p-2">{{ table.name }}</td>
                            <td class="p-2 text-center">
                                {{ table.menus_count ?? 0 }}
                            </td>
                            <td class="p-2">
                                <span
                                    :class="
                                        table.status === 'active'
                                            ? 'text-green-600 font-semibold'
                                            : 'text-gray-400 font-semibold'
                                    "
                                >
                                    {{ table.status }}
                                </span>
                            </td>
                            <td class="p-2">
                                <button
                                    @click="toggleStatus(table)"
                                    class="text-sm bg-yellow-500 text-white px-3 py-1 rounded"
                                >
                                    Toggle
                                </button>
                                <Link
                                    :href="route('tables.edit', table.id)"
                                    class="text-sm bg-blue-600 text-white px-3 py-1 rounded ml-2"
                                    >Edit</Link
                                >

                                <button
                                    @click="deleteTable(table)"
                                    class="text-sm bg-red-600 text-white px-3 py-1 rounded ml-2 hover:bg-red-700"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p v-else>No tables yet.</p>
        </div>
    </RestaurantLayout>
</template>
