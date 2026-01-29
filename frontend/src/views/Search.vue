<template>
  <div>
    <Header />
    <main class="min-h-screen bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Search Header -->
        <div class="mb-8">
          <h1 class="text-3xl font-bold text-gray-900 mb-2">
            Resultados da busca
          </h1>
          <p class="text-gray-600">
            <span v-if="searchQuery">
              Buscando por: <strong>"{{ searchQuery }}"</strong>
            </span>
            <span class="ml-4 text-sm">
              {{ filteredProducts.length }} produto{{
                filteredProducts.length !== 1 ? "s" : ""
              }}
              encontrado{{ filteredProducts.length !== 1 ? "s" : "" }}
            </span>
          </p>
        </div>

        <!-- Search Bar -->
        <div class="mb-8">
          <div class="relative max-w-2xl">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Buscar produtos..."
              class="w-full pl-4 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              @input="performSearch"
            />
            <button
              class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 text-gray-400 hover:text-gray-600"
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
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
            </button>
          </div>
        </div>

        <!-- Filters -->
        <div class="mb-8 flex flex-wrap items-center justify-between">
          <div class="flex items-center space-x-4 mb-4 md:mb-0">
            <select
              v-model="selectedCategory"
              @change="performSearch"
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

            <select
              v-model="sortBy"
              @change="performSearch"
              class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Ordenar por</option>
              <option value="price_asc">Menor preço</option>
              <option value="price_desc">Maior preço</option>
              <option value="name_asc">Nome (A-Z)</option>
              <option value="name_desc">Nome (Z-A)</option>
            </select>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-12">
          <div
            class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"
          ></div>
          <p class="mt-4 text-gray-600">Buscando produtos...</p>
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
            Erro ao buscar produtos
          </h3>
          <p class="text-gray-600 mb-4">{{ error }}</p>
          <button
            @click="performSearch"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium"
          >
            Tentar Novamente
          </button>
        </div>

        <!-- Empty State -->
        <div
          v-else-if="filteredProducts.length === 0"
          class="text-center py-12"
        >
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
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
          <h3 class="mt-4 text-lg font-medium text-gray-900">
            Nenhum produto encontrado
          </h3>
          <p class="mt-2 text-gray-600">
            Tente buscar com outros termos ou navegue por nossas categorias.
          </p>
          <router-link
            to="/"
            class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md text-sm font-medium"
          >
            Ver todos os produtos
          </router-link>
        </div>

        <!-- Products Grid -->
        <div
          v-else
          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
        >
          <div
            v-for="product in filteredProducts"
            :key="product.id"
            class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden group"
          >
            <div class="relative overflow-hidden aspect-square">
              <img
                :src="product.image_url"
                :alt="product.name"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                @error="handleImageError"
              />
              <div
                v-if="product.stock === 0"
                class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center"
              >
                <span class="text-white font-semibold text-lg">Esgotado</span>
              </div>
            </div>

            <div class="p-4">
              <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                {{ product.name }}
              </h3>
              <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                {{ product.description }}
              </p>

              <div class="flex items-center justify-between mb-3">
                <span class="text-2xl font-bold text-blue-600">
                  R$ {{ formatPrice(product.price) }}
                </span>
                <span v-if="product.stock > 0" class="text-sm text-gray-500">
                  Estoque: {{ product.stock }}
                </span>
              </div>

              <div class="flex gap-2">
                <router-link
                  :to="`/produto/${product.id}`"
                  class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-md text-sm font-medium transition-colors"
                >
                  Ver Detalhes
                </router-link>
                <button
                  @click="addToCart(product)"
                  :disabled="product.stock === 0"
                  class="flex-1 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white px-4 py-2 rounded-md text-sm font-medium transition-colors"
                >
                  {{ product.stock === 0 ? "Esgotado" : "Adicionar" }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import Header from "../components/Header/Header.vue";
import { useCart } from "../composables/useCart";

const route = useRoute();
const router = useRouter();
const { addToCart: addToCartComposable, fetchCart } = useCart();

// State
const searchQuery = ref("");
const selectedCategory = ref("");
const sortBy = ref("");
const products = ref<any[]>([]);
const filteredProducts = ref<any[]>([]);
const categories = ref<any[]>([]);
const loading = ref(false);
const error = ref("");

// Get search query and category from URL
onMounted(async () => {
  searchQuery.value = (route.query.q as string) || "";
  selectedCategory.value = (route.query.category as string) || "";
  await fetchCategories();
  await performSearch();
});

// Watch for URL changes
watch(
  () => [route.query.q, route.query.category],
  ([newQuery, newCategory]) => {
    searchQuery.value = (newQuery as string) || "";
    selectedCategory.value = (newCategory as string) || "";
    performSearch();
  }
);

// Fetch categories
const fetchCategories = async () => {
  try {
    const response = await fetch("http://localhost:8000/api/categories");
    const data = await response.json();
    categories.value = data.data || data;
  } catch (err) {
    console.error("Error fetching categories:", err);
  }
};

// Perform search
const performSearch = async () => {
  loading.value = true;
  error.value = "";

  try {
    const params = new URLSearchParams();

    if (searchQuery.value.trim()) {
      params.append("search", searchQuery.value.trim());
    }

    if (selectedCategory.value) {
      params.append("category_id", selectedCategory.value);
    }

    const url = `http://localhost:8000/api/products${
      params.toString() ? "?" + params.toString() : ""
    }`;
    const response = await fetch(url);
    const data = await response.json();

    products.value = data.data || data;
    applySort();

    // Update URL with search query
    if (searchQuery.value.trim()) {
      router.push({
        path: "/busca",
        query: { q: searchQuery.value.trim() },
      });
    }
  } catch (err: any) {
    console.error("Error searching products:", err);
    error.value = "Não foi possível buscar os produtos. Tente novamente.";
    filteredProducts.value = [];
  } finally {
    loading.value = false;
  }
};

// Apply sorting
const applySort = () => {
  let sorted = [...products.value];

  switch (sortBy.value) {
    case "price_asc":
      sorted.sort((a, b) => parseFloat(a.price) - parseFloat(b.price));
      break;
    case "price_desc":
      sorted.sort((a, b) => parseFloat(b.price) - parseFloat(a.price));
      break;
    case "name_asc":
      sorted.sort((a, b) => a.name.localeCompare(b.name));
      break;
    case "name_desc":
      sorted.sort((a, b) => b.name.localeCompare(a.name));
      break;
  }

  filteredProducts.value = sorted;
};

// Add to cart
const addToCart = async (product: any) => {
  try {
    const result = await addToCartComposable(product.id, 1);
    if (result.success) {
      await fetchCart();
      alert("Produto adicionado ao carrinho!");
    } else {
      alert(result.message || "Erro ao adicionar produto ao carrinho.");
    }
  } catch (error: any) {
    console.error("Error adding to cart:", error);
    alert("Erro ao adicionar produto ao carrinho.");
  }
};

// Format price
const formatPrice = (price: string | number) => {
  return parseFloat(price.toString()).toFixed(2);
};

// Handle image error
const handleImageError = (event: Event) => {
  const target = event.target as HTMLImageElement;
  target.src = "https://via.placeholder.com/400x400?text=Sem+Imagem";
};
</script>
