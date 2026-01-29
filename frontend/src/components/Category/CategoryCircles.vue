<template>
  <section class="w-full bg-gradient-to-b from-gray-50 to-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Section Title -->
      <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-900 mb-2">
          COMPRE POR
          <span
            class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-600"
            >CATEGORIAS</span
          >
        </h2>
        <p class="text-gray-600 text-lg">Encontre o que você procura</p>
      </div>

      <!-- Category Grid -->
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8">
        <div
          v-for="category in categories"
          :key="category.id"
          @click="selectCategory(category.id)"
          class="flex flex-col items-center cursor-pointer group"
        >
          <!-- Circle Container -->
          <div
            class="relative w-32 h-32 mb-4 rounded-full overflow-hidden transition-all duration-300 transform group-hover:scale-110 group-hover:shadow-2xl"
            :style="{ background: category.gradient }"
          >
            <!-- Icon/Image -->
            <div class="absolute inset-0 flex items-center justify-center">
              <img
                :src="category.image"
                :alt="category.name"
                class="w-20 h-20 object-contain drop-shadow-lg"
              />
            </div>

            <!-- Hover overlay -->
            <div
              class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"
            ></div>
          </div>

          <!-- Category Name -->
          <h3
            class="text-center font-semibold text-gray-800 group-hover:text-purple-600 transition-colors duration-300"
          >
            {{ category.name }}
          </h3>
          <p class="text-sm text-gray-500">
            {{ category.products_count || 0 }} produtos
          </p>
        </div>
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
  products_count?: number;
  gradient?: string;
  image?: string;
}

const categories = ref<Category[]>([]);

// Gradientes e imagens para cada categoria
const categoryStyles: Record<string, { gradient: string; image: string }> = {
  eletronicos: {
    gradient: "linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)",
    image:
      "https://images.unsplash.com/photo-1498049794561-7780e7231661?w=100&h=100&fit=crop",
  },
  roupas: {
    gradient: "linear-gradient(135deg, #f093fb 0%, #f5576c 100%)",
    image:
      "https://images.unsplash.com/photo-1445205170230-053b83016050?w=100&h=100&fit=crop",
  },
  "casa-e-jardim": {
    gradient: "linear-gradient(135deg, #30cfd0 0%, #330867 100%)",
    image:
      "https://images.unsplash.com/photo-1556911220-bff31c812dba?w=100&h=100&fit=crop",
  },
  livros: {
    gradient: "linear-gradient(135deg, #fa709a 0%, #fee140 100%)",
    image:
      "https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=100&h=100&fit=crop",
  },
};

const fetchCategories = async () => {
  try {
    const response = await fetch("http://localhost:8000/api/categories");
    const data = await response.json();
    const categoriesData = data.data || data;

    // Adicionar estilos às categorias
    categories.value = categoriesData
      .filter((cat: Category) => cat.is_active)
      .map((cat: Category) => ({
        ...cat,
        gradient:
          categoryStyles[cat.slug]?.gradient ||
          "linear-gradient(135deg, #667eea 0%, #764ba2 100%)",
        image:
          cat.image ||
          categoryStyles[cat.slug]?.image ||
          "https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=100&h=100&fit=crop",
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

<style scoped>
/* Additional animations can be added here */
</style>
