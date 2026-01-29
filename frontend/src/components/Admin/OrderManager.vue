<template>
  <div class="space-y-6">
    <div class="flex justify-between items-center">
      <h2 class="text-2xl font-bold text-gray-900">Gerenciar Pedidos</h2>
    </div>

    <!-- Orders Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div v-if="loading" class="p-4 text-center">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
        <p class="mt-2 text-gray-600">Carregando pedidos...</p>
      </div>

      <div v-else-if="orders.length === 0" class="p-8 text-center text-gray-500">
        Nenhum pedido encontrado
      </div>

      <ul v-else class="divide-y divide-gray-200">
        <li v-for="order in orders" :key="order.id" class="px-6 py-4">
          <div class="flex items-center justify-between">
            <div class="flex-1">
              <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">
                  Pedido #{{ order.id }}
                </h3>
                <span
                  :class="[
                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                    getStatusClass(order.status)
                  ]"
                >
                  {{ getStatusText(order.status) }}
                </span>
              </div>
              
              <div class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                <div>
                  <span class="font-medium">Cliente:</span>
                  {{ order.user?.name || 'N/A' }}
                </div>
                <div>
                  <span class="font-medium">Total:</span>
                  R$ {{ parseFloat(order.total || 0).toFixed(2) }}
                </div>
                <div>
                  <span class="font-medium">Data:</span>
                  {{ formatDate(order.created_at) }}
                </div>
              </div>

              <div v-if="order.items && order.items.length > 0" class="mt-3">
                <span class="text-sm font-medium text-gray-700">Itens:</span>
                <div class="flex flex-wrap gap-2 mt-1">
                  <span
                    v-for="item in order.items"
                    :key="item.id"
                    class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-800"
                  >
                    {{ item.product?.name || 'Produto' }} ({{ item.quantity }}x)
                  </span>
                </div>
              </div>
            </div>

            <div class="ml-4 flex-shrink-0">
              <select
                :value="order.status"
                @change="updateOrderStatus(order.id, ($event.target as HTMLSelectElement).value)"
                class="text-sm border border-gray-300 rounded-md px-3 py-1 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
              >
                <option value="pending">Pendente</option>
                <option value="processing">Processando</option>
                <option value="shipped">Enviado</option>
                <option value="delivered">Entregue</option>
                <option value="cancelled">Cancelado</option>
              </select>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'

// Props
const props = defineProps<{
  token: string
}>()

// State
const orders = ref<any[]>([])
const loading = ref(false)

// Methods
const fetchOrders = async () => {
  loading.value = true
  try {
    const response = await fetch('http://localhost:8000/api/admin/orders', {
      headers: {
        'Authorization': `Bearer ${props.token}`,
        'Accept': 'application/json'
      }
    })

    const data = await response.json()
    if (data.success) {
      orders.value = data.data || []
    }
  } catch (error) {
    console.error('Error fetching orders:', error)
  } finally {
    loading.value = false
  }
}

const updateOrderStatus = async (orderId: number, newStatus: string) => {
  try {
    const response = await fetch(`http://localhost:8000/api/admin/orders/${orderId}/status`, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${props.token}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ status: newStatus })
    })

    const data = await response.json()
    if (data.success) {
      // Update local state
      const order = orders.value.find(o => o.id === orderId)
      if (order) {
        order.status = newStatus
      }
    } else {
      alert('Erro ao atualizar status do pedido: ' + (data.message || 'Erro desconhecido'))
      // Refresh to get correct state
      await fetchOrders()
    }
  } catch (error) {
    console.error('Error updating order status:', error)
    alert('Erro ao atualizar status do pedido')
  }
}

const getStatusClass = (status: string) => {
  const statusClasses: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800',
    processing: 'bg-blue-100 text-blue-800',
    shipped: 'bg-purple-100 text-purple-800',
    delivered: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800'
  }
  return statusClasses[status] || 'bg-gray-100 text-gray-800'
}

const getStatusText = (status: string) => {
  const statusTexts: Record<string, string> = {
    pending: 'Pendente',
    processing: 'Processando',
    shipped: 'Enviado',
    delivered: 'Entregue',
    cancelled: 'Cancelado'
  }
  return statusTexts[status] || status
}

const formatDate = (dateString: string) => {
  return new Date(dateString).toLocaleDateString('pt-BR', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Lifecycle
onMounted(() => {
  fetchOrders()
})
</script>