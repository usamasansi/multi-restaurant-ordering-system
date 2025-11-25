<script setup>
import { computed, ref } from 'vue'
import axios from 'axios'

const props = defineProps({
  restaurants: {
    type: Array,
    required: true,
  },
})

// Safely handle restaurants
const restaurantsList = computed(() =>
  Array.isArray(props.restaurants) ? props.restaurants : []
)

// Quantity per menu item
const quantity = ref({})

// Handle menu purchase
const purchaseMenu = async (menuId, tableId) => {
  try {
    const res = await axios.post('/orders', {
      menu_id: menuId,
      
      quantity: qty,
    });
    alert(res.data.message);
  } catch (err) {
    console.error(err);
    alert('Failed to place order');
  }
};
</script>

<template>
  <div class="max-w-7xl mx-auto p-6">
    <h1 class="text-4xl font-bold mb-8 text-center">🍽️ All Restaurants</h1>

    <div v-if="restaurantsList.length">
      <div
        v-for="res in restaurantsList"
        :key="res.id"
        class="mb-10 border rounded-2xl shadow-md p-6 bg-white"
      >
        <h2 class="text-2xl font-semibold mb-4 text-blue-700">
          {{ res.name || 'Unnamed Restaurant' }}
        </h2>

        <div v-if="res.tables && res.tables.length">
          <div
            v-for="table in res.tables"
            :key="table.id"
            v-show="table.status === 'active'"
            class="mb-6"
          >
            <h3 class="text-lg font-bold mb-2">
              🪑 Table: {{ table.name || 'Unnamed Table' }}
            </h3>

            <div v-if="table.menus && table.menus.length">
              <div
                class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4"
              >
                <div
                  v-for="menu in table.menus"
                  :key="menu.id"
                  v-show="menu.status === 'active'"
                  class="border rounded-lg p-4 bg-gray-50 hover:shadow-lg transition"
                >
                  <img
                    v-if="menu.image"
                    :src="menu.image"
                    alt="Menu Image"
                    class="w-full h-40 object-cover rounded mb-3"
                  />

                  <h4 class="font-semibold text-lg">
                    {{ menu.name || 'Unnamed Menu' }}
                  </h4>
                  <p class="text-gray-600 text-sm">
                    {{ menu.description || 'No description available' }}
                  </p>
                  <p class="text-blue-600 font-bold mt-2">
                    $ {{ menu.price || '0.00' }}
                  </p>

                  <!-- 🛒 Add Purchase Section -->
                  <div class="mt-3 flex items-center gap-2">
                    <input
                      v-model="quantity[menu.id]"
                      type="number"
                      min="1"
                      class="w-16 border rounded p-1 text-center"
                      placeholder="Qty"
                    />
                    <button
                          @click="purchaseMenu(menu.id, table.id)"
                           class="mt-3 w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition"
                          >
                             🛒 Purchase
                         </button>

                  </div>
                </div>
              </div>
            </div>

            <p v-else class="text-gray-500 italic mt-2">
              No active menus for this table.
            </p>
          </div>
        </div>

        <p v-else class="text-gray-500 italic">No tables available.</p>
      </div>
    </div>

    <p v-else class="text-center text-gray-500 text-lg">
      No restaurants found.
    </p>
  </div>
</template>
