<template>
  <section
    class="relative w-full bg-gradient-to-br from-purple-600 via-blue-600 to-indigo-700 overflow-hidden"
  >
    <!-- Decorative Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
      <div
        class="absolute top-10 right-10 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"
      ></div>
      <div
        class="absolute bottom-10 left-10 w-96 h-96 bg-blue-300 opacity-10 rounded-full blur-3xl"
      ></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        <!-- Text Content -->
        <div class="text-white z-10">
          <h1 class="text-5xl md:text-6xl font-bold mb-4">
            {{ currentBanner.title }}
            <span
              class="block text-transparent bg-clip-text bg-gradient-to-r from-pink-300 to-purple-300"
            >
              {{ currentBanner.subtitle }}
            </span>
          </h1>

          <p class="text-xl md:text-2xl mb-8 text-purple-100">
            {{ currentBanner.description }}
          </p>

          <!-- Features -->
          <div class="flex flex-wrap gap-6 mb-8">
            <div class="flex items-center space-x-2">
              <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <svg
                  class="w-6 h-6 text-white"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                  <path
                    fill-rule="evenodd"
                    d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                    clip-rule="evenodd"
                  />
                </svg>
              </div>
              <span class="text-sm font-medium">12x no cartão</span>
            </div>

            <div class="flex items-center space-x-2">
              <div class="bg-white bg-opacity-20 rounded-lg p-2">
                <svg
                  class="w-6 h-6 text-white"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z"
                    clip-rule="evenodd"
                  />
                </svg>
              </div>
              <span class="text-sm font-medium">Frete Grátis</span>
            </div>

            <div class="flex items-center space-x-2">
              <div class="bg-pink-500 rounded-lg p-2">
                <svg
                  class="w-6 h-6 text-white"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                  />
                </svg>
              </div>
              <span class="text-sm font-medium">{{ currentBanner.badge }}</span>
            </div>
          </div>

          <button
            class="bg-white text-purple-600 px-8 py-4 rounded-full text-lg font-bold hover:bg-opacity-90 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105"
          >
            {{ currentBanner.cta }}
          </button>
        </div>

        <!-- Product Image -->
        <div class="relative z-10">
          <div class="relative">
            <!-- Decorative blob background -->
            <div class="absolute inset-0 flex items-center justify-center">
              <div
                class="w-full h-full bg-white opacity-20 rounded-full blur-2xl transform scale-90"
              ></div>
            </div>

            <!-- Product Image -->
            <div class="relative flex items-center justify-center">
              <img
                :src="currentBanner.productImage"
                :alt="currentBanner.title"
                class="w-full max-w-md h-auto drop-shadow-2xl transform hover:scale-105 transition-transform duration-300"
              />

              <!-- Price Badge -->
              <div
                class="absolute top-0 right-0 bg-white rounded-full p-6 shadow-2xl"
              >
                <p class="text-xs text-gray-600 mb-1">a partir de</p>
                <p
                  class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600"
                >
                  R$ {{ currentBanner.price }}
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide Indicators -->
      <div class="flex justify-center space-x-2 mt-8">
        <button
          v-for="(_, index) in banners"
          :key="index"
          @click="currentSlide = index"
          :class="[
            'w-2 h-2 rounded-full transition-all duration-300',
            currentSlide === index ? 'w-8 bg-white' : 'bg-white bg-opacity-50',
          ]"
        ></button>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from "vue";

interface Banner {
  title: string;
  subtitle: string;
  description: string;
  productImage: string;
  price: string;
  badge: string;
  cta: string;
}

const banners = ref<Banner[]>([
  {
    title: "Smart",
    subtitle: "Watches",
    description: "Incríveis",
    productImage:
      "https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500&h=500&fit=crop",
    price: "99",
    badge: "Promoção HazeMKT",
    cta: "EU QUERO!",
  },
  {
    title: "Fones",
    subtitle: "Bluetooth",
    description: "Sem Fio",
    productImage:
      "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&h=500&fit=crop",
    price: "149",
    badge: "Super Oferta",
    cta: "COMPRAR AGORA",
  },
  {
    title: "Eletrônicos",
    subtitle: "Premium",
    description: "Top de Linha",
    productImage:
      "https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=500&h=500&fit=crop",
    price: "299",
    badge: "Lançamento",
    cta: "VER MAIS",
  },
]);

const currentSlide = ref(0);
let interval: number | null = null;

const currentBanner = computed(() => banners.value[currentSlide.value]);

onMounted(() => {
  interval = setInterval(() => {
    currentSlide.value = (currentSlide.value + 1) % banners.value.length;
  }, 5000);
});

onUnmounted(() => {
  if (interval) clearInterval(interval);
});
</script>

<style scoped>
@keyframes float {
  0%,
  100% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-20px);
  }
}

.animate-float {
  animation: float 3s ease-in-out infinite;
}
</style>
