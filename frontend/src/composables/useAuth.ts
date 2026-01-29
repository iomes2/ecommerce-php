import { ref, computed } from "vue";

interface User {
  id: number;
  name: string;
  email: string;
  is_admin: boolean;
  created_at?: string;
}

interface AuthResponse {
  success: boolean;
  message: string;
  data?: {
    user: User;
    token: string;
    token_type: string;
    expires_in: number;
  };
  errors?: any;
}

const API_URL = "http://localhost:8000/api";

// Estado global compartilhado
const user = ref<User | null>(null);
const token = ref<string | null>(null);
const isLoading = ref(false);
const error = ref<string | null>(null);

// Inicializar do localStorage
const initAuth = () => {
  const storedToken = localStorage.getItem("auth_token");
  const storedUser = localStorage.getItem("auth_user");

  if (storedToken && storedUser) {
    token.value = storedToken;
    user.value = JSON.parse(storedUser);
  }
};

// Executar inicialização
initAuth();

export function useAuth() {
  const isAuthenticated = computed(() => !!token.value && !!user.value);
  const isAdmin = computed(() => user.value?.is_admin ?? false);
  const userName = computed(() => user.value?.name ?? "");

  const setAuthData = (authUser: User, authToken: string) => {
    user.value = authUser;
    token.value = authToken;
    localStorage.setItem("auth_token", authToken);
    localStorage.setItem("auth_user", JSON.stringify(authUser));
  };

  const clearAuthData = () => {
    user.value = null;
    token.value = null;
    localStorage.removeItem("auth_token");
    localStorage.removeItem("auth_user");
    // Não limpar carrinho - cada usuário tem seu próprio carrinho salvo
  };

  const login = async (
    email: string,
    password: string
  ): Promise<{ success: boolean; message: string }> => {
    isLoading.value = true;
    error.value = null;

    try {
      const response = await fetch(`${API_URL}/auth/login`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify({ email, password }),
      });

      const data: AuthResponse = await response.json();

      if (data.success && data.data) {
        setAuthData(data.data.user, data.data.token);
        return { success: true, message: data.message };
      } else {
        error.value = data.message || "Erro ao fazer login";
        return { success: false, message: error.value };
      }
    } catch (err) {
      error.value = "Erro de conexão com o servidor";
      console.error("Login error:", err);
      return { success: false, message: error.value };
    } finally {
      isLoading.value = false;
    }
  };

  const register = async (
    name: string,
    email: string,
    password: string,
    passwordConfirmation: string
  ): Promise<{ success: boolean; message: string }> => {
    isLoading.value = true;
    error.value = null;

    try {
      const response = await fetch(`${API_URL}/auth/register`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify({
          name,
          email,
          password,
          password_confirmation: passwordConfirmation,
        }),
      });

      const data: AuthResponse = await response.json();

      if (data.success && data.data) {
        setAuthData(data.data.user, data.data.token);
        return { success: true, message: data.message };
      } else {
        const errorMessage = data.errors
          ? Object.values(data.errors).flat().join(", ")
          : data.message || "Erro ao registrar";
        error.value = errorMessage;
        return { success: false, message: error.value };
      }
    } catch (err) {
      error.value = "Erro de conexão com o servidor";
      console.error("Register error:", err);
      return { success: false, message: error.value };
    } finally {
      isLoading.value = false;
    }
  };

  const logout = async (): Promise<void> => {
    isLoading.value = true;

    try {
      if (token.value) {
        await fetch(`${API_URL}/auth/logout`, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            Authorization: `Bearer ${token.value}`,
          },
        });
      }
    } catch (err) {
      console.error("Logout error:", err);
    } finally {
      clearAuthData();
      isLoading.value = false;
    }
  };

  const refreshToken = async (): Promise<boolean> => {
    if (!token.value) return false;

    try {
      const response = await fetch(`${API_URL}/auth/refresh`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          Authorization: `Bearer ${token.value}`,
        },
      });

      const data: AuthResponse = await response.json();

      if (data.success && data.data) {
        setAuthData(data.data.user, data.data.token);
        return true;
      } else {
        clearAuthData();
        return false;
      }
    } catch (err) {
      console.error("Refresh token error:", err);
      clearAuthData();
      return false;
    }
  };

  const getAuthHeaders = () => {
    return {
      "Content-Type": "application/json",
      Accept: "application/json",
      Authorization: `Bearer ${token.value}`,
    };
  };

  const updateUser = (updatedUser: User) => {
    user.value = updatedUser;
    localStorage.setItem("auth_user", JSON.stringify(updatedUser));
  };

  return {
    // Estado
    user: computed(() => user.value),
    token: computed(() => token.value),
    isAuthenticated,
    isAdmin,
    userName,
    isLoading: computed(() => isLoading.value),
    error: computed(() => error.value),

    // Métodos
    login,
    register,
    logout,
    refreshToken,
    getAuthHeaders,
    updateUser,
  };
}
