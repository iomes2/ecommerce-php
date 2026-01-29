import { ref, computed } from "vue";
import { useAuth } from "./useAuth";
import { authenticatedFetch } from "../utils/api";

interface CartItem {
  id: number;
  product_id: number;
  quantity: number;
  product: {
    id: number;
    name: string;
    price: number;
    image_url: string;
    stock_quantity: number;
  };
}

interface CartData {
  items: CartItem[];
  total: number;
  count: number;
}

const API_URL = "http://localhost:8000/api";

// Obter a chave de storage específica do usuário
const getCartStorageKey = (userId?: number): string => {
  return userId ? `ecommerce_cart_user_${userId}` : "ecommerce_cart_guest";
};

// Inicializar do localStorage
const loadCartFromStorage = (userId?: number): CartData => {
  try {
    const key = getCartStorageKey(userId);
    const stored = localStorage.getItem(key);
    if (stored) {
      const data = JSON.parse(stored);
      console.log(`Cart loaded from localStorage (${key}):`, data);
      return data;
    }
  } catch (error) {
    console.error("Error loading cart from localStorage:", error);
  }
  return { items: [], total: 0, count: 0 };
};

// Salvar no localStorage
const saveCartToStorage = (cartData: CartData, userId?: number): void => {
  try {
    const key = getCartStorageKey(userId);
    localStorage.setItem(key, JSON.stringify(cartData));
    console.log(`Cart saved to localStorage (${key}):`, cartData);
  } catch (error) {
    console.error("Error saving cart to localStorage:", error);
  }
};

// Limpar carrinho específico do localStorage
const clearCartFromStorage = (userId?: number): void => {
  try {
    const key = getCartStorageKey(userId);
    localStorage.removeItem(key);
    console.log(`Cart removed from localStorage (${key})`);
  } catch (error) {
    console.error("Error clearing cart from localStorage:", error);
  }
};

// Estado global do carrinho
const cart = ref<CartData>({ items: [], total: 0, count: 0 });
const isLoading = ref(false);
const error = ref<string | null>(null);

export function useCart() {
  const { isAuthenticated, user, token } = useAuth();

  const cartItems = computed(() => cart.value.items);
  const cartTotal = computed(() => cart.value.total);
  const cartCount = computed(() => cart.value.count);

  const fetchCart = async (): Promise<void> => {
    if (!isAuthenticated.value) {
      // Carregar carrinho de convidado do localStorage
      cart.value = loadCartFromStorage();
      return;
    }

    const userId = user.value?.id;

    isLoading.value = true;
    error.value = null;

    try {
      const response = await authenticatedFetch(
        `${API_URL}/cart`,
        token.value || "",
        {
          method: "GET",
        }
      );

      const data = await response.json();

      console.log("Cart API Response:", data);

      if (data.success) {
        cart.value = data.data;
        saveCartToStorage(cart.value, userId); // Salvar no localStorage do usuário
        console.log("Cart updated:", cart.value);
      } else {
        error.value = data.message || "Erro ao buscar carrinho";
      }
    } catch (err) {
      error.value = "Erro de conexão com o servidor";
      console.error("Fetch cart error:", err);
    } finally {
      isLoading.value = false;
    }
  };

  const addToCart = async (
    productId: number,
    quantity: number = 1
  ): Promise<{ success: boolean; message: string }> => {
    if (!isAuthenticated.value) {
      return {
        success: false,
        message: "Você precisa estar logado para adicionar ao carrinho",
      };
    }

    isLoading.value = true;
    error.value = null;

    try {
      const response = await authenticatedFetch(
        `${API_URL}/cart`,
        token.value || "",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            product_id: productId,
            quantity,
          }),
        }
      );

      const data = await response.json();

      if (data.success) {
        await fetchCart(); // Atualizar carrinho
        return { success: true, message: "Produto adicionado ao carrinho" };
      } else {
        error.value = data.message || "Erro ao adicionar ao carrinho";
        return { success: false, message: error.value || "Erro desconhecido" };
      }
    } catch (err) {
      error.value = "Erro de conexão com o servidor";
      console.error("Add to cart error:", err);
      return { success: false, message: error.value || "Erro desconhecido" };
    } finally {
      isLoading.value = false;
    }
  };

  const updateCartItem = async (
    itemId: number,
    quantity: number
  ): Promise<{ success: boolean; message: string }> => {
    if (!isAuthenticated.value) {
      return { success: false, message: "Você precisa estar logado" };
    }

    isLoading.value = true;
    error.value = null;

    try {
      const response = await authenticatedFetch(
        `${API_URL}/cart/${itemId}`,
        token.value || "",
        {
          method: "PUT",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({ quantity }),
        }
      );

      const data = await response.json();

      if (data.success) {
        await fetchCart(); // Atualizar carrinho
        return { success: true, message: "Quantidade atualizada" };
      } else {
        error.value = data.message || "Erro ao atualizar quantidade";
        return { success: false, message: error.value || "Erro desconhecido" };
      }
    } catch (err) {
      error.value = "Erro de conexão com o servidor";
      console.error("Update cart error:", err);
      return { success: false, message: error.value || "Erro desconhecido" };
    } finally {
      isLoading.value = false;
    }
  };

  const removeFromCart = async (
    itemId: number
  ): Promise<{ success: boolean; message: string }> => {
    if (!isAuthenticated.value) {
      return { success: false, message: "Você precisa estar logado" };
    }

    isLoading.value = true;
    error.value = null;

    try {
      const response = await authenticatedFetch(
        `${API_URL}/cart/${itemId}`,
        token.value || "",
        {
          method: "DELETE",
        }
      );

      const data = await response.json();

      if (data.success) {
        await fetchCart(); // Atualizar carrinho
        return { success: true, message: "Item removido do carrinho" };
      } else {
        error.value = data.message || "Erro ao remover item";
        return { success: false, message: error.value || "Erro desconhecido" };
      }
    } catch (err) {
      error.value = "Erro de conexão com o servidor";
      console.error("Remove from cart error:", err);
      return { success: false, message: error.value || "Erro desconhecido" };
    } finally {
      isLoading.value = false;
    }
  };

  const clearCart = () => {
    const userId = user.value?.id;
    cart.value = { items: [], total: 0, count: 0 };
    clearCartFromStorage(userId); // Limpar do localStorage do usuário específico
  };

  return {
    // Estado
    cartItems,
    cartTotal,
    cartCount,
    isLoading,
    error,

    // Métodos
    fetchCart,
    addToCart,
    updateCartItem,
    removeFromCart,
    clearCart,
  };
}
