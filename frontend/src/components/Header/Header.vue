<template>
  <header class="bg-white shadow-md sticky top-0 z-30">
    <!-- Main Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center py-3">
        <!-- Logo -->
        <div class="flex items-center">
          <a href="/" class="flex items-center space-x-2">
            <img
              src="../../assets/logo_horizontal_preta.png"
              alt="Logo"
              width="100px"
            />
          </a>
        </div>

        <!-- Search Bar (Desktop) -->
        <div class="flex-1 max-w-lg mx-8 hidden md:block">
          <div class="relative">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Buscar produtos..."
              class="w-full pl-4 pr-12 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              @input="handleSearchInput"
              @keyup.enter="handleSearch"
              @focus="showSearchResults = true"
              @blur="hideSearchResults"
            />
            <button
              @click="handleSearch"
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
                  d="m21 21-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                ></path>
              </svg>
            </button>

            <!-- Search Results Dropdown -->
            <div
              v-if="showSearchResults && searchQuery.trim().length > 0"
              class="absolute z-50 w-full mt-2 bg-white border border-gray-200 rounded-lg shadow-lg max-h-96 overflow-y-auto"
            >
              <!-- Loading State -->
              <div v-if="searchLoading" class="p-4 text-center">
                <div
                  class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"
                ></div>
                <p class="mt-2 text-sm text-gray-600">Buscando...</p>
              </div>

              <!-- Results -->
              <div v-else-if="searchResults.length > 0">
                <div
                  v-for="product in searchResults"
                  :key="product.id"
                  @mousedown.prevent="goToProduct(product.id)"
                  class="flex items-center p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0"
                >
                  <img
                    :src="product.image_url"
                    :alt="product.name"
                    class="w-12 h-12 object-cover rounded"
                    @error="handleImageError"
                  />
                  <div class="ml-3 flex-1">
                    <h4 class="text-sm font-medium text-gray-900">
                      {{ product.name }}
                    </h4>
                    <p class="text-xs text-gray-500 line-clamp-1">
                      {{ product.description }}
                    </p>
                  </div>
                  <span class="text-sm font-bold text-blue-600">
                    R$ {{ formatPrice(product.price) }}
                  </span>
                </div>
                <div
                  @mousedown.prevent="handleSearch"
                  class="p-3 text-center bg-gray-50 hover:bg-gray-100 cursor-pointer text-sm text-blue-600 font-medium"
                >
                  Ver todos os resultados ({{ searchResults.length }})
                </div>
              </div>

              <!-- No Results -->
              <div v-else class="p-4 text-center">
                <p class="text-sm text-gray-600">Nenhum produto encontrado</p>
                <p class="text-xs text-gray-500 mt-1">
                  Tente buscar com outros termos
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center space-x-4">
          <!-- Cart -->
          <button
            @click="toggleCart"
            class="p-2 text-gray-600 hover:text-gray-900 relative cursor-pointer"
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
                d="M16 11V7a4 4 0 0 0-8 0v4M5 9h14l1 12H4L5 9z"
              ></path>
            </svg>
            <span
              v-if="cartItemsCount > 0"
              class="absolute -top-1 -right-1 bg-blue-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"
            >
              {{ cartItemsCount }}
            </span>
          </button>

          <!-- User Account -->
          <div class="relative">
            <button
              @click="toggleUserMenu"
              class="group p-2 text-gray-600 hover:text-blue-600 flex items-center space-x-2 cursor-pointer transition-all duration-200 rounded-lg hover:bg-blue-50"
            >
              <div class="relative">
                <svg
                  class="w-6 h-6 transition-transform group-hover:scale-110"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                  ></path>
                </svg>
                <div
                  v-if="isAuthenticated"
                  class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-green-500 rounded-full border-2 border-white"
                ></div>
              </div>
              <span class="hidden sm:block text-sm font-medium">{{
                isAuthenticated ? userName : "Entrar"
              }}</span>
              <svg
                class="hidden sm:block w-4 h-4 transition-transform group-hover:rotate-180"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd"
                />
              </svg>
            </button>

            <!-- User Dropdown - Estilizado -->
            <Transition name="dropdown">
              <div
                v-if="showUserMenu"
                class="absolute right-0 mt-3 w-64 bg-white rounded-xl shadow-2xl py-2 z-40 border border-gray-100 overflow-hidden"
              >
                <template v-if="isAuthenticated">
                  <!-- User Info Header -->
                  <div
                    class="px-4 py-3 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-100"
                  >
                    <div class="flex items-center space-x-3">
                      <div
                        class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-lg shadow-md"
                      >
                        {{ userName.charAt(0).toUpperCase() }}
                      </div>
                      <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">
                          {{ userName }}
                        </p>
                        <p class="text-xs text-gray-500">Minha conta</p>
                      </div>
                    </div>
                  </div>

                  <!-- Menu Items -->
                  <div class="py-1">
                    <router-link
                      to="/meu-perfil"
                      @click="showUserMenu = false"
                      class="group flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-all duration-150"
                    >
                      <svg
                        class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                        />
                      </svg>
                      <span class="font-medium">Meu Perfil</span>
                    </router-link>

                    <router-link
                      to="/meus-pedidos"
                      @click="showUserMenu = false"
                      class="group flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-all duration-150"
                    >
                      <svg
                        class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600"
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
                      <span class="font-medium">Meus Pedidos</span>
                    </router-link>

                    <!-- <a
                      href="#"
                      class="group flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-all duration-150"
                    >
                      <svg
                        class="w-5 h-5 mr-3 text-gray-400 group-hover:text-blue-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                      </svg>
                      <span class="font-medium">Configurações</span>
                    </a> -->

                    <!-- Admin Panel -->
                    <a
                      v-if="isAdmin"
                      @click="openAdminPanel"
                      href="#"
                      class="group flex items-center px-4 py-2.5 text-sm bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 hover:from-purple-100 hover:to-pink-100 transition-all duration-150 border-l-4 border-purple-500"
                    >
                      <svg
                        class="w-5 h-5 mr-3 text-purple-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                        />
                      </svg>
                      <span class="font-semibold">Painel Admin</span>
                      <svg
                        class="w-4 h-4 ml-auto"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                      >
                        <path
                          fill-rule="evenodd"
                          d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                          clip-rule="evenodd"
                        />
                      </svg>
                    </a>
                  </div>

                  <!-- Logout -->
                  <div class="border-t border-gray-100 py-1">
                    <button
                      @click="handleLogout"
                      class="group flex items-center w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-all duration-150"
                    >
                      <svg
                        class="w-5 h-5 mr-3 text-red-500"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                        />
                      </svg>
                      <span class="font-semibold">Sair</span>
                    </button>
                  </div>
                </template>

                <!-- Not Logged In -->
                <template v-else>
                  <div class="py-1">
                    <button
                      @click="handleLogin"
                      class="group flex items-center w-full px-4 py-3 text-sm text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 transition-all duration-150"
                    >
                      <svg
                        class="w-5 h-5 mr-3"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"
                        />
                      </svg>
                      <span class="font-semibold">Entrar na Conta</span>
                    </button>

                    <button
                      @click="handleRegister"
                      class="group flex items-center w-full px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-all duration-150"
                    >
                      <svg
                        class="w-5 h-5 mr-3 text-gray-400 group-hover:text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"
                        />
                      </svg>
                      <span class="font-medium">Criar Conta</span>
                    </button>
                  </div>
                </template>
              </div>
            </Transition>
          </div>

          <!-- Mobile Menu Button -->
          <button
            @click="toggleMobileMenu"
            class="md:hidden p-2 text-gray-600 hover:text-gray-900"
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
                d="M4 6h16M4 12h16M4 18h16"
              ></path>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="bg-gray-50 border-t border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
          <!-- Category Menu -->
          <div class="hidden md:flex items-center space-x-8 py-4">
            <div class="relative group">
              <button
                class="flex items-center space-x-1 text-gray-700 hover:text-blue-600 transition-colors"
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
                    d="M4 6h16M4 12h16M4 18h16"
                  ></path>
                </svg>
                <span>Categorias</span>
              </button>

              <!-- Categories Dropdown -->
              <div
                class="absolute left-0 mt-2 w-64 bg-white rounded-md shadow-lg py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-40"
              >
                <a
                  v-for="category in categories"
                  :key="category.id"
                  :href="`/categoria/${category.slug}`"
                  class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600"
                >
                  {{ category.name }}
                </a>
              </div>
            </div>

            <a
              href="/ofertas"
              class="text-gray-700 hover:text-blue-600 transition-colors"
              >Ofertas</a
            >
            <a
              href="/novidades"
              class="text-gray-700 hover:text-blue-600 transition-colors"
              >Novidades</a
            >
            <a
              href="/marcas"
              class="text-gray-700 hover:text-blue-600 transition-colors"
              >Marcas</a
            >
            <a
              href="/contato"
              class="text-gray-700 hover:text-blue-600 transition-colors"
              >Contato</a
            >
          </div>

          <!-- Free Shipping Banner -->
          <div class="hidden lg:block">
            <span class="text-sm text-green-600 font-medium"
              >🚚 Frete grátis para compras acima de R$ 99</span
            >
          </div>
        </div>
      </div>
    </nav>

    <!-- Mobile Search (Below header when mobile menu is open) -->
    <div
      v-if="showMobileMenu"
      class="md:hidden bg-white border-t border-gray-200 p-4"
    >
      <div class="relative">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Buscar produtos..."
          class="w-full pl-4 pr-12 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          @input="handleSearchInput"
          @keyup.enter="handleSearch"
          @focus="showSearchResults = true"
          @blur="hideSearchResults"
        />
        <button
          @click="handleSearch"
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
              d="m21 21-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            ></path>
          </svg>
        </button>

        <!-- Search Results Dropdown Mobile -->
        <div
          v-if="showSearchResults && searchQuery.trim().length > 0"
          class="absolute z-50 w-full mt-2 bg-white border border-gray-200 rounded-lg shadow-lg max-h-96 overflow-y-auto"
        >
          <!-- Loading State -->
          <div v-if="searchLoading" class="p-4 text-center">
            <div
              class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"
            ></div>
            <p class="mt-2 text-sm text-gray-600">Buscando...</p>
          </div>

          <!-- Results -->
          <div v-else-if="searchResults.length > 0">
            <div
              v-for="product in searchResults"
              :key="product.id"
              @mousedown.prevent="goToProduct(product.id)"
              class="flex items-center p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0"
            >
              <img
                :src="product.image_url"
                :alt="product.name"
                class="w-12 h-12 object-cover rounded"
                @error="handleImageError"
              />
              <div class="ml-3 flex-1">
                <h4 class="text-sm font-medium text-gray-900">
                  {{ product.name }}
                </h4>
                <p class="text-xs text-gray-500 line-clamp-1">
                  {{ product.description }}
                </p>
              </div>
              <span class="text-sm font-bold text-blue-600">
                R$ {{ formatPrice(product.price) }}
              </span>
            </div>
            <div
              @mousedown.prevent="handleSearch"
              class="p-3 text-center bg-gray-50 hover:bg-gray-100 cursor-pointer text-sm text-blue-600 font-medium"
            >
              Ver todos os resultados ({{ searchResults.length }})
            </div>
          </div>

          <!-- No Results -->
          <div v-else class="p-4 text-center">
            <p class="text-sm text-gray-600">Nenhum produto encontrado</p>
            <p class="text-xs text-gray-500 mt-1">
              Tente buscar com outros termos
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div
      v-if="showMobileMenu"
      class="md:hidden bg-white border-t border-gray-200"
    >
      <div class="px-4 py-2 space-y-2">
        <div class="border-b border-gray-200 pb-2">
          <button
            class="flex items-center justify-between w-full py-2 text-gray-700"
          >
            <span>Categorias</span>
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
                d="m19 9-7 7-7-7"
              ></path>
            </svg>
          </button>
        </div>
        <a href="/ofertas" class="block py-2 text-gray-700">Ofertas</a>
        <a href="/novidades" class="block py-2 text-gray-700">Novidades</a>
        <a href="/marcas" class="block py-2 text-gray-700">Marcas</a>
        <a href="/contato" class="block py-2 text-gray-700">Contato</a>
      </div>
    </div>

    <!-- Cart Drawer -->
    <CartDrawer :is-open="showCart" @close="showCart = false" />
  </header>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";
import { useRouter } from "vue-router";
import { useAuth } from "../../composables/useAuth";
import { useCart } from "../../composables/useCart";
import CartDrawer from "../Cart/CartDrawer.vue";

const router = useRouter();
const { isAuthenticated, isAdmin, userName, logout } = useAuth();
const { cartCount, fetchCart } = useCart();

// Reactive data
const searchQuery = ref("");
const showUserMenu = ref(false);
const showMobileMenu = ref(false);
const showCart = ref(false);
const showSearchResults = ref(false);
const searchResults = ref<any[]>([]);
const searchLoading = ref(false);
let searchTimeout: number | null = null;

// Computed for cart count
const cartItemsCount = cartCount;

// Categories mock data
const categories = ref([
  { id: 1, name: "Eletrônicos", slug: "eletronicos" },
  { id: 2, name: "Roupas", slug: "roupas" },
  { id: 3, name: "Casa e Jardim", slug: "casa-jardim" },
  { id: 4, name: "Esportes", slug: "esportes" },
  { id: 5, name: "Livros", slug: "livros" },
  { id: 6, name: "Beleza", slug: "beleza" },
]);

// Methods
const handleSearch = () => {
  if (searchQuery.value.trim()) {
    showSearchResults.value = false;
    router.push({
      path: "/busca",
      query: { q: searchQuery.value.trim() },
    });
  }
};

const handleSearchInput = () => {
  if (searchTimeout) {
    clearTimeout(searchTimeout);
  }

  if (searchQuery.value.trim().length < 2) {
    searchResults.value = [];
    return;
  }

  searchTimeout = window.setTimeout(async () => {
    await performSearch();
  }, 300);
};

const performSearch = async () => {
  if (searchQuery.value.trim().length < 2) return;

  searchLoading.value = true;
  try {
    const params = new URLSearchParams();
    params.append("search", searchQuery.value.trim());

    const response = await fetch(
      `http://localhost:8000/api/products?${params.toString()}`
    );
    const data = await response.json();

    searchResults.value = (data.data || data).slice(0, 5); // Limitar a 5 resultados
  } catch (error) {
    console.error("Error searching products:", error);
    searchResults.value = [];
  } finally {
    searchLoading.value = false;
  }
};

const hideSearchResults = () => {
  setTimeout(() => {
    showSearchResults.value = false;
  }, 200);
};

const goToProduct = (productId: number) => {
  showSearchResults.value = false;
  searchQuery.value = "";
  router.push(`/produto/${productId}`);
};

const formatPrice = (price: string | number) => {
  return parseFloat(price.toString()).toFixed(2);
};

const handleImageError = (event: Event) => {
  const target = event.target as HTMLImageElement;
  target.src = "https://via.placeholder.com/400x400?text=Sem+Imagem";
};

const toggleCart = () => {
  showCart.value = !showCart.value;
  if (showUserMenu.value) {
    showUserMenu.value = false;
  }
  if (showMobileMenu.value) {
    showMobileMenu.value = false;
  }
};

const toggleUserMenu = () => {
  showUserMenu.value = !showUserMenu.value;
  if (showMobileMenu.value) {
    showMobileMenu.value = false;
  }
};

const toggleMobileMenu = () => {
  showMobileMenu.value = !showMobileMenu.value;
  if (showUserMenu.value) {
    showUserMenu.value = false;
  }
};

const handleLogout = async () => {
  await logout();
  showUserMenu.value = false;
  router.push("/");
};

const handleLogin = () => {
  showUserMenu.value = false;
  router.push("/login");
};

const handleRegister = () => {
  showUserMenu.value = false;
  router.push("/cadastro");
};

const openAdminPanel = () => {
  // Abrir painel admin em uma nova janela ou redirecionar
  window.open("/admin", "_blank");
  showUserMenu.value = false;
};

// Close dropdowns when clicking outside
const handleClickOutside = (event: Event) => {
  const target = event.target as HTMLElement;
  if (!target.closest(".relative")) {
    showUserMenu.value = false;
    showMobileMenu.value = false;
  }
};

onMounted(() => {
  document.addEventListener("click", handleClickOutside);
  // Fetch cart on mount if authenticated
  if (isAuthenticated.value) {
    fetchCart();
  }
});

onUnmounted(() => {
  document.removeEventListener("click", handleClickOutside);
});
</script>

<style scoped>
/* Adicionar estilos customizados se necessário */
.group:hover .group-hover\:opacity-100 {
  opacity: 1;
}

.group:hover .group-hover\:visible {
  visibility: visible;
}

/* Animação suave para o dropdown do menu do usuário */
.dropdown-enter-active {
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}

.dropdown-leave-active {
  transition: all 0.15s cubic-bezier(0.4, 0, 1, 1);
}

.dropdown-enter-from {
  opacity: 0;
  transform: translateY(-10px) scale(0.95);
}

.dropdown-leave-to {
  opacity: 0;
  transform: translateY(-5px) scale(0.98);
}

.dropdown-enter-to,
.dropdown-leave-from {
  opacity: 1;
  transform: translateY(0) scale(1);
}
</style>
