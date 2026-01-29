<template>
  <Teleport to="body">
    <!-- Overlay - Backdrop com blur moderno -->
    <Transition name="fade">
      <div
        v-if="isOpen"
        class="fixed inset-0 z-40 bg-gradient-to-br from-black/20 via-black/30 to-black/20"
        @click="closeCart"
        style="backdrop-filter: blur(4px)"
      ></div>
    </Transition>

    <!-- Cart Drawer - Painel lateral premium -->
    <Transition name="slide">
      <div
        v-if="isOpen"
        class="fixed right-0 top-0 h-full w-full sm:w-[420px] bg-white shadow-2xl z-50 flex flex-col"
      >
        <!-- Header Clean e Moderno -->
        <div
          class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6 shadow-md"
        >
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-2xl font-bold">Seu Carrinho</h2>
              <p class="text-blue-100 text-sm mt-1">
                {{ cartCount }} {{ cartCount === 1 ? "item" : "itens" }}
              </p>
            </div>
            <button
              @click="closeCart"
              class="p-2 hover:bg-white/20 rounded-full transition-all duration-200 transform hover:scale-110 cursor-pointer"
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

        <!-- Cart Items com scrollbar customizada -->
        <div class="flex-1 overflow-y-auto p-6 custom-scrollbar">
          <!-- Loading State -->
          <div v-if="isLoading" class="flex justify-center items-center h-32">
            <div class="relative">
              <div
                class="animate-spin rounded-full h-12 w-12 border-4 border-blue-200 border-t-blue-600"
              ></div>
              <div class="absolute inset-0 flex items-center justify-center">
                <div
                  class="w-6 h-6 bg-blue-600 rounded-full animate-pulse"
                ></div>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else-if="cartItems.length === 0" class="text-center py-16">
            <div class="relative inline-block">
              <div
                class="absolute inset-0 bg-blue-100 rounded-full animate-ping opacity-25"
              ></div>
              <div
                class="relative bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-full shadow-lg"
              >
                <svg
                  class="w-16 h-16 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M16 11V7a4 4 0 0 0-8 0v4M5 9h14l1 12H4L5 9z"
                  />
                </svg>
              </div>
            </div>
            <p class="text-gray-600 text-lg font-medium mt-6">
              Seu carrinho está vazio
            </p>
            <p class="text-gray-400 text-sm mt-2">
              Adicione produtos incríveis!
            </p>
            <button
              @click="closeCart"
              class="mt-6 px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-full hover:from-blue-700 hover:to-blue-800 transition-all duration-200 transform hover:scale-105 shadow-lg font-medium cursor-pointer"
            >
              Começar a Comprar
            </button>
          </div>

          <!-- Cart Items -->
          <div v-else class="space-y-4">
            <TransitionGroup name="list" tag="div">
              <div
                v-for="item in cartItems"
                :key="item.id"
                class="group flex gap-4 p-4 bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-blue-200 transform hover:-translate-y-1"
              >
                <!-- Product Image -->
                <div class="relative">
                  <img
                    :src="getImageUrl(item.product.image_url)"
                    :alt="item.product.name"
                    class="w-24 h-24 object-cover rounded-lg bg-gray-100 ring-2 ring-gray-100 group-hover:ring-blue-200 transition-all"
                    @error="handleImageError"
                  />
                  <div
                    class="absolute -top-2 -right-2 bg-blue-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center shadow-lg"
                  >
                    {{ item.quantity }}
                  </div>
                </div>

                <!-- Product Details -->
                <div class="flex-1 min-w-0">
                  <h3
                    class="font-semibold text-gray-800 text-sm leading-tight line-clamp-2 group-hover:text-blue-600 transition-colors"
                  >
                    {{ item.product.name }}
                  </h3>

                  <div class="flex items-baseline gap-2 mt-2">
                    <p class="text-blue-600 font-bold text-lg">
                      R$ {{ formatPrice(item.product.price) }}
                    </p>
                    <span class="text-gray-400 text-xs">por unidade</span>
                  </div>

                  <!-- Quantity Controls -->
                  <div class="flex items-center gap-3 mt-3">
                    <div
                      class="flex items-center gap-2 bg-gray-50 rounded-lg p-1 border border-gray-200"
                    >
                      <button
                        @click="decreaseQuantity(item)"
                        :disabled="item.quantity <= 1"
                        class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-white hover:text-blue-600 transition-all disabled:opacity-30 disabled:cursor-not-allowed disabled:hover:bg-transparent font-bold text-gray-600 cursor-pointer"
                      >
                        −
                      </button>
                      <span
                        class="w-8 text-center font-semibold text-gray-700"
                        >{{ item.quantity }}</span
                      >
                      <button
                        @click="increaseQuantity(item)"
                        :disabled="item.quantity >= item.product.stock_quantity"
                        class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-white hover:text-blue-600 transition-all disabled:opacity-30 disabled:cursor-not-allowed disabled:hover:bg-transparent font-bold text-gray-600 cursor-pointer"
                      >
                        +
                      </button>
                    </div>

                    <button
                      @click="removeItem(item.id)"
                      class="ml-auto p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all cursor-pointer"
                      title="Remover"
                    >
                      <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                        />
                      </svg>
                    </button>
                  </div>

                  <!-- Subtotal -->
                  <div class="mt-2 text-right">
                    <span class="text-xs text-gray-500">Subtotal: </span>
                    <span class="text-sm font-bold text-gray-700">
                      R$ {{ formatPrice(item.product.price * item.quantity) }}
                    </span>
                  </div>
                </div>
              </div>
            </TransitionGroup>
          </div>
        </div>

        <!-- Footer Clean e Compacto -->
        <div
          v-if="cartItems.length > 0"
          class="border-t border-gray-200 bg-white p-4 space-y-3 shadow-lg"
        >
          <!-- Frete Grátis Info -->
          <div
            class="flex items-center justify-center text-xs text-green-600 bg-green-50 px-3 py-2 rounded-lg"
          >
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
              <path
                d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"
              />
              <path
                d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"
              />
            </svg>
            Frete grátis acima de R$ 200
          </div>

          <!-- Total -->
          <div class="bg-blue-50 px-4 py-3 rounded-lg">
            <div class="flex justify-between items-center">
              <span class="text-gray-700 font-medium">Total</span>
              <div class="text-right">
                <div class="text-2xl font-bold text-blue-600">
                  R$ {{ formatPrice(cartTotal) }}
                </div>
                <div class="text-xs text-gray-500">em até 12x sem juros</div>
              </div>
            </div>
          </div>

          <!-- Checkout Button -->
          <button
            @click="checkout"
            class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-all duration-200 font-semibold flex items-center justify-center gap-2 cursor-pointer"
          >
            <span>Finalizar Compra</span>
            <svg
              class="w-5 h-5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 7l5 5m0 0l-5 5m5-5H6"
              />
            </svg>
          </button>

          <!-- Continue Shopping Button -->
          <button
            @click="closeCart"
            class="w-full border border-gray-300 text-gray-700 py-2.5 rounded-lg hover:bg-gray-50 transition-all duration-200 text-sm font-medium cursor-pointer"
          >
            Continuar Comprando
          </button>

          <!-- Trust Badges -->
          <div
            class="flex items-center justify-center gap-4 pt-1 text-xs text-gray-500"
          >
            <div class="flex items-center gap-1">
              <svg
                class="w-3.5 h-3.5 text-green-500"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                  clip-rule="evenodd"
                />
              </svg>
              <span>Compra Segura</span>
            </div>
            <div class="flex items-center gap-1">
              <svg
                class="w-3.5 h-3.5 text-blue-500"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"
                />
                <path
                  d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"
                />
              </svg>
              <span>Entrega Rápida</span>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { watch, onUnmounted } from "vue";
import { useCart } from "../../composables/useCart";
import { useRouter } from "vue-router";

interface Props {
  isOpen: boolean;
}

interface Emits {
  (e: "close"): void;
}

const props = defineProps<Props>();
const emit = defineEmits<Emits>();

const router = useRouter();
const {
  cartItems,
  cartTotal,
  cartCount,
  isLoading,
  fetchCart,
  updateCartItem,
  removeFromCart,
} = useCart();

// Fetch cart when drawer opens
watch(
  () => props.isOpen,
  (newValue) => {
    if (newValue) {
      fetchCart();
      // Prevent body scroll when cart is open
      document.body.style.overflow = "hidden";
    } else {
      // Restore body scroll when cart closes
      document.body.style.overflow = "";
    }
  }
);

// Cleanup on unmount
onUnmounted(() => {
  document.body.style.overflow = "";
});

const closeCart = () => {
  emit("close");
};

const formatPrice = (price: any): string => {
  const numPrice = typeof price === "string" ? parseFloat(price) : price;
  return numPrice.toFixed(2);
};

const getImageUrl = (url?: string) => {
  if (!url) {
    return "https://via.placeholder.com/80?text=Sem+Imagem";
  }

  // Se é uma URL do storage local, adiciona o URL do backend
  if (url.startsWith("/storage/")) {
    return `http://localhost:8000${url}`;
  }

  return url;
};

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement;
  img.src = "https://via.placeholder.com/80?text=Sem+Imagem";
};

const increaseQuantity = async (item: any) => {
  await updateCartItem(item.id, item.quantity + 1);
};

const decreaseQuantity = async (item: any) => {
  if (item.quantity > 1) {
    await updateCartItem(item.id, item.quantity - 1);
  }
};

const removeItem = async (itemId: number) => {
  if (confirm("Deseja remover este item do carrinho?")) {
    await removeFromCart(itemId);
  }
};

const checkout = () => {
  closeCart();
  router.push("/checkout");
};
</script>

<style scoped>
/* Transição suave do overlay com blur */
.fade-enter-active {
  transition: opacity 0.3s ease-out;
}

.fade-leave-active {
  transition: opacity 0.25s ease-in;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.fade-enter-to,
.fade-leave-from {
  opacity: 1;
}

/* Transição suave do drawer com bounce */
.slide-enter-active {
  transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-leave-active {
  transition: transform 0.3s cubic-bezier(0.4, 0, 1, 1);
}

.slide-enter-from,
.slide-leave-to {
  transform: translateX(100%);
}

.slide-enter-to,
.slide-leave-from {
  transform: translateX(0);
}

/* Animações de lista para items do carrinho */
.list-enter-active,
.list-leave-active {
  transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.list-enter-from {
  opacity: 0;
  transform: translateX(30px) scale(0.95);
}

.list-leave-to {
  opacity: 0;
  transform: translateX(-30px) scale(0.95);
}

.list-move {
  transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

/* Scrollbar customizada */
.custom-scrollbar::-webkit-scrollbar {
  width: 8px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #3b82f6, #2563eb);
  border-radius: 10px;
  transition: all 0.3s;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(180deg, #2563eb, #1d4ed8);
  width: 10px;
}

/* Utilitário para truncar texto em múltiplas linhas */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Efeito de brilho ao passar o mouse nos botões */
@keyframes shimmer {
  0% {
    background-position: -200% center;
  }
  100% {
    background-position: 200% center;
  }
}

button:hover {
  position: relative;
}

/* Animação de pulso para badge de quantidade */
@keyframes badge-pulse {
  0%,
  100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
  }
}

/* Efeito de gradiente animado */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

/* Sombra suave nos cards */
.shadow-card {
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
}

.shadow-card:hover {
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1),
    0 4px 6px -2px rgba(0, 0, 0, 0.05);
}
</style>
