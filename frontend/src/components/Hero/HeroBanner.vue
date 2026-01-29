<template>
  <section class="relative w-full h-96 md:h-[500px] overflow-hidden">
    <!-- Slider Container -->
    <div class="relative w-full h-full">
      <!-- Banner Images -->
      <div
        v-for="(banner, index) in banners"
        :key="index"
        :class="[
          'absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out',
          currentSlide === index ? 'opacity-100' : 'opacity-0',
        ]"
      >
        <!-- Banner Image -->
        <img
          :src="banner.image"
          :alt="banner.alt"
          class="w-full h-full object-cover "
          @click="handleBannerClick(banner)"
        />
      </div>
    </div>

    <!-- Navigation Arrows -->
    <button
      @click="previousSlide"
      class="arrow-button absolute left-4 top-1/2 transform -translate-y-1/2 z-20 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-full transition-all duration-300 backdrop-blur-sm cursor-pointer"
      aria-label="Banner anterior"
    >
      <svg class="w-6 h-6 text-black" fill="black" viewBox="0 0 24 24">
        <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
      </svg>
    </button>

    <button
      @click="nextSlide"
      class="arrow-button absolute right-4 top-1/2 transform -translate-y-1/2 z-20 bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-full transition-all duration-300 backdrop-blur-sm cursor-pointer"
      aria-label="Próximo banner"
    >
      <svg class="w-6 h-6 text-black" fill="black" viewBox="0 0 24 24">
        <path d="M8.59 16.59L10 18l6-6-6-6-1.41 1.41L13.17 12z" />
      </svg>
    </button>

    <!-- Dots Indicators -->
    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 z-20">
      <div class="flex space-x-3">
        <button
          v-for="(_, index) in banners"
          :key="`dot-${index}`"
          @click="goToSlide(index)"
          :class="[
            'w-3 h-3 rounded-full transition-all duration-300',
            currentSlide === index
              ? 'bg-white scale-125'
              : 'bg-white bg-opacity-50 hover:bg-opacity-75',
          ]"
          :aria-label="`Ir para banner ${index + 1}`"
        ></button>
      </div>
    </div>

    <!-- Auto-play pause/play button -->
    <!-- <button
      @click="toggleAutoplay"
      class="absolute top-4 right-4 z-20 bg-white bg-opacity-20 hover:bg-opacity-30 text-white p-2 rounded-full transition-all duration-300 backdrop-blur-sm"
      :aria-label="isAutoplay ? 'Pausar slideshow' : 'Iniciar slideshow'"
    >
      <svg
        v-if="isAutoplay"
        class="w-5 h-5"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M10 9v6m4-6v6"
        ></path>
      </svg>
      <svg
        v-else
        class="w-5 h-5"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"
        ></path>
      </svg>
    </button> -->
  </section>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";

// Tipos
interface Banner {
  id: number;
  image: string;
  link?: string;
  alt?: string;
}

// Estado reativo
const currentSlide = ref(0);
const isAutoplay = ref(true);
const autoplayInterval = ref<number | null>(null);

// Banners promocionais usando imagens locais
const banners = ref<Banner[]>([
  {
    id: 1,
    image: "/src/assets/Banner_top_1.jpeg",
    link: "/ofertas",
    alt: "Banner promocional 1",
  },
  {
    id: 2,
    image: "/src/assets/Banner_top_2.jpeg",
    link: "/produtos",
    alt: "Banner promocional 2",
  },
  {
    id: 3,
    image: "/src/assets/Banner_top_3.jpeg",
    link: "/categoria/especiais",
    alt: "Banner promocional 3",
  },
]);

// Métodos
const nextSlide = () => {
  currentSlide.value = (currentSlide.value + 1) % banners.value.length;
};

const previousSlide = () => {
  currentSlide.value =
    currentSlide.value === 0
      ? banners.value.length - 1
      : currentSlide.value - 1;
};

const goToSlide = (index: number) => {
  currentSlide.value = index;
};

const startAutoplay = () => {
  if (autoplayInterval.value) return;

  autoplayInterval.value = setInterval(() => {
    nextSlide();
  }, 4000); // Troca a cada 4 segundos
};

const stopAutoplay = () => {
  if (autoplayInterval.value) {
    clearInterval(autoplayInterval.value);
    autoplayInterval.value = null;
  }
};

const toggleAutoplay = () => {
  isAutoplay.value = !isAutoplay.value;

  if (isAutoplay.value) {
    startAutoplay();
  } else {
    stopAutoplay();
  }
};

const handleBannerClick = (banner: Banner) => {
  console.log("Banner clicado:", banner);
  if (banner.link) {
    // Aqui você pode implementar navegação
    // router.push(banner.link)
    console.log("Navegando para:", banner.link);
  }
};

// Lifecycle
onMounted(() => {
  if (isAutoplay.value) {
    startAutoplay();
  }
});

onUnmounted(() => {
  stopAutoplay();
});
</script>

<style scoped>
/* Backdrop blur para navegadores que não suportam */
.backdrop-blur-sm {
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
}

/* Garantir que as imagens carregem suavemente */
img {
  transition: opacity 0.3s ease-in-out;
}

/* Hover effects nos controles */
button:hover {
  transform: scale(1.05);
}

/* Garantir que os ícones das setas sejam visíveis */
.arrow-button {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 48px;
  height: 48px;
}

.arrow-button svg {
  color: black;
  fill: black;
}
</style>
