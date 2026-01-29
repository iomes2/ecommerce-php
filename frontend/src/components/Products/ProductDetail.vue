<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <Header />

    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center min-h-screen">
      <div class="text-center">
        <div
          class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"
        ></div>
        <p class="mt-4 text-gray-600">Carregando produto...</p>
      </div>
    </div>

    <!-- Error State -->
    <div
      v-else-if="error"
      class="flex items-center justify-center min-h-screen"
    >
      <div class="text-center">
        <div class="text-red-600 mb-4">
          <svg
            class="mx-auto h-12 w-12"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">
          Produto não encontrado
        </h3>
        <p class="text-gray-600 mb-4">{{ error }}</p>
        <button
          @click="goBack"
          class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium cursor-pointer"
        >
          Voltar
        </button>
      </div>
    </div>

    <!-- Product Content -->
    <div
      v-else-if="product"
      class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
    >
      <!-- Breadcrumb -->
      <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <a
              href="/"
              class="text-gray-700 hover:text-blue-600 inline-flex items-center cursor-pointer transition-colors"
            >
              <svg
                class="w-5 h-5 mr-2.5"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"
                />
              </svg>
              Início
            </a>
          </li>
          <li>
            <div class="flex items-center">
              <svg
                class="w-6 h-6 text-gray-400"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                  clip-rule="evenodd"
                ></path>
              </svg>
              <a
                @click="goToCategory"
                class="text-gray-700 hover:text-blue-600 ml-1 md:ml-2 cursor-pointer transition-colors"
              >
                {{ product.category?.name || "Produto" }}
              </a>
            </div>
          </li>
          <li aria-current="page">
            <div class="flex items-center">
              <svg
                class="w-6 h-6 text-gray-400"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                  clip-rule="evenodd"
                ></path>
              </svg>
              <span class="text-gray-500 ml-1 md:ml-2 font-medium">{{
                product.name
              }}</span>
            </div>
          </li>
        </ol>
      </nav>

      <!-- Main Product Section -->
      <div class="lg:grid lg:grid-cols-2 lg:gap-x-8 lg:items-start">
        <!-- Image Gallery -->
        <div class="flex flex-row gap-4">
          <!-- Image Thumbnails - Vertical Column on Left -->
          <div
            v-if="product.images && product.images.length > 1"
            class="flex flex-col gap-3 w-20"
          >
            <button
              v-for="(image, index) in product.images.slice(0, 5)"
              :key="index"
              @click="selectedImageIndex = index"
              :class="[
                'relative flex h-20 w-20 cursor-pointer items-center justify-center rounded-lg bg-white overflow-hidden transition-all duration-200',
                selectedImageIndex === index
                  ? 'ring-2 ring-purple-600 shadow-lg'
                  : 'ring-1 ring-gray-300 hover:ring-2 hover:ring-purple-400',
              ]"
            >
              <img
                :src="getImageUrl(image)"
                :alt="`${product.name} - Imagem ${index + 1}`"
                class="h-full w-full object-contain p-1"
              />
            </button>

            <!-- Indicator for more images -->
            <div
              v-if="product.images.length > 5"
              class="h-20 w-20 flex items-center justify-center bg-gray-100 rounded-lg ring-1 ring-gray-300"
            >
              <span class="text-xs text-gray-600 font-semibold">
                +{{ product.images.length - 5 }}
              </span>
            </div>
          </div>

          <!-- Main Image -->
          <div class="flex-1">
            <div class="aspect-w-1 aspect-h-1 rounded-lg overflow-hidden">
              <img
                v-if="product.images && product.images.length > 0"
                :src="getImageUrl(product.images[selectedImageIndex])"
                :alt="product.name"
                class="w-full h-96 object-contain object-center sm:rounded-lg p-6"
                @error="handleImageError"
              />
              <div
                v-else
                class="w-full h-96 bg-gray-200 flex items-center justify-center rounded-lg"
              >
                <svg
                  class="h-24 w-24 text-gray-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                  />
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- Product Info -->
        <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0">
          <!-- Category Badge -->
          <div class="mb-4">
            <span
              v-if="product.category"
              class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800"
            >
              {{ product.category.name }}
            </span>
          </div>

          <!-- Product Name -->
          <h1
            class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl"
          >
            {{ product.name }}
          </h1>

          <!-- Product SKU -->
          <p class="text-sm text-gray-500 mt-2">SKU: {{ product.sku }}</p>

          <!-- Price -->
          <div class="mt-6">
            <p class="text-3xl font-bold text-green-600">
              R$ {{ parseFloat(product.price).toFixed(2) }}
            </p>
          </div>

          <!-- Stock Status -->
          <div class="mt-4">
            <div class="flex items-center">
              <div
                :class="[
                  'w-3 h-3 rounded-full mr-2',
                  product.stock_quantity > 10
                    ? 'bg-green-500'
                    : product.stock_quantity > 0
                    ? 'bg-yellow-500'
                    : 'bg-red-500',
                ]"
              ></div>
              <span
                :class="[
                  'text-sm font-medium',
                  product.stock_quantity > 10
                    ? 'text-green-700'
                    : product.stock_quantity > 0
                    ? 'text-yellow-700'
                    : 'text-red-700',
                ]"
              >
                {{ getStockStatus(product.stock_quantity) }}
              </span>
              <span class="text-sm text-gray-500 ml-2">
                ({{ product.stock_quantity }} unidades disponíveis)
              </span>
            </div>
          </div>

          <!-- Quantity Selector and Add to Cart -->
          <div class="mt-8">
            <div class="flex items-center space-x-4">
              <!-- Quantity Selector -->
              <div class="flex items-center">
                <label
                  for="quantity"
                  class="text-sm font-medium text-gray-700 mr-2"
                >
                  Quantidade:
                </label>
                <div
                  class="flex items-center border border-gray-300 rounded-md"
                >
                  <button
                    @click="decreaseQuantity"
                    :disabled="quantity <= 1"
                    class="p-2 text-gray-600 hover:text-gray-800 disabled:text-gray-400 disabled:cursor-not-allowed cursor-pointer"
                  >
                    <svg
                      class="w-4 h-4"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M20 12H4"
                      />
                    </svg>
                  </button>
                  <input
                    id="quantity"
                    v-model.number="quantity"
                    type="number"
                    min="1"
                    :max="product.stock_quantity"
                    class="w-16 text-center border-none focus:ring-0 focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                  />
                  <button
                    @click="increaseQuantity"
                    :disabled="quantity >= product.stock_quantity"
                    class="p-2 text-gray-600 hover:text-gray-800 disabled:text-gray-400 cursor-pointer"
                  >
                    <svg
                      class="w-4 h-4"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                      />
                    </svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex space-x-4">
              <button
                @click="addToCart"
                :disabled="product.stock_quantity === 0 || addingToCart"
                class="flex-1 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white py-3 px-8 rounded-md text-lg font-medium transition-colors duration-200 flex items-center justify-center cursor-pointer"
              >
                <svg
                  v-if="addingToCart"
                  class="animate-spin -ml-1 mr-3 h-5 w-5 text-white"
                  fill="none"
                  viewBox="0 0 24 24"
                >
                  <circle
                    class="opacity-25"
                    cx="12"
                    cy="12"
                    r="10"
                    stroke="currentColor"
                    stroke-width="4"
                  ></circle>
                  <path
                    class="opacity-75"
                    fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                  ></path>
                </svg>
                {{
                  addingToCart
                    ? "Adicionando..."
                    : product.stock_quantity === 0
                    ? "Sem Estoque"
                    : "Adicionar ao Carrinho"
                }}
              </button>
            </div>

            <!-- Success Message -->
            <div
              v-if="showSuccessMessage"
              class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md"
            >
              ✅ Produto adicionado ao carrinho com sucesso!
            </div>
          </div>
        </div>
      </div>

      <!-- Product Description Section -->
      <div class="mt-8">
        <div class="bg-white rounded-lg shadow-md p-6">
          <h2 class="text-2xl font-bold text-gray-900 mb-6">
            Descrição do Produto
          </h2>
          <div class="prose max-w-none text-gray-700">
            <p class="whitespace-pre-wrap text-base leading-relaxed">
              {{ product.description }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import Header from "../Header/Header.vue";
import { useAuth } from "../../composables/useAuth";
import { useCart } from "../../composables/useCart";

// Route and Router
const route = useRoute();
const router = useRouter();
const { isAuthenticated } = useAuth();
const { addToCart: addProductToCart } = useCart();

// Types
interface Product {
  id: number;
  name: string;
  description: string;
  price: string;
  image_url?: string;
  images?: string[];
  stock_quantity: number;
  sku: string;
  category?: {
    id: number;
    name: string;
  };
}

// State
const product = ref<Product | null>(null);
const loading = ref(false);
const error = ref("");
const quantity = ref(1);
const addingToCart = ref(false);
const showSuccessMessage = ref(false);
const selectedImageIndex = ref(0);

// Methods
const fetchProduct = async () => {
  loading.value = true;
  error.value = "";

  try {
    const productId = route.params.id;
    const response = await fetch(
      `http://localhost:8000/api/products/${productId}`,
      {
        headers: {
          Accept: "application/json",
        },
      }
    );

    const data = await response.json();

    if (data.success) {
      product.value = data.data;
    } else {
      error.value = data.message || "Produto não encontrado";
    }
  } catch (err) {
    error.value = "Erro de conexão. Verifique sua internet e tente novamente.";
    console.error("Error fetching product:", err);
  } finally {
    loading.value = false;
  }
};

const getImageUrl = (url?: string) => {
  if (!url) return "";

  if (url.startsWith("/storage/")) {
    return `http://localhost:8000${url}`;
  }

  return url;
};

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement;
  img.style.display = "none";
};

const getStockStatus = (stock: number) => {
  if (stock === 0) return "Fora de estoque";
  if (stock <= 10) return "Estoque baixo";
  return "Em estoque";
};

const increaseQuantity = () => {
  if (product.value && quantity.value < product.value.stock_quantity) {
    quantity.value++;
  }
};

const decreaseQuantity = () => {
  if (quantity.value > 1) {
    quantity.value--;
  }
};

const addToCart = async () => {
  if (!product.value) return;

  // Verificar se está logado
  if (!isAuthenticated.value) {
    alert("Você precisa estar logado para adicionar produtos ao carrinho");
    router.push("/login");
    return;
  }

  addingToCart.value = true;

  try {
    const result = await addProductToCart(product.value.id, quantity.value);

    if (result.success) {
      showSuccessMessage.value = true;
      setTimeout(() => {
        showSuccessMessage.value = false;
      }, 3000);
    } else {
      alert(result.message || "Erro ao adicionar produto ao carrinho");
    }
  } catch (error) {
    console.error("Error adding to cart:", error);
    alert("Erro ao adicionar produto ao carrinho");
  } finally {
    addingToCart.value = false;
  }
};

const goBack = () => {
  router.push("/");
};

const goToCategory = () => {
  if (product.value?.category?.id) {
    // Redireciona para home com query parameter da categoria
    router.push({
      path: "/",
      query: { categoria: product.value.category.id.toString() },
    });
  } else {
    router.push("/");
  }
};

// Lifecycle
onMounted(() => {
  fetchProduct();
});
</script>
