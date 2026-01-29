<template>
  <div class="space-y-6">
    <div class="flex justify-between items-center">
      <h2 class="text-2xl font-bold text-gray-900">Gerenciar Usuários</h2>
    </div>

    <!-- Users Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div v-if="loading" class="p-4 text-center">
        <div
          class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"
        ></div>
        <p class="mt-2 text-gray-600">Carregando usuários...</p>
      </div>

      <div v-else-if="users.length === 0" class="p-8 text-center text-gray-500">
        Nenhum usuário encontrado
      </div>

      <ul v-else class="divide-y divide-gray-200">
        <li v-for="user in users" :key="user.id" class="px-6 py-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
              <div class="flex-shrink-0">
                <div
                  class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center"
                >
                  <svg
                    class="h-6 w-6 text-gray-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                    />
                  </svg>
                </div>
              </div>
              <div>
                <h3 class="text-lg font-medium text-gray-900">
                  {{ user.name }}
                </h3>
                <p class="text-sm text-gray-500">{{ user.email }}</p>
                <div class="flex items-center space-x-4 mt-1">
                  <span
                    :class="[
                      'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                      user.is_admin
                        ? 'bg-purple-100 text-purple-800'
                        : 'bg-gray-100 text-gray-800',
                    ]"
                  >
                    {{ user.is_admin ? "Administrador" : "Usuário" }}
                  </span>
                  <span class="text-xs text-gray-500">
                    Membro depuis {{ formatDate(user.created_at) }}
                  </span>
                </div>
              </div>
            </div>

            <div class="flex items-center space-x-2">
              <button
                @click="toggleUserAdmin(user)"
                :class="[
                  'px-3 py-1 rounded-md text-sm font-medium',
                  user.is_admin
                    ? 'bg-red-100 text-red-800 hover:bg-red-200'
                    : 'bg-green-100 text-green-800 hover:bg-green-200',
                ]"
              >
                {{ user.is_admin ? "Remover Admin" : "Tornar Admin" }}
              </button>
            </div>
          </div>
        </li>
      </ul>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div
                class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center"
              >
                <svg
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"
                  />
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Total de Usuários
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ users.length }}
                </dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div
                class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center"
              >
                <svg
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                  />
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Administradores
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ adminCount }}
                </dd>
              </dl>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="p-5">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div
                class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center"
              >
                <svg
                  class="w-5 h-5 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                  />
                </svg>
              </div>
            </div>
            <div class="ml-5 w-0 flex-1">
              <dl>
                <dt class="text-sm font-medium text-gray-500 truncate">
                  Usuários Regulares
                </dt>
                <dd class="text-lg font-medium text-gray-900">
                  {{ regularUserCount }}
                </dd>
              </dl>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from "vue";

// Props
const props = defineProps<{
  token: string;
}>();

// State
const users = ref<any[]>([]);
const loading = ref(false);

// Computed
const adminCount = computed(() => users.value.filter((u) => u.is_admin).length);
const regularUserCount = computed(
  () => users.value.filter((u) => !u.is_admin).length
);

// Methods
const fetchUsers = async () => {
  loading.value = true;
  try {
    const response = await fetch("http://localhost:8000/api/admin/users", {
      headers: {
        Authorization: `Bearer ${props.token}`,
        Accept: "application/json",
      },
    });

    if (response.status === 401) {
      alert("Sessão expirada. Por favor, faça login novamente.");
      localStorage.removeItem("admin_token");
      localStorage.removeItem("admin_user");
      window.location.reload();
      return;
    }

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();
    if (data.success) {
      users.value = data.data || [];
    }
  } catch (error) {
    console.error("Error fetching users:", error);
    alert(
      "Erro ao carregar usuários. Verifique sua conexão e tente novamente."
    );
  } finally {
    loading.value = false;
  }
};

const toggleUserAdmin = async (user: any) => {
  try {
    const response = await fetch(
      `http://localhost:8000/api/admin/users/${user.id}/toggle-admin`,
      {
        method: "PUT",
        headers: {
          Authorization: `Bearer ${props.token}`,
          Accept: "application/json",
        },
      }
    );

    if (response.status === 401) {
      alert("Sessão expirada. Por favor, faça login novamente.");
      localStorage.removeItem("admin_token");
      localStorage.removeItem("admin_user");
      window.location.reload();
      return;
    }

    const data = await response.json();
    if (data.success) {
      // Update local state
      user.is_admin = !user.is_admin;
    } else {
      alert(
        "Erro ao alterar status do usuário: " +
          (data.message || "Erro desconhecido")
      );
    }
  } catch (error) {
    console.error("Error toggling user admin status:", error);
    alert("Erro ao alterar status do usuário");
  }
};

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString("pt-BR", {
    year: "numeric",
    month: "short",
    day: "numeric",
  });
};

// Lifecycle
onMounted(() => {
  fetchUsers();
});
</script>
