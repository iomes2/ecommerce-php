<template>
  <div class="space-y-4">
    <!-- Seletor de Endereço Existente -->
    <div v-if="savedAddresses.length > 0">
      <label class="block text-sm font-semibold text-gray-700 mb-3">
        Escolha um endereço salvo
      </label>
      <div class="space-y-2">
        <div
          v-for="address in savedAddresses"
          :key="address.id"
          @click="selectAddress(address)"
          class="relative border-2 rounded-lg p-3 cursor-pointer transition-all duration-200"
          :class="
            selectedAddressId === address.id && !showNewAddressForm
              ? 'border-blue-500 bg-blue-50'
              : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50'
          "
        >
          <div class="flex items-start justify-between gap-3">
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 mb-1">
                <span class="font-medium text-sm text-gray-900 truncate">
                  {{ address.label || "Endereço" }}
                </span>
                <span
                  v-if="address.is_default"
                  class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 flex-shrink-0"
                >
                  Padrão
                </span>
              </div>
              <p class="text-xs text-gray-600 leading-relaxed">
                {{ address.street }}, {{ address.number }}
                <span v-if="address.complement"
                  >- {{ address.complement }}</span
                >
                <br />
                {{ address.neighborhood }}, {{ address.city }}/{{
                  address.state
                }}
                - CEP {{ address.zip_code }}
              </p>
            </div>
            <div
              v-if="selectedAddressId === address.id && !showNewAddressForm"
              class="flex items-center justify-center w-5 h-5 bg-blue-500 rounded-full flex-shrink-0"
            >
              <svg
                class="w-3 h-3 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="3"
                  d="M5 13l4 4L19 7"
                />
              </svg>
            </div>
          </div>
        </div>
      </div>

      <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
          <div class="w-full border-t border-gray-300"></div>
        </div>
        <div class="relative flex justify-center text-sm">
          <span class="px-4 bg-white text-gray-500">ou</span>
        </div>
      </div>
    </div>

    <!-- Botão para adicionar novo endereço -->
    <button
      v-if="!showNewAddressForm"
      @click="useNewAddress"
      type="button"
      class="w-full py-3 px-4 border-2 border-dashed border-gray-300 rounded-xl text-gray-600 hover:border-blue-500 hover:text-blue-600 transition-all duration-200 flex items-center justify-center gap-2 font-medium"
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
          d="M12 4v16m8-8H4"
        />
      </svg>
      Usar um novo endereço
    </button>

    <!-- Formulário de novo endereço (embutido) -->
    <div v-else class="border-2 border-blue-200 rounded-xl p-6 bg-blue-50">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Novo Endereço</h3>
        <button
          v-if="savedAddresses.length > 0"
          @click="cancelNewAddress"
          type="button"
          class="text-sm text-gray-600 hover:text-gray-800"
        >
          Cancelar
        </button>
      </div>

      <slot name="form"></slot>

      <!-- Opção de salvar endereço -->
      <div class="mt-4 flex items-center">
        <input
          v-model="saveAddress"
          type="checkbox"
          id="save_address"
          class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
        />
        <label for="save_address" class="ml-2 text-sm text-gray-700">
          Salvar este endereço para futuras compras
        </label>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onMounted } from "vue";
import type { Address } from "@/composables/useAddress";

interface Props {
  addresses: Address[];
  modelValue?: number | null;
  saveNewAddress?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  saveNewAddress: false,
});

const emit = defineEmits<{
  "update:modelValue": [value: number | null];
  "update:saveNewAddress": [value: boolean];
  "new-address": [];
}>();

const selectedAddressId = ref<number | null>(props.modelValue || null);
const showNewAddressForm = ref(false);
const saveAddress = ref(false);
const savedAddresses = ref<Address[]>(props.addresses);

// Selecionar endereço padrão automaticamente
onMounted(() => {
  if (savedAddresses.value.length > 0 && !selectedAddressId.value) {
    const defaultAddress = savedAddresses.value.find((a) => a.is_default);
    if (defaultAddress) {
      selectAddress(defaultAddress);
    }
  }
});

watch(
  () => props.addresses,
  (newAddresses) => {
    savedAddresses.value = newAddresses;

    // Se tinha um endereço selecionado e ele não existe mais
    if (
      selectedAddressId.value &&
      !newAddresses.find((a) => a.id === selectedAddressId.value)
    ) {
      selectedAddressId.value = null;
      emit("update:modelValue", null);
    }
  }
);

watch(
  () => props.modelValue,
  (newValue) => {
    selectedAddressId.value = newValue || null;
  }
);

watch(saveAddress, (newValue) => {
  console.log("💾 Checkbox save_address mudou para:", newValue);
  emit("update:saveNewAddress", newValue);
});

// Sincronizar prop com estado interno
watch(
  () => props.saveNewAddress,
  (newValue) => {
    saveAddress.value = newValue;
  }
);

const selectAddress = (address: Address) => {
  selectedAddressId.value = address.id;
  showNewAddressForm.value = false;
  saveAddress.value = false;
  emit("update:modelValue", address.id);
};

const useNewAddress = () => {
  showNewAddressForm.value = true;
  selectedAddressId.value = null;
  emit("update:modelValue", null);
  emit("new-address");
};

const cancelNewAddress = () => {
  showNewAddressForm.value = false;
  saveAddress.value = false;

  // Se tinha um endereço salvo, voltar para ele
  if (savedAddresses.value.length > 0) {
    const defaultAddress =
      savedAddresses.value.find((a) => a.is_default) || savedAddresses.value[0];
    selectAddress(defaultAddress);
  }
};

// Expor para o pai
defineExpose({
  showNewAddressForm,
});
</script>
