<template>
  <div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">
      {{ isEditing ? "Editar Endereço" : "Novo Endereço" }}
    </h3>

    <form @submit.prevent="handleSubmit" class="space-y-4">
      <!-- Label -->
      <div>
        <label for="label" class="block text-sm font-medium text-gray-700 mb-1">
          Nome do Endereço (opcional)
        </label>
        <input
          v-model="form.label"
          type="text"
          id="label"
          placeholder="Ex: Casa, Trabalho, etc."
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        />
      </div>

      <!-- CEP -->
      <div>
        <label
          for="zip_code"
          class="block text-sm font-medium text-gray-700 mb-1"
        >
          CEP <span class="text-red-500">*</span>
        </label>
        <input
          v-model="form.zip_code"
          type="text"
          id="zip_code"
          placeholder="00000-000"
          maxlength="9"
          required
          @blur="searchCEP"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        />
      </div>

      <!-- Street and Number -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2">
          <label
            for="street"
            class="block text-sm font-medium text-gray-700 mb-1"
          >
            Rua <span class="text-red-500">*</span>
          </label>
          <input
            v-model="form.street"
            type="text"
            id="street"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          />
        </div>
        <div>
          <label
            for="number"
            class="block text-sm font-medium text-gray-700 mb-1"
          >
            Número <span class="text-red-500">*</span>
          </label>
          <input
            v-model="form.number"
            type="text"
            id="number"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          />
        </div>
      </div>

      <!-- Complement -->
      <div>
        <label
          for="complement"
          class="block text-sm font-medium text-gray-700 mb-1"
        >
          Complemento
        </label>
        <input
          v-model="form.complement"
          type="text"
          id="complement"
          placeholder="Apto, Bloco, etc."
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        />
      </div>

      <!-- Neighborhood -->
      <div>
        <label
          for="neighborhood"
          class="block text-sm font-medium text-gray-700 mb-1"
        >
          Bairro <span class="text-red-500">*</span>
        </label>
        <input
          v-model="form.neighborhood"
          type="text"
          id="neighborhood"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        />
      </div>

      <!-- City and State -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2">
          <label
            for="city"
            class="block text-sm font-medium text-gray-700 mb-1"
          >
            Cidade <span class="text-red-500">*</span>
          </label>
          <input
            v-model="form.city"
            type="text"
            id="city"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          />
        </div>
        <div>
          <label
            for="state"
            class="block text-sm font-medium text-gray-700 mb-1"
          >
            UF <span class="text-red-500">*</span>
          </label>
          <input
            v-model="form.state"
            type="text"
            id="state"
            maxlength="2"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent uppercase"
          />
        </div>
      </div>

      <!-- Is Default -->
      <div class="flex items-center">
        <input
          v-model="form.is_default"
          type="checkbox"
          id="is_default"
          class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
        />
        <label for="is_default" class="ml-2 text-sm text-gray-700">
          Definir como endereço padrão
        </label>
      </div>

      <!-- Actions -->
      <div class="flex space-x-3 pt-4">
        <button
          type="submit"
          :disabled="loading"
          class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition disabled:bg-gray-400 disabled:cursor-not-allowed"
        >
          {{
            loading
              ? "Salvando..."
              : isEditing
              ? "Salvar Alterações"
              : "Adicionar Endereço"
          }}
        </button>
        <button
          type="button"
          @click="$emit('cancel')"
          class="flex-1 bg-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-300 transition"
        >
          Cancelar
        </button>
      </div>
    </form>
  </div>
</template>

<script setup lang="ts">
import { ref, watch } from "vue";
import type { Address, AddressForm } from "@/composables/useAddress";

interface Props {
  address?: Address;
  loading?: boolean;
}

const props = defineProps<Props>();
const emit = defineEmits<{
  submit: [data: AddressForm];
  cancel: [];
}>();

const isEditing = ref(!!props.address);

const form = ref({
  label: props.address?.label || "",
  street: props.address?.street || "",
  number: props.address?.number || "",
  complement: props.address?.complement || "",
  neighborhood: props.address?.neighborhood || "",
  city: props.address?.city || "",
  state: props.address?.state || "",
  zip_code: props.address?.zip_code || "",
  is_default: props.address?.is_default || false,
});

watch(
  () => props.address,
  (newAddress) => {
    if (newAddress) {
      isEditing.value = true;
      form.value = {
        label: newAddress.label || "",
        street: newAddress.street,
        number: newAddress.number,
        complement: newAddress.complement || "",
        neighborhood: newAddress.neighborhood,
        city: newAddress.city,
        state: newAddress.state,
        zip_code: newAddress.zip_code,
        is_default: newAddress.is_default,
      };
    }
  }
);

const searchCEP = async () => {
  const cep = form.value.zip_code.replace(/\D/g, "");

  if (cep.length !== 8) return;

  try {
    const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
    const data = await response.json();

    if (!data.erro) {
      form.value.street = data.logradouro || "";
      form.value.neighborhood = data.bairro || "";
      form.value.city = data.localidade || "";
      form.value.state = data.uf || "";
    }
  } catch (error) {
    console.error("Erro ao buscar CEP:", error);
  }
};

const handleSubmit = () => {
  // Converter o reactive object para um objeto plain
  const plainData = {
    label: form.value.label || undefined,
    street: form.value.street,
    number: form.value.number,
    complement: form.value.complement || undefined,
    neighborhood: form.value.neighborhood,
    city: form.value.city,
    state: form.value.state,
    zip_code: form.value.zip_code,
    is_default: form.value.is_default,
  };

  console.log("📝 Form data antes de enviar:", plainData);
  emit("submit", plainData);
};
</script>
