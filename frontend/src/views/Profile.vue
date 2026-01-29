<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Meu Perfil</h1>
        <p class="mt-2 text-sm text-gray-600">
          Gerencie suas informações pessoais
        </p>
      </div>

      <!-- Profile Card -->
      <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- User Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-8">
          <div class="flex items-center space-x-4">
            <div
              class="w-20 h-20 rounded-full bg-white flex items-center justify-center text-blue-600 font-bold text-3xl shadow-lg"
            >
              {{ userInitial }}
            </div>
            <div class="text-white">
              <h2 class="text-2xl font-bold">{{ user?.name }}</h2>
              <p class="text-blue-100">{{ user?.email }}</p>
              <span
                v-if="user?.is_admin"
                class="inline-flex items-center mt-2 px-3 py-1 rounded-full text-xs font-medium bg-yellow-400 text-yellow-900"
              >
                <svg
                  class="w-4 h-4 mr-1"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd"
                  />
                </svg>
                Administrador
              </span>
            </div>
          </div>
        </div>

        <!-- Profile Information -->
        <div class="px-6 py-8">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div>
              <label
                for="name"
                class="block text-sm font-medium text-gray-700 mb-2"
              >
                Nome Completo
              </label>
              <input
                v-model="formData.name"
                type="text"
                id="name"
                :class="[
                  'w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent',
                  !isEditing ? 'bg-gray-50' : '',
                ]"
                :disabled="!isEditing"
              />
            </div>

            <!-- Email -->
            <div>
              <label
                for="email"
                class="block text-sm font-medium text-gray-700 mb-2"
              >
                E-mail
              </label>
              <input
                v-model="formData.email"
                type="email"
                id="email"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50"
                disabled
              />
              <p class="mt-1 text-xs text-gray-500">
                O e-mail não pode ser alterado
              </p>
            </div>

            <!-- Member Since -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Membro desde
              </label>
              <div class="px-4 py-2 bg-gray-50 rounded-lg text-gray-600">
                {{ formatDate(user?.created_at) }}
              </div>
            </div>

            <!-- Total Orders -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Total de Pedidos
              </label>
              <div class="px-4 py-2 bg-gray-50 rounded-lg text-gray-600">
                {{ totalOrders }} pedido{{ totalOrders !== 1 ? "s" : "" }}
              </div>
            </div>
          </div>

          <!-- Password Section -->
          <div v-if="isEditing" class="mt-8 pt-8 border-t border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
              Alterar Senha
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label
                  for="current_password"
                  class="block text-sm font-medium text-gray-700 mb-2"
                >
                  Senha Atual
                </label>
                <input
                  v-model="formData.current_password"
                  type="password"
                  id="current_password"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Digite sua senha atual"
                />
              </div>

              <div>
                <label
                  for="new_password"
                  class="block text-sm font-medium text-gray-700 mb-2"
                >
                  Nova Senha
                </label>
                <input
                  v-model="formData.new_password"
                  type="password"
                  id="new_password"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Digite a nova senha"
                />
              </div>

              <div class="md:col-span-2">
                <label
                  for="new_password_confirmation"
                  class="block text-sm font-medium text-gray-700 mb-2"
                >
                  Confirmar Nova Senha
                </label>
                <input
                  v-model="formData.new_password_confirmation"
                  type="password"
                  id="new_password_confirmation"
                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Confirme a nova senha"
                />
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="mt-8 flex justify-end space-x-4">
            <button
              v-if="!isEditing"
              @click="startEditing"
              class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium cursor-pointer"
            >
              Editar Perfil
            </button>
            <template v-else>
              <button
                @click="cancelEditing"
                class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium cursor-pointer"
              >
                Cancelar
              </button>
              <button
                @click="saveProfile"
                :disabled="isSaving"
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
              >
                {{ isSaving ? "Salvando..." : "Salvar Alterações" }}
              </button>
            </template>
          </div>

          <!-- Success/Error Messages -->
          <div v-if="successMessage" class="mt-4">
            <div
              class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center"
            >
              <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path
                  fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                  clip-rule="evenodd"
                />
              </svg>
              {{ successMessage }}
            </div>
          </div>

          <div v-if="errorMessage" class="mt-4">
            <div
              class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center"
            >
              <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path
                  fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                  clip-rule="evenodd"
                />
              </svg>
              {{ errorMessage }}
            </div>
          </div>
        </div>
      </div>

      <!-- Addresses Section -->
      <div class="mt-8 bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
          <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-white">Meus Endereços</h2>
            <button
              v-if="!showAddressForm"
              @click="showAddressForm = true"
              class="bg-white text-green-700 px-4 py-2 rounded-lg hover:bg-green-50 transition font-medium text-sm"
            >
              + Adicionar Endereço
            </button>
          </div>
        </div>

        <div class="px-6 py-8">
          <!-- Address Form -->
          <div v-if="showAddressForm" class="mb-6">
            <AddressForm
              :address="editingAddress"
              :loading="addressLoading"
              @submit="handleAddressSubmit"
              @cancel="cancelAddressForm"
            />
          </div>

          <!-- Address List -->
          <AddressList
            v-else
            :addresses="addresses"
            @edit="editAddress"
            @delete="deleteAddress"
            @set-default="setDefaultAddress"
          />
        </div>
      </div>

      <!-- Quick Links -->
      <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <router-link
          to="/meus-pedidos"
          class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow"
        >
          <div class="flex items-center space-x-4">
            <div
              class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center"
            >
              <svg
                class="w-6 h-6 text-blue-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                />
              </svg>
            </div>
            <div>
              <h3 class="font-semibold text-gray-900">Meus Pedidos</h3>
              <p class="text-sm text-gray-600">Ver histórico de compras</p>
            </div>
          </div>
        </router-link>

        <router-link
          to="/"
          class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow"
        >
          <div class="flex items-center space-x-4">
            <div
              class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center"
            >
              <svg
                class="w-6 h-6 text-green-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"
                />
              </svg>
            </div>
            <div>
              <h3 class="font-semibold text-gray-900">Continuar Comprando</h3>
              <p class="text-sm text-gray-600">Ver produtos</p>
            </div>
          </div>
        </router-link>

        <button
          @click="handleLogout"
          class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow text-left cursor-pointer"
        >
          <div class="flex items-center space-x-4">
            <div
              class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center"
            >
              <svg
                class="w-6 h-6 text-red-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                />
              </svg>
            </div>
            <div>
              <h3 class="font-semibold text-gray-900">Sair da Conta</h3>
              <p class="text-sm text-gray-600">Fazer logout</p>
            </div>
          </div>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from "vue";
import { useAuth } from "@/composables/useAuth";
import { useAddress } from "@/composables/useAddress";
import type { Address } from "@/composables/useAddress";
import { useRouter } from "vue-router";
import api from "@/utils/api";
import AddressList from "@/components/AddressList.vue";
import AddressForm from "@/components/AddressForm.vue";

const router = useRouter();
const { user, logout, updateUser } = useAuth();
const {
  addresses,
  loading: addressLoading,
  fetchAddresses,
  createAddress,
  updateAddress,
  deleteAddress: removeAddress,
  setDefaultAddress: setDefault,
} = useAddress();

const isEditing = ref(false);
const isSaving = ref(false);
const successMessage = ref("");
const errorMessage = ref("");
const totalOrders = ref(0);
const showAddressForm = ref(false);
const editingAddress = ref<Address | undefined>(undefined);

const formData = ref({
  name: "",
  email: "",
  current_password: "",
  new_password: "",
  new_password_confirmation: "",
});

const userInitial = computed(() => {
  return user.value?.name?.charAt(0).toUpperCase() || "U";
});

const startEditing = () => {
  isEditing.value = true;
  formData.value.name = user.value?.name || "";
  formData.value.email = user.value?.email || "";
  successMessage.value = "";
  errorMessage.value = "";
};

const cancelEditing = () => {
  isEditing.value = false;
  formData.value = {
    name: "",
    email: "",
    current_password: "",
    new_password: "",
    new_password_confirmation: "",
  };
  successMessage.value = "";
  errorMessage.value = "";
};

const saveProfile = async () => {
  isSaving.value = true;
  successMessage.value = "";
  errorMessage.value = "";

  try {
    const updateData: any = {
      name: formData.value.name,
    };

    // Only include password fields if user is changing password
    if (formData.value.new_password) {
      if (
        formData.value.new_password !== formData.value.new_password_confirmation
      ) {
        errorMessage.value = "As senhas não coincidem";
        isSaving.value = false;
        return;
      }

      if (formData.value.new_password.length < 6) {
        errorMessage.value = "A nova senha deve ter pelo menos 6 caracteres";
        isSaving.value = false;
        return;
      }

      if (!formData.value.current_password) {
        errorMessage.value =
          "Digite sua senha atual para confirmar a alteração";
        isSaving.value = false;
        return;
      }

      updateData.current_password = formData.value.current_password;
      updateData.password = formData.value.new_password;
      updateData.password_confirmation =
        formData.value.new_password_confirmation;
    }

    console.log("🔍 Dados sendo enviados:", updateData);

    const response = await api.put("/auth/update-profile", updateData);

    console.log("✅ Resposta do servidor:", response);

    if (response.data.user) {
      // Update user in auth store
      updateUser(response.data.user);
    }

    successMessage.value = "Perfil atualizado com sucesso!";
    isEditing.value = false;

    // Clear password fields
    formData.value.current_password = "";
    formData.value.new_password = "";
    formData.value.new_password_confirmation = "";

    // Clear success message after 3 seconds
    setTimeout(() => {
      successMessage.value = "";
    }, 3000);
  } catch (error: any) {
    console.error("❌ Erro ao atualizar perfil:", error);

    // Check for validation errors
    if (error.response?.data?.errors) {
      const errors = error.response.data.errors;
      const errorMessages = Object.values(errors).flat();
      errorMessage.value = errorMessages.join(", ");
    } else {
      errorMessage.value =
        error.response?.data?.message ||
        "Erro ao atualizar perfil. Tente novamente.";
    }
  } finally {
    isSaving.value = false;
  }
};

const formatDate = (dateString?: string) => {
  if (!dateString) return "N/A";
  const date = new Date(dateString);
  return date.toLocaleDateString("pt-BR", {
    year: "numeric",
    month: "long",
    day: "numeric",
  });
};

const handleLogout = async () => {
  await logout();
  router.push("/login");
};

const fetchOrdersCount = async () => {
  try {
    const response = await api.get("/orders");
    // A resposta vem em formato: { success: true, data: [pedidos...] }
    totalOrders.value = response.data.data?.length || 0;
  } catch (error) {
    console.error("Erro ao buscar pedidos:", error);
    totalOrders.value = 0;
  }
};

// Address Functions
const handleAddressSubmit = async (addressData: any) => {
  try {
    console.log("🔍 Dados do endereço a serem enviados:", addressData);

    if (editingAddress.value) {
      await updateAddress(editingAddress.value.id, addressData);
      successMessage.value = "Endereço atualizado com sucesso!";
    } else {
      await createAddress(addressData);
      successMessage.value = "Endereço adicionado com sucesso!";
    }

    cancelAddressForm();

    setTimeout(() => {
      successMessage.value = "";
    }, 3000);
  } catch (error: any) {
    console.error("❌ Erro ao salvar endereço:", error);

    // Pegar mensagem de erro detalhada
    if (error.response?.data?.errors) {
      const errors = error.response.data.errors;
      const errorMessages = Object.values(errors).flat().join(", ");
      errorMessage.value = errorMessages;
    } else {
      errorMessage.value =
        error.response?.data?.message || "Erro ao salvar endereço";
    }

    // Limpar erro após 5 segundos
    setTimeout(() => {
      errorMessage.value = "";
    }, 5000);
  }
};

const editAddress = (address: Address) => {
  editingAddress.value = address;
  showAddressForm.value = true;
};

const deleteAddress = async (id: number) => {
  if (confirm("Tem certeza que deseja excluir este endereço?")) {
    try {
      await removeAddress(id);
      successMessage.value = "Endereço excluído com sucesso!";
      setTimeout(() => {
        successMessage.value = "";
      }, 3000);
    } catch (error: any) {
      errorMessage.value =
        error.response?.data?.message || "Erro ao excluir endereço";
    }
  }
};

const setDefaultAddress = async (id: number) => {
  try {
    await setDefault(id);
    successMessage.value = "Endereço padrão atualizado!";
    setTimeout(() => {
      successMessage.value = "";
    }, 3000);
  } catch (error: any) {
    errorMessage.value =
      error.response?.data?.message || "Erro ao definir endereço padrão";
  }
};

const cancelAddressForm = () => {
  showAddressForm.value = false;
  editingAddress.value = undefined;
};

onMounted(() => {
  if (user.value) {
    formData.value.name = user.value.name;
    formData.value.email = user.value.email;
    fetchOrdersCount();
    fetchAddresses();
  }
});
</script>
