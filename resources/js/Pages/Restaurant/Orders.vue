<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";
import { useToast } from "vue-toastification";
import RestaurantLayout from "@/Layouts/RestaurantLayout.vue";

const toast = useToast();
const loading = ref(false);
const baseUrl = "http://127.0.0.1:8000"; // your backend URL
const token = localStorage.getItem("token"); // assuming you store auth token here
const props = defineProps({
    orders: Array,
});

const orders = ref(props.orders);
// ✅ Fetch restaurant orders
const fetchOrders = async () => {
    loading.value = true;
    try {
        const res = await axios.get(`${baseUrl}/restaurant/orders`, {
            withCredentials: true,
        });

        orders.value = res.data.orders;
    } catch (err) {
        console.error(err.response?.data || err);
        toast.error("Failed to fetch orders");
    } finally {
        loading.value = false;
    }
};

// ✅ Update order status
const updateStatus = async (id, status) => {
    try {
        await axios.post(`/orders/${id}/status`, { status });
        toast.success("Status updated!");
    } catch (error) {
        console.error(error);
        toast.error("Failed to update!");
    }
};
</script>

<template>
    <RestaurantLayout>
        <div class="p-6">
            <h1 class="text-2xl font-bold mb-4">🍽 Restaurant Orders</h1>

            <div v-if="loading" class="text-gray-500">Loading orders...</div>

            <div v-else-if="orders.length === 0" class="text-gray-500">
                No orders found.
            </div>

            <div v-else class="space-y-6">
                <div
                    v-for="order in orders"
                    :key="order.id"
                    class="border rounded-lg p-4 shadow-sm bg-white"
                >
                    <div class="flex justify-between items-center mb-2">
                        <h2 class="font-semibold">Order #{{ order.id }}</h2>
                        <span
                            :class="{
                                'text-yellow-600': order.status === 'pending',
                                'text-green-600': order.status === 'completed',
                                'text-red-600': order.status === 'cancelled',
                            }"
                        >
                            {{ order.status }}
                        </span>
                    </div>

                    <p class="text-gray-500 text-sm mb-2">
                        Created at:
                        {{ new Date(order.created_at).toLocaleString() }}
                    </p>

                    <ul class="border-t pt-2 mb-4">
                        <li
                            v-for="item in order.items"
                            :key="item.id"
                            class="flex justify-between py-1"
                        >
                            <span
                                >{{ item.menu.name }} (x{{
                                    item.quantity
                                }})</span
                            >
                            <span>Rs {{ item.price }}</span>
                        </li>
                    </ul>

                    <div class="flex justify-between items-center">
                        <span class="font-bold"
                            >Total: Rs {{ order.total }}</span
                        >

                        <select
                            v-model="order.status"
                            @change="updateStatus(order.id, order.status)"
                            class="border rounded p-1"
                        >
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </RestaurantLayout>
</template>

<style scoped>
select {
    outline: none;
}
</style>
