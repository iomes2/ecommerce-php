<template>
  <section class="relative w-full h-96 md:h-[500px] overflow-hidden">
    <!-- Slider Container -->
    <div class="relative w-full h-full">
      <!-- Banner Images -->
      <div
        v-for="(slide, index) in slides"
        :key="index"
        :class="[
          'absolute inset-0 w-full h-full transition-opacity duration-1000 ease-in-out',
          currentSlide === index ? 'opacity-100' : 'opacity-0',
        ]"
      >
        <!-- Banner Image -->
        <img
          :src="slide.image"
          :alt="`Banner promocional ${index + 1}`"
          class="w-full h-full object-cover cursor-pointer"
          @click="handleSlideClick(slide)"
        />
      </div>
    </div>

    <!-- Navigation Arrows -->
    <button
      @click="previousSlide"
      class="absolute left-4 top-1/2 transform -translate-y-1/2 z-20 bg-white bg-opacity-20 hover:bg-opacity-30 p-3 rounded-full transition-all duration-300 backdrop-blur-sm cursor-pointer"
      aria-label="Slide anterior"
    >
      <svg class="w-6 h-6" fill="black" viewBox="0 0 24 24">
        <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
      </svg>
    </button>

    <button
      @click="nextSlide"
      class="absolute right-4 top-1/2 transform -translate-y-1/2 z-20 bg-white bg-opacity-20 hover:bg-opacity-30 p-3 rounded-full transition-all duration-300 backdrop-blur-sm cursor-pointer"
      aria-label="Próximo slide"
    >
      <svg class="w-6 h-6" fill="black" viewBox="0 0 24 24">
        <path d="M8.59 16.59L10 18l6-6-6-6-1.41 1.41L13.17 12z" />
      </svg>
    </button>

    <!-- Dots Indicators -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20">
      <div class="flex space-x-3">
        <button
          v-for="(slide, index) in slides"
          :key="`dot-${index}`"
          @click="goToSlide(index)"
          :class="[
            'w-3 h-3 rounded-full transition-all duration-300 cursor-pointer',
            currentSlide === index
              ? 'bg-white scale-125'
              : 'bg-white bg-opacity-50 hover:bg-opacity-75',
          ]"
          :aria-label="`Ir para slide ${index + 1}`"
        ></button>
      </div>
    </div>

    <!-- Auto-play pause/play button -->
    <button
      @click="toggleAutoplay"
      class="absolute top-4 right-4 z-20 bg-white bg-opacity-20 hover:bg-opacity-30 text-white p-2 rounded-full transition-all duration-300 backdrop-blur-sm cursor-pointer"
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
          d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h8"
        ></path>
      </svg>
    </button>
  </section>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";

// Tipos
interface Slide {
  id: number;
  title: string;
  subtitle: string;
  image: string;
  primaryButton: string;
  secondaryButton?: string;
  primaryAction: string;
  secondaryAction?: string;
}

// Estado reativo
const currentSlide = ref(0);
const isAutoplay = ref(true);
const autoplayInterval = ref<number | null>(null);

// Dados dos slides (você pode substituir pelas suas imagens)
const slides = ref<Slide[]>([
  {
    id: 1,
    title: "Descubra Produtos Incríveis",
    subtitle:
      "Encontre tudo que você precisa com os melhores preços e qualidade",
    image:
      "https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80",
    primaryButton: "Comprar Agora",
    secondaryButton: "Ver Catálogo",
    primaryAction: "shop",
    secondaryAction: "catalog",
  },
  {
    id: 2,
    title: "Ofertas Especiais",
    subtitle: "Até 50% de desconto em produtos selecionados por tempo limitado",
    image:
      "https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80",
    primaryButton: "Ver Ofertas",
    secondaryButton: "Cadastrar-se",
    primaryAction: "offers",
    secondaryAction: "register",
  },
  {
    id: 3,
    title: "Tecnologia de Ponta",
    subtitle: "Os últimos lançamentos em eletrônicos e gadgets tecnológicos",
    image:
      "https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=2126&q=80",
    primaryButton: "Explorar Tech",
    secondaryButton: "Novidades",
    primaryAction: "tech",
    secondaryAction: "new",
  },
  {
    id: 4,
    title: "Entrega Rápida",
    subtitle:
      "Receba seus produtos em casa com frete grátis para compras acima de R$ 99",
    image:
      "https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80",
    primaryButton: "Comprar Agora",
    primaryAction: "shop",
  },
]);

// Métodos
const nextSlide = () => {
  currentSlide.value = (currentSlide.value + 1) % slides.value.length;
};

const previousSlide = () => {
  currentSlide.value =
    currentSlide.value === 0 ? slides.value.length - 1 : currentSlide.value - 1;
};

const goToSlide = (index: number) => {
  currentSlide.value = index;
};

const startAutoplay = () => {
  if (autoplayInterval.value) return;

  autoplayInterval.value = setInterval(() => {
    nextSlide();
  }, 5000); // Troca a cada 5 segundos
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

const handlePrimaryAction = (slide: Slide) => {
  console.log("Primary action:", slide.primaryAction, slide);
  // Implementar navegação baseada na ação
  switch (slide.primaryAction) {
    case "shop":
      // router.push('/produtos')
      break;
    case "offers":
      // router.push('/ofertas')
      break;
    case "tech":
      // router.push('/categoria/tecnologia')
      break;
    default:
      console.log("Ação não definida");
  }
};

const handleSecondaryAction = (slide: Slide) => {
  if (!slide.secondaryAction) return;

  console.log("Secondary action:", slide.secondaryAction, slide);
  // Implementar navegação baseada na ação
  switch (slide.secondaryAction) {
    case "catalog":
      // router.push('/catalogo')
      break;
    case "register":
      // router.push('/cadastro')
      break;
    case "new":
      // router.push('/novidades')
      break;
    default:
      console.log("Ação secundária não definida");
  }
};

const handleSlideClick = (slide: Slide) => {
  handlePrimaryAction(slide);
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

// Funções de hover podem ser implementadas depois se necessário
</script>

<style scoped>
/* Animações customizadas */
@keyframes fade-in-up {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fade-in-up 0.8s ease-out forwards;
}

.animation-delay-200 {
  animation-delay: 0.2s;
  opacity: 0;
}

.animation-delay-400 {
  animation-delay: 0.4s;
  opacity: 0;
}

/* Backdrop blur para navegadores que não suportam */
.backdrop-blur-sm {
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
}

/* Melhorar a transição dos slides */
.slide-transition {
  transition: all 1s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>
