import { ref } from "vue";
import api from "@/utils/api";

export interface Address {
  id: number;
  user_id: number;
  label?: string;
  street: string;
  number: string;
  complement?: string;
  neighborhood: string;
  city: string;
  state: string;
  zip_code: string;
  is_default: boolean;
  created_at: string;
  updated_at: string;
}

export interface AddressForm {
  label?: string;
  street: string;
  number: string;
  complement?: string;
  neighborhood: string;
  city: string;
  state: string;
  zip_code: string;
  is_default?: boolean;
}

const addresses = ref<Address[]>([]);
const loading = ref(false);
const error = ref<string | null>(null);

export function useAddress() {
  const fetchAddresses = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await api.get("/addresses");
      if (response.data.success) {
        addresses.value = response.data.data;
      }
    } catch (err: any) {
      error.value = err.response?.data?.message || "Erro ao carregar endereços";
      console.error("Erro ao buscar endereços:", err);
    } finally {
      loading.value = false;
    }
  };

  const createAddress = async (addressData: AddressForm) => {
    loading.value = true;
    error.value = null;
    try {
      // Garantir que estamos enviando um objeto plain
      const plainData = {
        label: addressData.label || undefined,
        street: addressData.street,
        number: addressData.number,
        complement: addressData.complement || undefined,
        neighborhood: addressData.neighborhood,
        city: addressData.city,
        state: addressData.state,
        zip_code: addressData.zip_code,
        is_default: addressData.is_default || false,
      };

      console.log("📤 Enviando endereço:", plainData);
      const response = await api.post("/addresses", plainData);
      console.log("✅ Resposta:", response.data);
      if (response.data.success) {
        addresses.value.push(response.data.data);
        return response.data.data;
      }
    } catch (err: any) {
      console.error("❌ Erro completo:", err);
      console.error("❌ Response data:", err.response?.data);
      error.value = err.response?.data?.message || "Erro ao criar endereço";

      // Mostrar erros de validação se existirem
      if (err.response?.data?.errors) {
        const validationErrors = Object.values(err.response.data.errors)
          .flat()
          .join(", ");
        error.value = validationErrors;
      }

      throw err;
    } finally {
      loading.value = false;
    }
  };

  const updateAddress = async (
    id: number,
    addressData: Partial<AddressForm>
  ) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await api.put(`/addresses/${id}`, addressData);
      if (response.data.success) {
        const index = addresses.value.findIndex((a) => a.id === id);
        if (index !== -1) {
          addresses.value[index] = response.data.data;
        }
        return response.data.data;
      }
    } catch (err: any) {
      error.value = err.response?.data?.message || "Erro ao atualizar endereço";
      console.error("Erro ao atualizar endereço:", err);
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const deleteAddress = async (id: number) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await api.delete(`/addresses/${id}`);
      if (response.data.success) {
        addresses.value = addresses.value.filter((a) => a.id !== id);
      }
    } catch (err: any) {
      error.value = err.response?.data?.message || "Erro ao deletar endereço";
      console.error("Erro ao deletar endereço:", err);
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const setDefaultAddress = async (id: number) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await api.put(`/addresses/${id}/set-default`);
      if (response.data.success) {
        // Atualizar todos os endereços
        addresses.value = addresses.value.map((a) => ({
          ...a,
          is_default: a.id === id,
        }));
        return response.data.data;
      }
    } catch (err: any) {
      error.value =
        err.response?.data?.message || "Erro ao definir endereço padrão";
      console.error("Erro ao definir endereço padrão:", err);
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const getDefaultAddress = () => {
    return addresses.value.find((a) => a.is_default);
  };

  return {
    addresses,
    loading,
    error,
    fetchAddresses,
    createAddress,
    updateAddress,
    deleteAddress,
    setDefaultAddress,
    getDefaultAddress,
  };
}
