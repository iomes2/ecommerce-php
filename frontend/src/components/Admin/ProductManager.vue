<template>
  <div class="space-y-6">
    <div class="flex justify-between items-center">
      <h2 class="text-2xl font-bold text-gray-900">Gerenciar Produtos</h2>
      <button
        @click="showAddModal = true"
        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium cursor-pointer"
      >
        Adicionar Produto
      </button>
    </div>

    <!-- Products Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div v-if="loading" class="p-4 text-center">
        <div
          class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"
        ></div>
        <p class="mt-2 text-gray-600">Carregando produtos...</p>
      </div>

      <div
        v-else-if="products.length === 0"
        class="p-8 text-center text-gray-500"
      >
        Nenhum produto encontrado
      </div>

      <ul v-else class="divide-y divide-gray-200">
        <li v-for="product in products" :key="product.id" class="px-6 py-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
              <div class="flex-shrink-0">
                <img
                  v-if="getProductImageUrl(product)"
                  :src="getProductImageUrl(product)"
                  :alt="product.name"
                  class="h-16 w-16 rounded-lg object-cover"
                />
                <div
                  v-else
                  class="h-16 w-16 rounded-lg bg-gray-200 flex items-center justify-center"
                >
                  <svg
                    class="h-8 w-8 text-gray-400"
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
              <div>
                <h3 class="text-lg font-medium text-gray-900">
                  {{ product.name }}
                </h3>
                <p class="text-sm text-gray-500">
                  {{ product.category?.name }}
                </p>
                <p class="text-sm text-gray-500">SKU: {{ product.sku }}</p>
                <div class="flex items-center space-x-4 mt-1">
                  <span class="text-lg font-semibold text-green-600">
                    R$ {{ parseFloat(product.price).toFixed(2) }}
                  </span>
                  <span class="text-sm text-gray-500">
                    Estoque: {{ product.stock_quantity }}
                  </span>
                  <span
                    :class="[
                      'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                      product.is_active
                        ? 'bg-green-100 text-green-800'
                        : 'bg-red-100 text-red-800',
                    ]"
                  >
                    {{ product.is_active ? "Ativo" : "Inativo" }}
                  </span>
                </div>
              </div>
            </div>

            <div class="flex items-center space-x-2 gap-3">
              <button
                @click="editProduct(product)"
                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200 cursor-pointer"
              >
                <svg
                  class="h-4 w-4 mr-1.5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
                Editar
              </button>
              <button
                @click="confirmDelete(product)"
                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-red-500 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200 cursor-pointer"
              >
                <svg
                  class="h-4 w-4 mr-1.5"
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
                Excluir
              </button>
            </div>
          </div>
        </li>
      </ul>
    </div>

    <!-- Add/Edit Product Modal -->
    <div
      v-if="showAddModal || showEditModal"
      class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
    >
      <div
        class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white"
      >
        <div class="mt-3">
          <h3 class="text-lg font-medium text-gray-900 mb-4">
            {{ showAddModal ? "Adicionar Produto" : "Editar Produto" }}
          </h3>

          <form @submit.prevent="saveProduct" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700"
                  >Nome</label
                >
                <input
                  v-model="productForm.name"
                  type="text"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700"
                  >SKU</label
                >
                <input
                  v-model="productForm.sku"
                  type="text"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700"
                  >Preço</label
                >
                <input
                  v-model.number="productForm.price"
                  type="number"
                  step="0.01"
                  min="0"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700"
                  >Estoque</label
                >
                <input
                  v-model.number="productForm.stock_quantity"
                  type="number"
                  min="0"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                />
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700"
                  >Categoria</label
                >
                <select
                  v-model="productForm.category_id"
                  required
                  class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                >
                  <option value="">Selecione uma categoria</option>
                  <option
                    v-for="category in categories"
                    :key="category.id"
                    :value="category.id"
                  >
                    {{ category.name }}
                  </option>
                </select>
              </div>

              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2"
                  >Imagens do Produto</label
                >

                <!-- Image Upload -->
                <div
                  class="border-2 border-dashed border-gray-300 rounded-lg p-6"
                >
                  <div class="text-center">
                    <!-- Preview Images -->
                    <div
                      v-if="
                        imagePreviews.length > 0 ||
                        (productForm.image_urls &&
                          productForm.image_urls.length > 0)
                      "
                      class="mb-4"
                    >
                      <div class="flex flex-wrap gap-3 justify-center">
                        <!-- File previews -->
                        <div
                          v-for="(preview, index) in imagePreviews"
                          :key="'preview-' + index"
                          class="relative"
                        >
                          <img
                            :src="preview"
                            alt="Preview"
                            class="h-32 w-32 object-cover rounded-lg"
                          />
                          <button
                            type="button"
                            @click="removePreviewImage(index)"
                            class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full p-1 hover:bg-red-700 cursor-pointer"
                          >
                            <svg
                              class="h-4 w-4"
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

                        <!-- URL previews -->
                        <div
                          v-for="(url, index) in displayImageUrls"
                          :key="'url-' + index"
                          class="relative"
                        >
                          <img
                            :src="getImageUrl(url)"
                            alt="Preview"
                            class="h-32 w-32 object-cover rounded-lg"
                          />
                          <button
                            type="button"
                            @click="removeUrlImage(index)"
                            class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full p-1 hover:bg-red-700 cursor-pointer"
                          >
                            <svg
                              class="h-4 w-4"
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
                    </div>

                    <!-- Upload Button -->
                    <div class="flex justify-center align-top">
                      <input
                        ref="fileInput"
                        type="file"
                        accept="image/*"
                        multiple
                        @change="handleImageUpload"
                        class="hidden"
                      />
                      <button
                        type="button"
                        @click="fileInput?.click()"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 cursor-pointer"
                      >
                        <svg
                          class="mr-2 h-5 w-5"
                          fill="none"
                          stroke="currentColor"
                          viewBox="0 0 24 24"
                        >
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                          />
                        </svg>
                        {{
                          imagePreviews.length > 0 ||
                          displayImageUrls.length > 0
                            ? "Adicionar Mais Imagens"
                            : "Escolher Imagens"
                        }}
                      </button>

                      <button
                        v-if="
                          imagePreviews.length > 0 ||
                          displayImageUrls.length > 0
                        "
                        type="button"
                        @click="removeAllImages"
                        class="ml-2 inline-flex items-center px-4 py-2  text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 cursor-pointer"
                      >
                        Remover Todas
                      </button>
                    </div>

                    <p class="mt-2 text-sm text-gray-500">
                      PNG, JPG, GIF até 2MB cada (múltiplas imagens permitidas)
                    </p>
                  </div>
                </div>

                <!-- Alternative URL Input -->
                <div class="mt-4">
                  <label class="block text-sm font-medium text-gray-700"
                    >Ou cole URLs de imagens (uma por linha ou separadas por
                    vírgula)</label
                  >
                  <textarea
                    v-model="productForm.image_urls"
                    rows="3"
                    placeholder="https://exemplo.com/imagem1.jpg&#10;https://exemplo.com/imagem2.jpg"
                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                  ></textarea>
                </div>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700"
                >Descrição</label
              >
              <textarea
                v-model="productForm.description"
                rows="3"
                required
                class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
              ></textarea>
            </div>

            <div class="flex items-center">
              <input
                id="is_active"
                v-model="productForm.is_active"
                type="checkbox"
                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
              />
              <label for="is_active" class="ml-2 text-sm text-gray-700">
                Produto ativo
              </label>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button
                type="button"
                @click="closeModal"
                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 cursor-pointer"
              >
                Cancelar
              </button>
              <button
                type="submit"
                :disabled="saving"
                class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 disabled:opacity-50 cursor-pointer"
              >
                {{ saving ? "Salvando..." : "Salvar" }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div
      v-if="showDeleteModal"
      class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
    >
      <div
        class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white"
      >
        <div class="mt-3 text-center">
          <h3 class="text-lg font-medium text-gray-900">Confirmar Exclusão</h3>
          <div class="mt-2 px-7 py-3">
            <p class="text-sm text-gray-500">
              Tem certeza de que deseja excluir o produto "{{
                productToDelete?.name
              }}"?
            </p>
          </div>
          <div class="items-center px-4 py-3">
            <button
              @click="showDeleteModal = false"
              class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-600 mr-2 cursor-pointer"
            >
              Cancelar
            </button>
            <button
              @click="deleteProduct"
              class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 cursor-pointer"
            >
              Excluir
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";

// Props
const props = defineProps<{
  token: string;
}>();

// State
const products = ref<any[]>([]);
const categories = ref<any[]>([]);
const loading = ref(false);
const saving = ref(false);
const showAddModal = ref(false);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const productToDelete = ref<any>(null);
const editingProduct = ref<any>(null);
const imagePreviews = ref<string[]>([]);
const selectedImageFiles = ref<File[]>([]);
const displayImageUrls = ref<string[]>([]);
const fileInput = ref<HTMLInputElement | null>(null);

const productForm = ref({
  name: "",
  description: "",
  price: 0,
  category_id: "",
  stock_quantity: 0,
  sku: "",
  image_urls: "",
  is_active: true,
});

// Methods
const fetchProducts = async () => {
  loading.value = true;
  try {
    const response = await fetch("http://localhost:8000/api/admin/products", {
      headers: {
        Authorization: `Bearer ${props.token}`,
        Accept: "application/json",
      },
    });

    if (response.status === 401) {
      alert("Sessão expirada. Por favor, faça login novamente.");
      localStorage.removeItem("admin_token");
      localStorage.removeItem("admin_user");
      window.location.reload();
      return;
    }

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();
    if (data.success) {
      products.value = data.data;
    }
  } catch (error) {
    console.error("Error fetching products:", error);
    alert(
      "Erro ao carregar produtos. Verifique sua conexão e tente novamente."
    );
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
      categories.value = data.data;
    }
  } catch (error) {
    console.error("Error fetching categories:", error);
  }
};

const resetForm = () => {
  productForm.value = {
    name: "",
    description: "",
    price: 0,
    category_id: "",
    stock_quantity: 0,
    sku: "",
    image_urls: "",
    is_active: true,
  };

  imagePreviews.value = [];
  selectedImageFiles.value = [];
  displayImageUrls.value = [];
  if (fileInput.value) {
    fileInput.value.value = "";
  }
};

const editProduct = (product: any) => {
  editingProduct.value = product;
  productForm.value = {
    name: product.name,
    description: product.description,
    price: parseFloat(product.price),
    category_id: product.category_id,
    stock_quantity: product.stock_quantity,
    sku: product.sku,
    image_urls: "",
    is_active: product.is_active,
  };

  // Clear file upload state
  imagePreviews.value = [];
  selectedImageFiles.value = [];

  // Load existing images as URLs
  if (product.images && Array.isArray(product.images)) {
    displayImageUrls.value = [...product.images];
  } else {
    displayImageUrls.value = [];
  }

  if (fileInput.value) {
    fileInput.value.value = "";
  }

  showEditModal.value = true;
};

const saveProduct = async () => {
  saving.value = true;
  try {
    const url = editingProduct.value
      ? `http://localhost:8000/api/admin/products/${editingProduct.value.id}`
      : "http://localhost:8000/api/admin/products";

    const method = editingProduct.value ? "PUT" : "POST";

    // Create FormData for file upload
    const formData = new FormData();

    // Add all form fields except image_urls
    Object.keys(productForm.value).forEach((key) => {
      if (key === "image_urls") return; // Skip, will handle separately

      const value = productForm.value[key as keyof typeof productForm.value];
      if (value !== null && value !== undefined) {
        // Convert boolean to "1" or "0" for Laravel
        if (typeof value === "boolean") {
          formData.append(key, value ? "1" : "0");
        } else {
          formData.append(key, value.toString());
        }
      }
    });

    // Add image files if selected
    if (selectedImageFiles.value.length > 0) {
      selectedImageFiles.value.forEach((file) => {
        formData.append("images[]", file);
      });
    }

    // Add image URLs if provided
    if (productForm.value.image_urls.trim()) {
      formData.append("image_urls", productForm.value.image_urls);
    }

    // For PUT requests, Laravel needs _method
    if (method === "PUT") {
      formData.append("_method", "PUT");
    }

    const response = await fetch(url, {
      method: method === "PUT" ? "POST" : method, // Use POST for PUT with FormData
      headers: {
        Authorization: `Bearer ${props.token}`,
        Accept: "application/json",
        // Don't set Content-Type for FormData, let browser set it
      },
      body: formData,
    });

    const data = await response.json();
    if (data.success) {
      await fetchProducts();
      closeModal();
    } else {
      alert("Erro ao salvar produto: " + (data.message || "Erro desconhecido"));
    }
  } catch (error) {
    console.error("Error saving product:", error);
    alert("Erro ao salvar produto");
  } finally {
    saving.value = false;
  }
};

const confirmDelete = (product: any) => {
  productToDelete.value = product;
  showDeleteModal.value = true;
};

const deleteProduct = async () => {
  if (!productToDelete.value) return;

  try {
    const response = await fetch(
      `http://localhost:8000/api/admin/products/${productToDelete.value.id}`,
      {
        method: "DELETE",
        headers: {
          Authorization: `Bearer ${props.token}`,
          Accept: "application/json",
        },
      }
    );

    const data = await response.json();

    if (response.ok && data.success) {
      alert(data.message || "Produto excluído com sucesso!");
      await fetchProducts();
    } else {
      alert(data.message || "Erro ao excluir produto");
    }
  } catch (error) {
    console.error("Error deleting product:", error);
    alert("Erro ao excluir produto. Por favor, tente novamente.");
  } finally {
    showDeleteModal.value = false;
    productToDelete.value = null;
  }
};

const closeModal = () => {
  showAddModal.value = false;
  showEditModal.value = false;
  editingProduct.value = null;
  imagePreviews.value = [];
  selectedImageFiles.value = [];
  displayImageUrls.value = [];
  resetForm();
};

const handleImageUpload = (event: Event) => {
  const target = event.target as HTMLInputElement;
  const files = target.files;

  if (files) {
    Array.from(files).forEach((file) => {
      selectedImageFiles.value.push(file);

      // Create preview
      const reader = new FileReader();
      reader.onload = (e) => {
        imagePreviews.value.push(e.target?.result as string);
      };
      reader.readAsDataURL(file);
    });
  }
};

const removePreviewImage = (index: number) => {
  imagePreviews.value.splice(index, 1);
  selectedImageFiles.value.splice(index, 1);
};

const removeUrlImage = (index: number) => {
  displayImageUrls.value.splice(index, 1);
};

const removeAllImages = () => {
  imagePreviews.value = [];
  selectedImageFiles.value = [];
  displayImageUrls.value = [];
  productForm.value.image_urls = "";
  if (fileInput.value) {
    fileInput.value.value = "";
  }
};

const getImageUrl = (url?: string) => {
  if (!url) return "";

  // If it's a local storage URL, prepend the backend URL
  if (url.startsWith("/storage/")) {
    return `http://localhost:8000${url}`;
  }

  return url;
};

const getProductImageUrl = (product: any) => {
  if (product.images && product.images.length > 0) {
    return getImageUrl(product.images[0]);
  }
  return product.image_url ? getImageUrl(product.image_url) : "";
};

// Lifecycle
onMounted(() => {
  fetchProducts();
  fetchCategories();
});
</script>
