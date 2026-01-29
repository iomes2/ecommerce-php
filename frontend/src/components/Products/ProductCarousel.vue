<template>
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex justify-between items-center mb-8">
      <h2 class="text-2xl font-bold text-gray-900">{{ title }}</h2>
      <a
        href="#"
        class="text-sm text-blue-600 hover:text-blue-700 font-medium cursor-pointer"
        >View all</a
      >
    </div>

    <div class="relative">
      <!-- Navigation Buttons -->
      <button
        class="absolute -left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
        @click="scrollLeft"
        :disabled="scrollPosition <= 0"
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
            d="M15 19l-7-7 7-7"
          />
        </svg>
      </button>

      <button
        class="absolute -right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
        @click="scrollRight"
        :disabled="scrollPosition >= maxScroll"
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
            d="M9 5l7 7-7 7"
          />
        </svg>
      </button>

      <!-- Products Grid -->
      <div
        ref="carouselContainer"
        class="overflow-x-auto scrollbar-hide scroll-smooth"
        @scroll="updateScrollPosition"
      >
        <div
          class="grid grid-flow-col auto-cols-[calc(50%-0.5rem)] md:auto-cols-[calc(33.333%-0.75rem)] lg:auto-cols-[calc(25%-0.875rem)] gap-4"
        >
          <ProductCard
            v-for="product in products"
            :key="product.id"
            :product="product"
          />
        </div>
      </div>

      <!-- Dots Indicator -->
      <div class="flex justify-center gap-2 mt-6">
        <button
          v-for="(_dot, index) in dotsCount"
          :key="index"
          :class="[
            'w-2 h-2 rounded-full transition-colors cursor-pointer',
            currentDot === index ? 'bg-orange-500' : 'bg-gray-300',
          ]"
          @click="scrollToDot(index)"
        ></button>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";
import ProductCard from "./ProductCard.vue";

interface Product {
  id: number;
  name: string;
  price: number;
  originalPrice?: number;
  discount?: boolean;
  image: string;
  colors: string[];
}

defineProps<{
  title: string;
  products: Product[];
}>();

const carouselContainer = ref<HTMLElement | null>(null);
const scrollPosition = ref(0);
const maxScroll = ref(0);
const dotsCount = ref(3);
const currentDot = ref(0);

const updateScrollPosition = () => {
  if (carouselContainer.value) {
    scrollPosition.value = carouselContainer.value.scrollLeft;
    maxScroll.value =
      carouselContainer.value.scrollWidth - carouselContainer.value.clientWidth;

    // Update current dot based on scroll position
    const scrollPercent = scrollPosition.value / maxScroll.value;
    currentDot.value = Math.round(scrollPercent * (dotsCount.value - 1));
  }
};

const scrollLeft = () => {
  if (carouselContainer.value) {
    const scrollAmount = carouselContainer.value.clientWidth;
    carouselContainer.value.scrollBy({
      left: -scrollAmount,
      behavior: "smooth",
    });
  }
};

const scrollRight = () => {
  if (carouselContainer.value) {
    const scrollAmount = carouselContainer.value.clientWidth;
    carouselContainer.value.scrollBy({
      left: scrollAmount,
      behavior: "smooth",
    });
  }
};

const scrollToDot = (index: number) => {
  if (carouselContainer.value) {
    const scrollAmount = (maxScroll.value / (dotsCount.value - 1)) * index;
    carouselContainer.value.scrollTo({
      left: scrollAmount,
      behavior: "smooth",
    });
  }
};

onMounted(() => {
  if (carouselContainer.value) {
    maxScroll.value =
      carouselContainer.value.scrollWidth - carouselContainer.value.clientWidth;
  }
});
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}

.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
