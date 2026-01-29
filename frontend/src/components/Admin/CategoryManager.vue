<template>
  <div class="space-y-6">
    <div class="flex justify-between items-center">
      <h2 class="text-2xl font-bold text-gray-900">Gerenciar Categorias</h2>
      <button
        @click="showAddModal = true"
        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium"
      >
        Adicionar Categoria
      </button>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="category in categories"
        :key="category.id"
        class="bg-white rounded-lg shadow-md p-6"
      >
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">
            {{ category.name }}
          </h3>
          <div class="flex space-x-2">
            <button
              @click="editCategory(category)"
              class="text-indigo-600 hover:text-indigo-800"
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
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                />
              </svg>
            </button>
            <button
              @click="confirmDelete(category)"
              class="text-red-600 hover:text-red-800"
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
        </div>
        <p class="text-gray-600 text-sm">
          {{ category.description || "Sem descrição" }}
        </p>
        <div class="mt-4 text-sm text-gray-500">
          Criado em: {{ formatDate(category.created_at) }}
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <div
      v-if="showAddModal || showEditModal"
      class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
    >
      <div
        class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white"
      >
        <div class="mt-3">
          <h3 class="text-lg font-medium text-gray-900 mb-4">
            {{ showAddModal ? "Adicionar Categoria" : "Editar Categoria" }}
          </h3>

          <form @submit.prevent="saveCategory" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700"
                >Nome</label
              >
              <input
                v-model="categoryForm.name"
                type="text"
                required
                class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700"
                >Descrição</label
              >
              <textarea
                v-model="categoryForm.description"
                rows="3"
                class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
              ></textarea>
            </div>

            <!-- Image URL Field -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                URL da Imagem
              </label>
              <input
                v-model="categoryForm.image"
                type="url"
                placeholder="https://exemplo.com/imagem.jpg"
                class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
              />
              <p class="mt-1 text-xs text-gray-500">
                Cole o link direto de uma imagem (ex: Unsplash, Imgur)
              </p>
            </div>

            <!-- Image Preview -->
            <div v-if="categoryForm.image" class="mt-3">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Pré-visualização
              </label>
              <div
                class="relative w-full h-32 bg-gray-100 rounded-lg overflow-hidden"
              >
                <img
                  :src="categoryForm.image"
                  alt="Preview"
                  class="w-full h-full object-cover"
                  @error="handleImageError"
                />
              </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button
                type="button"
                @click="closeModal"
                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50"
              >
                Cancelar
              </button>
              <button
                type="submit"
                :disabled="saving"
                class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 disabled:opacity-50"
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
              Tem certeza de que deseja excluir a categoria "{{
                categoryToDelete?.name
              }}"?
            </p>
          </div>
          <div class="items-center px-4 py-3">
            <button
              @click="showDeleteModal = false"
              class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-600 mr-2"
            >
              Cancelar
            </button>
            <button
              @click="deleteCategory"
              class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700"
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
const categories = ref<any[]>([]);
const saving = ref(false);
const showAddModal = ref(false);
const showEditModal = ref(false);
const showDeleteModal = ref(false);
const categoryToDelete = ref<any>(null);
const editingCategory = ref<any>(null);

const categoryForm = ref({
  name: "",
  description: "",
  image: "",
});

// Methods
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
  categoryForm.value = {
    name: "",
    description: "",
    image: "",
  };
};

const editCategory = (category: any) => {
  editingCategory.value = category;
  categoryForm.value = {
    name: category.name,
    description: category.description || "",
    image: category.image || "",
  };
  showEditModal.value = true;
};

const saveCategory = async () => {
  saving.value = true;
  try {
    const url = editingCategory.value
      ? `http://localhost:8000/api/admin/categories/${editingCategory.value.id}`
      : "http://localhost:8000/api/admin/categories";

    const method = editingCategory.value ? "PUT" : "POST";

    const response = await fetch(url, {
      method,
      headers: {
        Authorization: `Bearer ${props.token}`,
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify(categoryForm.value),
    });

    const data = await response.json();
    if (data.success) {
      await fetchCategories();
      closeModal();
    } else {
      alert(
        "Erro ao salvar categoria: " + (data.message || "Erro desconhecido")
      );
    }
  } catch (error) {
    console.error("Error saving category:", error);
    alert("Erro ao salvar categoria");
  } finally {
    saving.value = false;
  }
};

const confirmDelete = (category: any) => {
  categoryToDelete.value = category;
  showDeleteModal.value = true;
};

const deleteCategory = async () => {
  if (!categoryToDelete.value) return;

  try {
    const response = await fetch(
      `http://localhost:8000/api/admin/categories/${categoryToDelete.value.id}`,
      {
        method: "DELETE",
        headers: {
          Authorization: `Bearer ${props.token}`,
          Accept: "application/json",
        },
      }
    );

    const data = await response.json();
    if (data.success) {
      await fetchCategories();
    } else {
      alert(
        "Erro ao excluir categoria: " + (data.message || "Erro desconhecido")
      );
    }
  } catch (error) {
    console.error("Error deleting category:", error);
    alert("Erro ao excluir categoria");
  } finally {
    showDeleteModal.value = false;
    categoryToDelete.value = null;
  }
};

const closeModal = () => {
  showAddModal.value = false;
  showEditModal.value = false;
  editingCategory.value = null;
  resetForm();
};

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString("pt-BR");
};

const handleImageError = (event: Event) => {
  const target = event.target as HTMLImageElement;
  target.src = "https://via.placeholder.com/400x300?text=Imagem+Inválida";
};

// Lifecycle
onMounted(() => {
  fetchCategories();
});
</script>
