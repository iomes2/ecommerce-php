<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-6 ">
          <div class="flex items-center space-x-4 gap-15">

            <h1 class="text-2xl font-bold text-gray-900">
              Painel Administrativo
            </h1>
                        <img
              src="../../assets/logo_horizontal_preta.png"
              alt="Logo"
              class="h-15 w-auto"
            />
          </div>
          <div class="flex items-center space-x-4">
            <span class="text-gray-700">Olá, {{ user?.name }}</span>
            <button
              @click="handleLogout"
              class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium cursor-pointer"
            >
              Sair
            </button>
          </div>
        </div>
      </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Navigation Tabs -->
      <div class="mb-8">
        <nav class="flex space-x-8">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            @click="activeTab = tab.id"
            :class="[
              'py-2 px-1 border-b-2 font-medium text-sm cursor-pointer',
              activeTab === tab.id
                ? 'border-indigo-500 text-indigo-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
            ]"
          >
            {{ tab.name }}
          </button>
        </nav>
      </div>

      <!-- Dashboard Tab -->
      <div v-if="activeTab === 'dashboard'" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div
                    class="w-8 h-8 bg-indigo-500 rounded-md flex items-center justify-center"
                  >
                    <svg
                      class="w-5 h-5 text-white"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"
                      />
                    </svg>
                  </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                  <dl>
                    <dt class="text-sm font-medium text-gray-500 truncate">
                      Total de Produtos
                    </dt>
                    <dd class="text-lg font-medium text-gray-900">
                      {{ dashboardStats?.total_products || 0 }}
                    </dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div
                    class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center"
                  >
                    <svg
                      class="w-5 h-5 text-white"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                      />
                    </svg>
                  </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                  <dl>
                    <dt class="text-sm font-medium text-gray-500 truncate">
                      Produtos Ativos
                    </dt>
                    <dd class="text-lg font-medium text-gray-900">
                      {{ dashboardStats?.active_products || 0 }}
                    </dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div
                    class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center"
                  >
                    <svg
                      class="w-5 h-5 text-white"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                      />
                    </svg>
                  </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                  <dl>
                    <dt class="text-sm font-medium text-gray-500 truncate">
                      Categorias
                    </dt>
                    <dd class="text-lg font-medium text-gray-900">
                      {{ dashboardStats?.total_categories || 0 }}
                    </dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
              <div class="flex items-center">
                <div class="flex-shrink-0">
                  <div
                    class="w-8 h-8 bg-red-500 rounded-md flex items-center justify-center"
                  >
                    <svg
                      class="w-5 h-5 text-white"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                      />
                    </svg>
                  </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                  <dl>
                    <dt class="text-sm font-medium text-gray-500 truncate">
                      Estoque Baixo
                    </dt>
                    <dd class="text-lg font-medium text-gray-900">
                      {{ dashboardStats?.low_stock_products || 0 }}
                    </dd>
                  </dl>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Products Tab -->
      <div v-if="activeTab === 'products'">
        <ProductManager :token="token" />
      </div>

      <!-- Categories Tab -->
      <div v-if="activeTab === 'categories'">
        <CategoryManager :token="token" />
      </div>

      <!-- Orders Tab -->
      <div v-if="activeTab === 'orders'">
        <OrderManager :token="token" />
      </div>

      <!-- Users Tab -->
      <div v-if="activeTab === 'users'">
        <UserManager :token="token" />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";
import ProductManager from "./ProductManager.vue";
import CategoryManager from "./CategoryManager.vue";
import OrderManager from "./OrderManager.vue";
import UserManager from "./UserManager.vue";

// Props
const props = defineProps<{
  user: any;
  token: string;
}>();

// Emits
const emit = defineEmits<{
  logout: [];
}>();

// State
const activeTab = ref("dashboard");
const dashboardStats = ref<any>(null);

const tabs = [
  { id: "dashboard", name: "Dashboard" },
  { id: "products", name: "Produtos" },
  { id: "categories", name: "Categorias" },
  { id: "orders", name: "Pedidos" },
  { id: "users", name: "Usuários" },
];

// Methods
const handleLogout = () => {
  localStorage.removeItem("admin_token");
  localStorage.removeItem("admin_user");
  emit("logout");
};

const fetchDashboardStats = async () => {
  try {
    const response = await fetch("http://localhost:8000/api/admin/dashboard", {
      headers: {
        Authorization: `Bearer ${props.token}`,
        Accept: "application/json",
      },
    });

    const data = await response.json();
    if (data.success) {
      dashboardStats.value = data.data;
    }
  } catch (error) {
    console.error("Error fetching dashboard stats:", error);
  }
};

// Lifecycle
onMounted(() => {
  fetchDashboardStats();
});
</script>
