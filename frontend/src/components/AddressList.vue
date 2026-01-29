<template>
  <div class="space-y-4">
    <div
      v-for="address in addresses"
      :key="address.id"
      class="bg-white border rounded-lg p-4 hover:shadow-md transition"
      :class="{ 'border-blue-500 border-2': address.is_default }"
    >
      <div class="flex items-start justify-between">
        <div class="flex-1">
          <!-- Label and Default Badge -->
          <div class="flex items-center space-x-2 mb-2">
            <h4 class="font-semibold text-gray-900">
              {{ address.label || "Endereço" }}
            </h4>
            <span
              v-if="address.is_default"
              class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
            >
              Padrão
            </span>
          </div>

          <!-- Address Details -->
          <div class="text-sm text-gray-600 space-y-1">
            <p>{{ address.street }}, {{ address.number }}</p>
            <p v-if="address.complement">{{ address.complement }}</p>
            <p>{{ address.neighborhood }}</p>
            <p>{{ address.city }} - {{ address.state }}</p>
            <p>CEP: {{ address.zip_code }}</p>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col space-y-2 ml-4 w-32">
          <!-- Set as Default Button -->
          <button
            v-if="!address.is_default"
            @click="$emit('set-default', address.id)"
            class="w-full inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 hover:border-blue-300 transition-all duration-200 cursor-pointer"
          >
            <svg
              class="w-3.5 h-3.5 mr-1 flex-shrink-0"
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
            <span class="whitespace-nowrap">Definir padrão</span>
          </button>

          <!-- Edit Button -->
          <button
            @click="$emit('edit', address)"
            class="w-full inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-gray-700 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 hover:border-gray-300 transition-all duration-200 cursor-pointer"
          >
            <svg
              class="w-3.5 h-3.5 mr-1 flex-shrink-0"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
              />
            </svg>
            <span>Editar</span>
          </button>

          <!-- Delete Button -->
          <button
            @click="$emit('delete', address.id)"
            class="w-full inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 hover:border-red-300 transition-all duration-200 cursor-pointer"
          >
            <svg
              class="w-3.5 h-3.5 mr-1 flex-shrink-0"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
              />
            </svg>
            <span>Excluir</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="addresses.length === 0" class="text-center py-8">
      <svg
        class="mx-auto h-12 w-12 text-gray-400"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
        />
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
        />
      </svg>
      <p class="mt-2 text-sm text-gray-500">Nenhum endereço cadastrado</p>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Address } from "@/composables/useAddress";

interface Props {
  addresses: Address[];
}

defineProps<Props>();

defineEmits<{
  edit: [address: Address];
  delete: [id: number];
  "set-default": [id: number];
}>();
</script>
