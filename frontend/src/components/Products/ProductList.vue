<template>
  <section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-8">
      <!-- Header Section -->
      <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Nossos Produtos</h2>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
          Descubra nossa seleção de produtos de alta qualidade
        </p>
      </div>

      <!-- Filters -->
      <div class="mb-8 flex flex-wrap items-center justify-between">
        <div class="flex items-center space-x-4 mb-4 md:mb-0">
          <select
            v-model="selectedCategory"
            @change="filterProducts"
            class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Todas as Categorias</option>
            <option
              v-for="category in categories"
              :key="category.id"
              :value="category.id"
            >
              {{ category.name }}
            </option>
          </select>
        </div>

        <div class="flex items-center space-x-2">
          <span class="text-sm text-gray-600">
            {{ filteredProducts.length }} produto{{
              filteredProducts.length !== 1 ? "s" : ""
            }}
            encontrado{{ filteredProducts.length !== 1 ? "s" : "" }}
          </span>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12">
        <div
          class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"
        ></div>
        <p class="mt-4 text-gray-600">Carregando produtos...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-12">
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
          Erro ao carregar produtos
        </h3>
        <p class="text-gray-600 mb-4">{{ error }}</p>
        <button
          @click="fetchProducts"
          class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium"
        >
          Tentar Novamente
        </button>
      </div>

      <!-- Empty State -->
      <div v-else-if="filteredProducts.length === 0" class="text-center py-12">
        <svg
          class="mx-auto h-12 w-12 text-gray-400"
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
        <h3 class="mt-4 text-lg font-medium text-gray-900">
          Nenhum produto encontrado
        </h3>
        <p class="mt-2 text-gray-600">
          {{
            selectedCategory
              ? "Nenhum produto encontrado nesta categoria."
              : "Nenhum produto disponível no momento."
          }}
        </p>
      </div>

      <!-- Products Grid -->
      <div
        v-else
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5"
      >
        <div
          v-for="product in filteredProducts"
          :key="product.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 cursor-pointer"
          @click="goToProduct(product.id)"
        >
          <!-- Product Image -->
          <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-white">
            <img
              v-if="product.images && product.images.length > 0"
              :src="getImageUrl(product.images[0])"
              :alt="product.name"
              class="h-48 w-full object-contain object-center hover:opacity-75 transition-opacity p-4"
              @error="handleImageError"
            />
            <div
              v-else
              class="h-48 w-full bg-white flex items-center justify-center"
            >
              <svg
                class="h-10 w-10 text-gray-400"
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

          <!-- Product Info -->
          <div class="p-4">
            <!-- Product Name -->
            <h3
              class="text-sm font-medium text-gray-900 mb-2 line-clamp-2 min-h-[2.5rem]"
            >
              {{ product.name }}
            </h3>

            <!-- Description -->
            <p
              v-if="product.description"
              class="text-xs text-gray-500 mb-3 line-clamp-1"
            >
              {{ product.description }}
            </p>

            <!-- Price Section -->
            <div class="mb-4">
              <p class="text-2xl font-bold text-blue-600">
                R$ {{ parseFloat(product.price).toFixed(2).replace(".", ",") }}
              </p>
            </div>

            <!-- Single Action Button -->
            <button
              @click.stop="goToProduct(product.id)"
              :disabled="product.stock_quantity === 0"
              class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white py-2.5 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center justify-center gap-2"
            >
              {{
                product.stock_quantity === 0 ? "SEM ESTOQUE" : "Ver Detalhes"
              }}
              <svg
                v-if="product.stock_quantity > 0"
                class="w-4 h-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 5l7 7-7 7"
                />
              </svg>
            </button>

            <!-- Stock Info -->
            <p
              v-if="product.stock_quantity > 0 && product.stock_quantity <= 10"
              class="text-xs text-orange-600 text-center mt-2 font-medium"
            >
              Apenas {{ product.stock_quantity }} em estoque
            </p>
            <p
              v-else-if="product.stock_quantity > 10"
              class="text-xs text-green-600 text-center mt-2"
            >
              Em estoque
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from "vue";
import { useRouter, useRoute } from "vue-router";

// Router
const router = useRouter();
const route = useRoute();

// Types
interface Product {
  id: number;
  name: string;
  description: string;
  price: string;
  images?: string[];
  stock_quantity: number;
  category?: {
    id: number;
    name: string;
  };
}

interface Category {
  id: number;
  name: string;
}

// State
const products = ref<Product[]>([]);
const categories = ref<Category[]>([]);
const loading = ref(false);
const error = ref("");
const selectedCategory = ref("");

// Computed
const filteredProducts = computed(() => {
  if (!selectedCategory.value) {
    return products.value;
  }
  return products.value.filter(
    (product) => product.category?.id === parseInt(selectedCategory.value)
  );
});

// Methods
const fetchProducts = async () => {
  loading.value = true;
  error.value = "";

  try {
    const response = await fetch("http://localhost:8000/api/products", {
      headers: {
        Accept: "application/json",
      },
    });

    const data = await response.json();

    if (data.success) {
      products.value = data.data || [];
      // Debug: Log dos produtos com imagens
      console.log("=== DEBUG PRODUTOS ===");
      console.log("Produtos carregados:", products.value);
      console.log("Total de produtos:", products.value.length);

      products.value.forEach((product, index) => {
        console.log(`\n--- Produto ${index + 1}: ${product.name} ---`);
        console.log("  ID:", product.id);
        console.log("  Images:", product.images);
        console.log("  Images type:", typeof product.images);
        console.log("  Images is Array:", Array.isArray(product.images));
        console.log("  Images length:", product.images?.length);

        if (product.images && product.images.length > 0) {
          console.log("  Primeira imagem:", product.images[0]);
          console.log("  URL completa:", getImageUrl(product.images[0]));
        } else {
          console.log("  ⚠️ SEM IMAGENS");
        }
      });
      console.log("=== FIM DEBUG ===\n");
    } else {
      error.value = data.message || "Erro ao carregar produtos";
    }
  } catch (err) {
    error.value = "Erro de conexão. Verifique sua internet e tente novamente.";
    console.error("Error fetching products:", err);
  } finally {
    loading.value = false;
  }
};

const fetchCategories = async () => {
  try {
    const response = await fetch("http://localhost:8000/api/categories", {
      headers: {
        Accept: "application/json",
      },
    });

    const data = await response.json();

    if (data.success) {
      categories.value = data.data || [];
    }
  } catch (err) {
    console.error("Error fetching categories:", err);
  }
};

const filterProducts = () => {
  // Filter logic is handled by computed property
  console.log("Filtering by category:", selectedCategory.value);
};

const goToProduct = (productId: number) => {
  router.push(`/produto/${productId}`);
};

const handleImageError = (event: Event) => {
  // Log error details
  const img = event.target as HTMLImageElement;
  console.error("Erro ao carregar imagem:", img.src);
  console.error("  -> Elemento:", img);

  // Hide broken image
  img.style.display = "none";
};

const getImageUrl = (url?: string) => {
  console.log("getImageUrl chamado com:", url);

  if (!url) {
    console.log("  -> URL vazia, retornando string vazia");
    return "";
  }

  // If it's a local storage URL, prepend the backend URL
  if (url.startsWith("/storage/")) {
    const fullUrl = `http://localhost:8000${url}`;
    console.log("  -> URL completa:", fullUrl);
    return fullUrl;
  }

  console.log("  -> Retornando URL original:", url);
  return url;
};

// Lifecycle
onMounted(() => {
  fetchProducts();
  fetchCategories();

  // Verifica se há categoria na query string
  const categoryFromUrl = route.query.categoria as string;
  if (categoryFromUrl) {
    selectedCategory.value = categoryFromUrl;
  }
});
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
