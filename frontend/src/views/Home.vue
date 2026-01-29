<template>
  <div>
    <FreeShippingBanner />
    <Header />
    <Hero />
    <main class="bg-gray-50 py-8">
      <!-- Categories Section -->
      <CategoryGrid />

      <!-- New Products Section -->
      <ProductCarousel title="New Products" :products="newProducts" />

      <!-- Featured Products Section -->
      <ProductCarousel title="Featured Products" :products="featuredProducts" />
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";
import FreeShippingBanner from "../components/Banner/FreeShippingBanner.vue";
import Header from "../components/Header/Header.vue";
import Hero from "../components/Hero/HeroBanner.vue";
import CategoryGrid from "../components/Category/CategoryGrid.vue";
import ProductCarousel from "../components/Products/ProductCarousel.vue";

interface Product {
  id: number;
  name: string;
  price: number;
  originalPrice?: number;
  discount?: boolean;
  image: string;
  colors: string[];
  isNew?: boolean;
  rating?: number;
  reviewCount?: number;
  stockQuantity?: number;
}

interface ApiProduct {
  id: number;
  name: string;
  price: string;
  images?: string[];
  stock_quantity: number;
  created_at?: string;
}

const newProducts = ref<Product[]>([]);
const featuredProducts = ref<Product[]>([]);

const getImageUrl = (url?: string) => {
  if (!url)
    return "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop";

  if (url.startsWith("/storage/")) {
    return `http://localhost:8000${url}`;
  }

  return url;
};

const transformProduct = (product: ApiProduct): Product => {
  const price = parseFloat(product.price);
  const hasDiscount = Math.random() > 0.5; // Simulando desconto aleatório

  // Verificar se é novo (criado nos últimos 30 dias)
  const isNew = product.created_at
    ? (new Date().getTime() - new Date(product.created_at).getTime()) /
        (1000 * 60 * 60 * 24) <=
      30
    : false;

  return {
    id: product.id,
    name: product.name,
    price: price,
    originalPrice: hasDiscount ? price * 1.5 : undefined,
    discount: hasDiscount,
    image: getImageUrl(product.images?.[0]),
    colors: ["black", "white", "blue"],
    isNew: isNew,
    rating: Math.floor(Math.random() * 2) + 4, // Rating entre 4 e 5
    reviewCount: Math.floor(Math.random() * 100) + 10, // Entre 10 e 110 avaliações
    stockQuantity: product.stock_quantity,
  };
};

const fetchProducts = async () => {
  try {
    const response = await fetch("http://localhost:8000/api/products", {
      headers: {
        Accept: "application/json",
      },
    });

    const data = await response.json();

    if (data.success && data.data) {
      const products = data.data as ApiProduct[];

      // Dividir produtos em novos e em destaque
      const allTransformed = products.map(transformProduct);

      // Produtos mais recentes (últimos 6)
      newProducts.value = allTransformed.slice(0, 6);

      // Produtos em destaque (próximos 6)
      featuredProducts.value = allTransformed.slice(6, 12);

      // Se não tiver produtos suficientes, duplicar
      if (newProducts.value.length === 0) {
        newProducts.value = allTransformed.slice(0, 6);
      }
      if (featuredProducts.value.length === 0) {
        featuredProducts.value = allTransformed.slice(0, 6);
      }
    }
  } catch (err) {
    console.error("Error fetching products:", err);
  }
};

onMounted(() => {
  fetchProducts();
});
</script>
