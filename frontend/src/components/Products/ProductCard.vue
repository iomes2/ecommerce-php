<template>
  <div
    class="bg-white rounded-lg overflow-hidden hover:shadow-lg transition-shadow relative group cursor-pointer"
    @click="goToProduct"
  >
    <!-- Badges -->
    <div class="absolute top-3 left-3 z-10 flex flex-col gap-2">
      <!-- Sale Badge -->
      <span
        v-if="product.discount && product.originalPrice"
        class="bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-md"
      >
        -{{ calculateDiscount }}%
      </span>
      <!-- New Badge -->
      <span
        v-if="product.isNew"
        class="bg-green-500 text-white text-xs font-bold px-2.5 py-1 rounded-full shadow-md"
      >
        NOVO
      </span>
    </div>

    <!-- Product Image -->
    <div class="relative aspect-square bg-gray-100 overflow-hidden">
      <img
        :src="product.image"
        :alt="product.name"
        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
        @error="handleImageError"
      />

      <!-- Navigation Arrows (hidden on mobile) -->
      <button
        class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-white rounded-full shadow-md items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity hidden md:flex cursor-pointer"
        @click.stop="previousImage"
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
            d="M15 19l-7-7 7-7"
          />
        </svg>
      </button>
      <button
        class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 bg-white rounded-full shadow-md items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity hidden md:flex cursor-pointer"
        @click.stop="nextImage"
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
            d="M9 5l7 7-7 7"
          />
        </svg>
      </button>
    </div>

    <!-- Product Info -->
    <div class="p-3 flex flex-col">
      <!-- Nome do Produto - altura fixa -->
      <h3 class="text-sm font-medium text-gray-900 mb-1.5 line-clamp-2 h-10">
        {{ product.name }}
      </h3>

      <!-- Rating - altura fixa -->
      <div class="h-5 mb-1.5">
        <div v-if="product.rating" class="flex items-center gap-1">
          <div class="flex">
            <svg
              v-for="star in 5"
              :key="star"
              class="w-3.5 h-3.5"
              :class="
                star <= product.rating ? 'text-yellow-400' : 'text-gray-300'
              "
              fill="currentColor"
              viewBox="0 0 20 20"
            >
              <path
                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
              />
            </svg>
          </div>
          <span class="text-xs text-gray-500"
            >({{ product.reviewCount || 0 }})</span
          >
        </div>
      </div>

      <!-- Stock Status - altura fixa -->
      <div class="h-5 mb-2">
        <span
          v-if="product.stockQuantity && product.stockQuantity > 0"
          class="inline-flex items-center text-xs"
          :class="
            product.stockQuantity <= 5 ? 'text-orange-600' : 'text-green-600'
          "
        >
          <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
            <path
              fill-rule="evenodd"
              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
              clip-rule="evenodd"
            />
          </svg>
          {{
            product.stockQuantity <= 5
              ? `Últimas ${product.stockQuantity} unidades!`
              : "Em estoque"
          }}
        </span>
        <span v-else class="inline-flex items-center text-xs text-red-600">
          <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
            <path
              fill-rule="evenodd"
              d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
              clip-rule="evenodd"
            />
          </svg>
          Fora de estoque
        </span>
      </div>

      <!-- Spacer para empurrar o preço para baixo -->
      <div class="flex-grow"></div>

      <!-- Área de preço - sempre no mesmo lugar -->
      <div class="mt-auto">
        <!-- Preço Original -->
        <div class="h-4 mb-0.5">
          <span
            v-if="product.discount && product.originalPrice"
            class="text-xs text-gray-400 line-through"
          >
            R$ {{ product.originalPrice.toFixed(2).replace(".", ",") }}
          </span>
        </div>

        <!-- Preço Atual -->
        <div class="mb-1">
          <span class="text-xl font-bold text-blue-600">
            R$ {{ product.price.toFixed(2).replace(".", ",") }}
          </span>
        </div>

        <!-- Parcelamento -->
        <div class="text-xs text-gray-600 mb-2">
          ou <span class="font-semibold">{{ installments }}x</span> de
          <span class="font-semibold text-green-600">
            R$ {{ installmentPrice }}
          </span>
        </div>

        <!-- Frete Grátis -->
        <div class="h-6 pt-2 border-t border-gray-100">
          <div
            v-if="product.price >= 99"
            class="flex items-center text-xs font-medium text-green-600"
          >
            <svg
              class="w-3.5 h-3.5 mr-1"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              />
            </svg>
            Frete Grátis
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useRouter } from "vue-router";
import { computed } from "vue";

interface Product {
  id: number;
  name: string;
  price: number;
  originalPrice?: number;
  discount?: boolean;
  image: string;
  colors?: string[];
  description?: string;
  isNew?: boolean;
  rating?: number;
  reviewCount?: number;
  stockQuantity?: number;
}

const props = defineProps<{
  product: Product;
}>();

const router = useRouter();

const goToProduct = () => {
  router.push(`/produto/${props.product.id}`);
};

const calculateDiscount = computed(() => {
  if (props.product.originalPrice && props.product.price) {
    const discount =
      ((props.product.originalPrice - props.product.price) /
        props.product.originalPrice) *
      100;
    return Math.round(discount);
  }
  return 0;
});

const installments = computed(() => {
  if (props.product.price >= 100) return 10;
  if (props.product.price >= 50) return 5;
  return 3;
});

const installmentPrice = computed(() => {
  const price = props.product.price / installments.value;
  return price.toFixed(2).replace(".", ",");
});

const previousImage = () => {
  console.log("Previous image");
};

const nextImage = () => {
  console.log("Next image");
};

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement;
  img.src =
    "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop";
};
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
