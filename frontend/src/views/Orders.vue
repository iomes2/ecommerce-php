<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Main Card Container -->
      <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div
          class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 sm:px-8 py-8"
        >
          <h1 class="text-3xl font-bold text-white">Meus Pedidos</h1>
          <p class="mt-2 text-sm text-blue-100">
            Acompanhe o histórico de suas compras
          </p>
        </div>

        <!-- Content Area -->
        <div class="p-6 sm:p-8">
          <!-- Loading State -->
          <div v-if="isLoading" class="flex justify-center items-center py-12">
            <div
              class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"
            ></div>
          </div>

          <!-- Empty State -->
          <div v-else-if="orders.length === 0" class="py-12 text-center">
            <svg
              class="w-24 h-24 mx-auto text-gray-400 mb-4"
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
            <h2 class="text-2xl font-semibold text-gray-900 mb-2">
              Nenhum pedido encontrado
            </h2>
            <p class="text-gray-600 mb-6">
              Você ainda não realizou nenhuma compra
            </p>
            <router-link
              to="/"
              class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium cursor-pointer"
            >
              <svg
                class="w-5 h-5 mr-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                />
              </svg>
              Começar a Comprar
            </router-link>
          </div>

          <!-- Orders List -->
          <div v-else class="space-y-6">
            <div
              v-for="order in orders"
              :key="order.id"
              class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
            >
              <!-- Order Header -->
              <div
                class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200"
              >
                <div class="flex flex-wrap justify-between items-center gap-4">
                  <div>
                    <h3 class="text-lg font-semibold text-gray-900">
                      Pedido #{{ order.id }}
                    </h3>
                    <p class="text-sm text-gray-600">
                      {{ formatDate(order.created_at) }}
                    </p>
                  </div>
                  <div class="flex items-center space-x-4">
                    <span
                      :class="getStatusClass(order.status)"
                      class="px-4 py-2 rounded-full text-sm font-medium"
                    >
                      {{ getStatusText(order.status) }}
                    </span>
                    <span class="text-lg font-bold text-gray-900">
                      R$ {{ formatPrice(order.total) }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- Order Items -->
              <div class="px-6 py-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">
                  Itens do Pedido
                </h4>
                <div class="space-y-3">
                  <div
                    v-for="item in order.items"
                    :key="item.id"
                    class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg"
                  >
                    <img
                      :src="item.product.image_url"
                      :alt="item.product.name"
                      class="w-16 h-16 object-cover rounded"
                      @error="handleImageError"
                    />
                    <div class="flex-1">
                      <h5 class="font-medium text-gray-900">
                        {{ item.product.name }}
                      </h5>
                      <p class="text-sm text-gray-600">
                        Quantidade: {{ item.quantity }} × R$
                        {{ formatPrice(item.price) }}
                      </p>
                    </div>
                    <div class="text-right">
                      <p class="font-semibold text-gray-900">
                        R$ {{ formatPrice(item.quantity * item.price) }}
                      </p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Order Footer -->
              <div
                class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-between items-center"
              >
                <div class="text-sm text-gray-600">
                  <p>
                    <span class="font-medium">Total de itens:</span>
                    {{ getTotalItems(order.items) }}
                  </p>
                </div>
                <button
                  @click="viewOrderDetails(order.id)"
                  class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm cursor-pointer"
                >
                  Ver Detalhes
                </button>
              </div>
            </div>
          </div>

          <!-- Back to Profile -->
          <div class="mt-8 pt-6 border-t border-gray-200">
            <router-link
              to="/meu-perfil"
              class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium cursor-pointer"
            >
              <svg
                class="w-5 h-5 mr-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M10 19l-7-7m0 0l7-7m-7 7h18"
                />
              </svg>
              Voltar para Meu Perfil
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Order Details Modal -->
  <Transition name="modal">
    <div
      v-if="showModal && selectedOrder"
      class="fixed inset-0 z-50 overflow-y-auto"
      @click.self="closeModal"
    >
      <div
        class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0"
      >
        <!-- Background overlay -->
        <div
          class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
          @click="closeModal"
        ></div>

        <!-- Modal panel -->
        <div
          class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full"
        >
          <!-- Header -->
          <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-bold text-white">
                Detalhes do Pedido #{{ selectedOrder.id }}
              </h3>
              <button
                @click="closeModal"
                class="text-white hover:text-gray-200 transition-colors cursor-pointer"
              >
                <svg
                  class="w-6 h-6"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"
                  />
                </svg>
              </button>
            </div>
          </div>

          <!-- Content -->
          <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
            <!-- Order Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
              <!-- Status -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2"
                  >Status</label
                >
                <span
                  :class="getStatusClass(selectedOrder.status)"
                  class="inline-flex px-4 py-2 rounded-full text-sm font-medium"
                >
                  {{ getStatusText(selectedOrder.status) }}
                </span>
              </div>

              <!-- Data -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2"
                  >Data do Pedido</label
                >
                <div class="text-gray-900">
                  {{ formatDate(selectedOrder.created_at) }}
                </div>
              </div>

              <!-- Total -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2"
                  >Valor Total</label
                >
                <div class="text-2xl font-bold text-blue-600">
                  R$ {{ formatPrice(selectedOrder.total) }}
                </div>
              </div>

              <!-- Quantidade de Itens -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2"
                  >Total de Itens</label
                >
                <div class="text-gray-900 text-lg">
                  {{ getTotalItems(selectedOrder.items) }}
                  {{
                    getTotalItems(selectedOrder.items) === 1 ? "item" : "itens"
                  }}
                </div>
              </div>
            </div>

            <!-- Items List -->
            <div class="border-t border-gray-200 pt-6">
              <h4 class="text-lg font-semibold text-gray-900 mb-4">
                Itens do Pedido
              </h4>
              <div class="space-y-4">
                <div
                  v-for="item in selectedOrder.items"
                  :key="item.id"
                  class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors"
                >
                  <img
                    :src="item.product.image_url"
                    :alt="item.product.name"
                    class="w-20 h-20 object-cover rounded-lg"
                    @error="handleImageError"
                  />
                  <div class="flex-1 min-w-0">
                    <h5 class="font-semibold text-gray-900 truncate">
                      {{ item.product.name }}
                    </h5>
                    <div
                      class="mt-1 flex items-center space-x-2 text-sm text-gray-600"
                    >
                      <span>Quantidade: {{ item.quantity }}</span>
                      <span>•</span>
                      <span>R$ {{ formatPrice(item.price) }} cada</span>
                    </div>
                  </div>
                  <div class="text-right flex-shrink-0">
                    <p class="font-bold text-gray-900 text-lg">
                      R$ {{ formatPrice(item.quantity * item.price) }}
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Summary -->
            <div class="border-t border-gray-200 mt-6 pt-6">
              <div class="flex justify-between items-center text-lg">
                <span class="font-semibold text-gray-900"
                  >Total do Pedido:</span
                >
                <span class="font-bold text-2xl text-blue-600">
                  R$ {{ formatPrice(selectedOrder.total) }}
                </span>
              </div>
            </div>
          </div>

          <!-- Footer -->
          <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
            <button
              @click="closeModal"
              class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium cursor-pointer"
            >
              Fechar
            </button>
          </div>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";
import api from "@/utils/api";

interface Product {
  id: number;
  name: string;
  image_url: string;
}

interface OrderItem {
  id: number;
  quantity: number;
  price: number;
  product: Product;
}

interface Order {
  id: number;
  status: string;
  total: number;
  created_at: string;
  items: OrderItem[];
}

const orders = ref<Order[]>([]);
const isLoading = ref(true);
const showModal = ref(false);
const selectedOrder = ref<Order | null>(null);

// Helper function to normalize order data
const normalizeOrder = (order: any): Order => {
  const items = order.items || order.order_items || [];

  return {
    id: order.id,
    status: order.status,
    total: parseFloat(order.total || order.total_amount || 0),
    created_at: order.created_at,
    items: items.map((item: any) => {
      let imageUrl = item.product?.image_url || item.product?.image;

      // If image URL is relative, prepend backend URL
      if (imageUrl && !imageUrl.startsWith("http")) {
        imageUrl = `http://localhost:8000${
          imageUrl.startsWith("/") ? "" : "/"
        }${imageUrl}`;
      }

      return {
        id: item.id,
        quantity: parseInt(item.quantity),
        price: parseFloat(item.price),
        product: {
          id: item.product?.id,
          name: item.product?.name,
          image_url: imageUrl,
        },
      };
    }),
  };
};

const fetchOrders = async () => {
  isLoading.value = true;
  try {
    const response = await api.get("/orders");
    console.log("Orders response:", response);

    let rawOrders: any[] = [];

    // Handle different response formats
    if (response.data) {
      // If response has success and data (Laravel format)
      if (response.data.success && response.data.data) {
        rawOrders = response.data.data;
      }
      // If response has a nested data property
      else if (response.data.data && Array.isArray(response.data.data)) {
        rawOrders = response.data.data;
      }
      // If response.data is the array directly
      else if (Array.isArray(response.data)) {
        rawOrders = response.data;
      } else {
        console.warn("Unexpected response format:", response.data);
      }
    }

    // Normalize all orders
    orders.value = rawOrders.map(normalizeOrder);
    console.log("Normalized orders:", orders.value);
  } catch (error: any) {
    console.error("Erro ao buscar pedidos:", error);
    console.error("Error details:", error.response?.data);
    orders.value = [];
  } finally {
    isLoading.value = false;
  }
};

const formatPrice = (price: number | string) => {
  const numPrice = typeof price === "string" ? parseFloat(price) : price;
  return numPrice.toFixed(2).replace(".", ",");
};

const formatDate = (dateString: string) => {
  const date = new Date(dateString);
  return date.toLocaleDateString("pt-BR", {
    year: "numeric",
    month: "long",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
};

const getStatusText = (status: string) => {
  const statusMap: Record<string, string> = {
    pending: "Pendente",
    processing: "Em Processamento",
    shipped: "Enviado",
    delivered: "Entregue",
    cancelled: "Cancelado",
  };
  return statusMap[status] || status;
};

const getStatusClass = (status: string) => {
  const classMap: Record<string, string> = {
    pending: "bg-yellow-100 text-yellow-800",
    processing: "bg-blue-100 text-blue-800",
    shipped: "bg-purple-100 text-purple-800",
    delivered: "bg-green-100 text-green-800",
    cancelled: "bg-red-100 text-red-800",
  };
  return classMap[status] || "bg-gray-100 text-gray-800";
};

const getTotalItems = (items: OrderItem[]) => {
  return items.reduce((sum, item) => sum + item.quantity, 0);
};

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement;
  // Prevent infinite loop by checking if already set to fallback
  if (img.dataset.fallback === "true") return;

  img.dataset.fallback = "true";

  // Use a simple SVG placeholder instead of external service
  img.src =
    'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150"><rect fill="%23e5e7eb" width="150" height="150"/><text x="50%25" y="50%25" dominant-baseline="middle" text-anchor="middle" fill="%239ca3af" font-family="Arial" font-size="14">Sem Imagem</text></svg>';
};

const viewOrderDetails = (orderId: number) => {
  const order = orders.value.find((o) => o.id === orderId);
  if (order) {
    selectedOrder.value = order;
    showModal.value = true;
  }
};

const closeModal = () => {
  showModal.value = false;
  setTimeout(() => {
    selectedOrder.value = null;
  }, 300); // Wait for transition to complete
};

onMounted(() => {
  fetchOrders();
});
</script>

<style scoped>
/* Modal transition */
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-active .inline-block,
.modal-leave-active .inline-block {
  transition: transform 0.3s ease;
}

.modal-enter-from .inline-block,
.modal-leave-to .inline-block {
  transform: scale(0.95);
}
</style>
