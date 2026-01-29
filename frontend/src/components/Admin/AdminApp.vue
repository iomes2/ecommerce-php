<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Show login form if not authenticated -->
    <LoginForm v-if="!isAuthenticated" @login="handleLogin" />

    <!-- Show admin panel if authenticated and user is admin -->
    <AdminPanel
      v-else-if="isAdmin"
      :user="currentUser"
      :token="token"
      @logout="handleLogout"
    />

    <!-- Show access denied if authenticated but not admin -->
    <div v-else class="min-h-screen flex items-center justify-center">
      <div class="text-center">
        <svg
          class="mx-auto h-24 w-24 text-red-500"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"
          />
        </svg>
        <h1 class="mt-4 text-3xl font-bold text-gray-900">Acesso Negado</h1>
        <p class="mt-2 text-gray-600">
          Você não tem privilégios de administrador.
        </p>
        <button
          @click="handleLogout"
          class="mt-4 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md"
        >
          Fazer logout
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from "vue";
import LoginForm from "./LoginForm.vue";
import AdminPanel from "./AdminPanel.vue";
import { validateToken } from "../../utils/api";

// State
const currentUser = ref<any>(null);
const token = ref<string>("");

// Computed
const isAuthenticated = computed(() => !!token.value && !!currentUser.value);
const isAdmin = computed(() => currentUser.value?.is_admin === true);

// Methods
const handleLogin = (user: any, authToken: string) => {
  console.log("handleLogin called with:", { user, authToken });
  currentUser.value = user;
  token.value = authToken;
  console.log("After login - currentUser:", currentUser.value);
  console.log("After login - isAdmin:", isAdmin.value);
  console.log("After login - isAuthenticated:", isAuthenticated.value);
};

const handleLogout = () => {
  currentUser.value = null;
  token.value = "";
  localStorage.removeItem("admin_token");
  localStorage.removeItem("admin_user");
};

const checkStoredAuth = async () => {
  const storedToken = localStorage.getItem("admin_token");
  const storedUser = localStorage.getItem("admin_user");

  if (storedToken && storedUser) {
    // Validate token with backend
    const userData = await validateToken(storedToken);

    if (userData && userData.is_admin) {
      token.value = storedToken;
      currentUser.value = userData;
      console.log("Token validated successfully, user:", userData);
    } else {
      console.log("Token validation failed or user is not admin");
      handleLogout();
    }
  }
};

// Lifecycle
onMounted(() => {
  checkStoredAuth();
});
</script>
