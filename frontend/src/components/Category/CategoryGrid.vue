<template>
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
      <h2 class="text-2xl font-bold text-gray-900">Shop By Categories</h2>
      <a
        href="#"
        class="text-sm text-blue-600 hover:text-blue-700 font-medium cursor-pointer"
        >View all</a
      >
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
      <div
        v-for="category in categories"
        :key="category.id"
        @click="selectCategory(category.id)"
        class="flex flex-col items-center p-4 bg-white rounded-lg hover:shadow-md transition-shadow cursor-pointer"
      >
        <div class="w-20 h-20 mb-4 flex items-center justify-center">
          <img
            :src="category.image"
            :alt="category.name"
            class="max-w-full max-h-full object-contain"
          />
        </div>
        <h3 class="text-sm font-medium text-gray-900 text-center">
          {{ category.name }}
        </h3>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

interface Category {
  id: number;
  name: string;
  slug: string;
  description: string;
  is_active: boolean;
  image?: string;
}

const categories = ref<Category[]>([]);

// Imagens para cada categoria
const categoryImages: Record<string, string> = {
  eletronicos:
    "https://images.unsplash.com/photo-1498049794561-7780e7231661?w=200&h=200&fit=crop",
  roupas:
    "https://images.unsplash.com/photo-1445205170230-053b83016050?w=200&h=200&fit=crop",
  "casa-e-jardim":
    "https://images.unsplash.com/photo-1556911220-bff31c812dba?w=200&h=200&fit=crop",
  livros:
    "https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=200&h=200&fit=crop",
};

const fetchCategories = async () => {
  try {
    const response = await fetch("http://localhost:8000/api/categories");
    const data = await response.json();
    const categoriesData = data.data || data;

    // Adicionar imagens às categorias
    categories.value = categoriesData
      .filter((cat: Category) => cat.is_active)
      .map((cat: Category) => ({
        ...cat,
        image:
          cat.image ||
          categoryImages[cat.slug] ||
          "https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=200&h=200&fit=crop",
      }));
  } catch (error) {
    console.error("Erro ao buscar categorias:", error);
  }
};

const selectCategory = (categoryId: number) => {
  // Navegar para a página de busca com o filtro de categoria aplicado
  router.push({
    name: "Search",
    query: { category: categoryId },
  });
};

onMounted(() => {
  fetchCategories();
});
</script>
