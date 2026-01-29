<template>
  <div
    class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 md:py-12"
  >
    <!-- Indicador de Auto-save Flutuante -->
    <Transition name="fade">
      <div
        v-if="isSaving"
        class="fixed bottom-6 right-6 bg-white shadow-lg rounded-full px-4 py-3 flex items-center gap-2 border border-gray-200 z-50"
      >
        <div
          class="animate-spin rounded-full h-4 w-4 border-2 border-blue-500 border-t-transparent"
        ></div>
        <span class="text-sm font-medium text-gray-700">Salvando...</span>
      </div>
    </Transition>

    <div class="container mx-auto px-4 max-w-6xl">
      <!-- Header com animação -->
      <div class="text-center mb-8 md:mb-12 animate-fade-in">
        <!-- Badge de Auto-save -->
        <div
          v-if="hasSavedData"
          class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium mb-4 border border-green-200 shadow-sm"
        >
          <svg
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
          <span>Dados recuperados automaticamente</span>
        </div>

        <div
          class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl mb-4 shadow-lg"
        >
          <svg
            class="w-8 h-8 text-white"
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
        <h1
          class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-gray-900 via-blue-800 to-indigo-900 bg-clip-text text-transparent mb-2"
        >
          Finalizar Pedido
        </h1>
        <p class="text-gray-600 text-sm md:text-base">
          Complete suas informações para concluir a compra
        </p>
      </div>

      <div v-if="isLoading" class="flex justify-center items-center h-64">
        <div class="relative">
          <div
            class="animate-spin rounded-full h-16 w-16 border-4 border-blue-200"
          ></div>
          <div
            class="animate-spin rounded-full h-16 w-16 border-t-4 border-blue-600 absolute top-0"
          ></div>
        </div>
      </div>

      <div
        v-else-if="!isAuthenticated"
        class="text-center py-16 animate-fade-in"
      >
        <div
          class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-red-100 to-red-200 rounded-full mb-6"
        >
          <svg
            class="w-12 h-12 text-red-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
            />
          </svg>
        </div>
        <p class="text-gray-600 text-xl mb-6 font-medium">
          Você precisa estar logado para finalizar a compra
        </p>
        <button
          @click="router.push('/login')"
          class="group relative inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-xl font-semibold hover:shadow-xl hover:scale-105 transition-all duration-300 cursor-pointer"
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
              d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"
            />
          </svg>
          Fazer Login
        </button>
      </div>

      <div
        v-else-if="cartItems.length === 0"
        class="text-center py-16 animate-fade-in"
      >
        <div
          class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-6"
        >
          <svg
            class="w-12 h-12 text-gray-400"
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
        <p class="text-gray-500 text-xl mb-6">Seu carrinho está vazio</p>
        <button
          @click="router.push('/')"
          class="group relative inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-xl font-semibold hover:shadow-xl hover:scale-105 transition-all duration-300 cursor-pointer"
        >
          <svg
            class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M10 19l-7-7m0 0l7-7m-7 7h18"
            />
          </svg>
          Continuar Comprando
        </button>
      </div>

      <div v-else class="grid lg:grid-cols-3 gap-6 md:gap-8">
        <!-- Formulário de Entrega -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Endereço de Entrega -->
          <div
            class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 md:p-8 hover:shadow-xl transition-shadow duration-300"
          >
            <div class="flex items-center gap-3 mb-6">
              <div
                class="flex items-center justify-center w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl shadow-md"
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
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                </svg>
              </div>
              <h2 class="text-2xl font-bold text-gray-800">
                Endereço de Entrega
              </h2>
            </div>

            <!-- Address Selector Component -->
            <AddressSelector
              :addresses="addresses"
              v-model="selectedAddressId"
              v-model:save-new-address="saveNewAddress"
            >
              <template #form>
                <form @submit.prevent="handleSubmit" class="space-y-5">
                  <div class="grid md:grid-cols-2 gap-4">
                    <!-- CEP -->
                    <div class="group">
                      <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                      >
                        CEP
                      </label>
                      <div class="relative">
                        <div
                          class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"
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
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                            />
                          </svg>
                        </div>
                        <input
                          v-model="form.zipcode"
                          type="text"
                          placeholder="00000-000"
                          required
                          class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none hover:border-gray-300"
                        />
                      </div>
                    </div>

                    <!-- Estado -->
                    <div class="group">
                      <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                      >
                        Estado
                      </label>
                      <div class="relative">
                        <div
                          class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"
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
                              d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"
                            />
                          </svg>
                        </div>
                        <input
                          v-model="form.state"
                          type="text"
                          placeholder="SP"
                          required
                          maxlength="2"
                          class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none hover:border-gray-300 uppercase"
                        />
                      </div>
                    </div>
                  </div>

                  <!-- Cidade -->
                  <div class="group">
                    <label
                      class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                      Cidade
                    </label>
                    <div class="relative">
                      <div
                        class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"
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
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"
                          />
                        </svg>
                      </div>
                      <input
                        v-model="form.city"
                        type="text"
                        placeholder="São Paulo"
                        required
                        class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none hover:border-gray-300"
                      />
                    </div>
                  </div>

                  <!-- Bairro -->
                  <div class="group">
                    <label
                      class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                      Bairro
                    </label>
                    <div class="relative">
                      <div
                        class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"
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
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                          />
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                          />
                        </svg>
                      </div>
                      <input
                        v-model="form.neighborhood"
                        type="text"
                        placeholder="Centro"
                        required
                        class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none hover:border-gray-300"
                      />
                    </div>
                  </div>

                  <!-- Rua -->
                  <div class="group">
                    <label
                      class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                      Rua
                    </label>
                    <div class="relative">
                      <div
                        class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"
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
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                          />
                        </svg>
                      </div>
                      <input
                        v-model="form.street"
                        type="text"
                        placeholder="Rua das Flores"
                        required
                        class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none hover:border-gray-300"
                      />
                    </div>
                  </div>

                  <div class="grid md:grid-cols-3 gap-4">
                    <!-- Complemento -->
                    <div class="md:col-span-2 group">
                      <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                      >
                        Complemento
                        <span class="text-gray-400 font-normal text-xs ml-1"
                          >(Opcional)</span
                        >
                      </label>
                      <div class="relative">
                        <div
                          class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"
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
                              d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"
                            />
                          </svg>
                        </div>
                        <input
                          v-model="form.complement"
                          type="text"
                          placeholder="Apto 101, Bloco A"
                          class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none hover:border-gray-300"
                        />
                      </div>
                    </div>

                    <!-- Número -->
                    <div class="group">
                      <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                      >
                        Número
                      </label>
                      <div class="relative">
                        <div
                          class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400"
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
                              d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"
                            />
                          </svg>
                        </div>
                        <input
                          v-model="form.number"
                          type="text"
                          placeholder="123"
                          required
                          class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none hover:border-gray-300"
                        />
                      </div>
                    </div>
                  </div>
                </form>
              </template>
            </AddressSelector>
          </div>

          <!-- Método de Pagamento -->
          <div
            class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 md:p-8 hover:shadow-xl transition-shadow duration-300"
          >
            <div class="flex items-center gap-3 mb-6">
              <div
                class="flex items-center justify-center w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl shadow-md"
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
                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"
                  />
                </svg>
              </div>
              <h2 class="text-2xl font-bold text-gray-800">
                Método de Pagamento
              </h2>
            </div>

            <div class="space-y-3">
              <!-- Cartão de Crédito -->
              <label
                class="group relative flex items-center p-5 border-2 rounded-xl cursor-pointer transition-all duration-200 hover:border-blue-400 hover:shadow-md"
                :class="
                  form.payment_method === 'credit_card'
                    ? 'border-blue-500 bg-blue-50 shadow-md'
                    : 'border-gray-200 hover:bg-gray-50'
                "
              >
                <input
                  type="radio"
                  v-model="form.payment_method"
                  value="credit_card"
                  class="w-5 h-5 text-blue-600 focus:ring-2 focus:ring-blue-500 cursor-pointer"
                />
                <div class="ml-4 flex items-center gap-4 flex-1">
                  <div
                    class="flex items-center justify-center w-12 h-12 rounded-lg transition-colors"
                    :class="
                      form.payment_method === 'credit_card'
                        ? 'bg-blue-100'
                        : 'bg-gray-100'
                    "
                  >
                    <svg
                      class="w-6 h-6 transition-colors"
                      :class="
                        form.payment_method === 'credit_card'
                          ? 'text-blue-600'
                          : 'text-gray-500'
                      "
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"
                      />
                    </svg>
                  </div>
                  <div class="flex-1">
                    <div class="font-semibold text-gray-800">
                      Cartão de Crédito
                    </div>
                    <div class="text-sm text-gray-500 mt-0.5">
                      Parcelamento em até 12x sem juros
                    </div>
                  </div>
                  <div
                    v-if="form.payment_method === 'credit_card'"
                    class="text-blue-600"
                  >
                    <svg
                      class="w-6 h-6"
                      fill="currentColor"
                      viewBox="0 0 20 20"
                    >
                      <path
                        fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd"
                      />
                    </svg>
                  </div>
                </div>
              </label>

              <!-- PIX -->
              <label
                class="group relative flex items-center p-5 border-2 rounded-xl cursor-pointer transition-all duration-200 hover:border-green-400 hover:shadow-md"
                :class="
                  form.payment_method === 'pix'
                    ? 'border-green-500 bg-green-50 shadow-md'
                    : 'border-gray-200 hover:bg-gray-50'
                "
              >
                <input
                  type="radio"
                  v-model="form.payment_method"
                  value="pix"
                  class="w-5 h-5 text-green-600 focus:ring-2 focus:ring-green-500 cursor-pointer"
                />
                <div class="ml-4 flex items-center gap-4 flex-1">
                  <div
                    class="flex items-center justify-center w-12 h-12 rounded-lg transition-colors"
                    :class="
                      form.payment_method === 'pix'
                        ? 'bg-green-100'
                        : 'bg-gray-100'
                    "
                  >
                    <svg
                      class="w-6 h-6 transition-colors"
                      :class="
                        form.payment_method === 'pix'
                          ? 'text-green-600'
                          : 'text-gray-500'
                      "
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                      />
                    </svg>
                  </div>
                  <div class="flex-1">
                    <div class="font-semibold text-gray-800">PIX</div>
                    <div class="text-sm text-gray-500 mt-0.5">
                      Aprovação imediata e desconto especial
                    </div>
                  </div>
                  <div
                    v-if="form.payment_method === 'pix'"
                    class="text-green-600"
                  >
                    <svg
                      class="w-6 h-6"
                      fill="currentColor"
                      viewBox="0 0 20 20"
                    >
                      <path
                        fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd"
                      />
                    </svg>
                  </div>
                </div>
              </label>

              <!-- Boleto -->
              <label
                class="group relative flex items-center p-5 border-2 rounded-xl cursor-pointer transition-all duration-200 hover:border-orange-400 hover:shadow-md"
                :class="
                  form.payment_method === 'boleto'
                    ? 'border-orange-500 bg-orange-50 shadow-md'
                    : 'border-gray-200 hover:bg-gray-50'
                "
              >
                <input
                  type="radio"
                  v-model="form.payment_method"
                  value="boleto"
                  class="w-5 h-5 text-orange-600 focus:ring-2 focus:ring-orange-500 cursor-pointer"
                />
                <div class="ml-4 flex items-center gap-4 flex-1">
                  <div
                    class="flex items-center justify-center w-12 h-12 rounded-lg transition-colors"
                    :class="
                      form.payment_method === 'boleto'
                        ? 'bg-orange-100'
                        : 'bg-gray-100'
                    "
                  >
                    <svg
                      class="w-6 h-6 transition-colors"
                      :class="
                        form.payment_method === 'boleto'
                          ? 'text-orange-600'
                          : 'text-gray-500'
                      "
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                      />
                    </svg>
                  </div>
                  <div class="flex-1">
                    <div class="font-semibold text-gray-800">
                      Boleto Bancário
                    </div>
                    <div class="text-sm text-gray-500 mt-0.5">
                      Vencimento em 3 dias úteis
                    </div>
                  </div>
                  <div
                    v-if="form.payment_method === 'boleto'"
                    class="text-orange-600"
                  >
                    <svg
                      class="w-6 h-6"
                      fill="currentColor"
                      viewBox="0 0 20 20"
                    >
                      <path
                        fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd"
                      />
                    </svg>
                  </div>
                </div>
              </label>
            </div>

            <!-- Detalhes específicos do método de pagamento -->
            <Transition name="slide-fade">
              <div v-if="form.payment_method" class="mt-6">
                <!-- Detalhes do Cartão de Crédito -->
                <div
                  v-if="form.payment_method === 'credit_card'"
                  class="p-6 bg-blue-50 rounded-xl border-2 border-blue-200 space-y-4"
                >
                  <h3
                    class="font-bold text-gray-800 text-lg mb-4 flex items-center gap-2"
                  >
                    <svg
                      class="w-5 h-5 text-blue-600"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"
                      />
                    </svg>
                    Dados do Cartão
                  </h3>

                  <div>
                    <label
                      class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                      Número do Cartão
                    </label>
                    <input
                      v-model="cardDetails.number"
                      type="text"
                      placeholder="1234 5678 9012 3456"
                      maxlength="19"
                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none"
                    />
                  </div>

                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                      >
                        Validade
                      </label>
                      <input
                        v-model="cardDetails.expiry"
                        type="text"
                        placeholder="MM/AA"
                        maxlength="5"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none"
                      />
                    </div>
                    <div>
                      <label
                        class="block text-sm font-semibold text-gray-700 mb-2"
                      >
                        CVV
                      </label>
                      <input
                        v-model="cardDetails.cvv"
                        type="text"
                        placeholder="123"
                        maxlength="4"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none"
                      />
                    </div>
                  </div>

                  <div>
                    <label
                      class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                      Nome no Cartão
                    </label>
                    <input
                      v-model="cardDetails.name"
                      type="text"
                      placeholder="NOME COMO ESTÁ NO CARTÃO"
                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none uppercase"
                    />
                  </div>

                  <div>
                    <label
                      class="block text-sm font-semibold text-gray-700 mb-3"
                    >
                      Parcelas
                    </label>
                    <select
                      v-model="cardDetails.installments"
                      class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 outline-none cursor-pointer"
                    >
                      <option value="1">
                        1x de R$ {{ formatPrice(cartTotal) }} sem juros
                      </option>
                      <option value="2">
                        2x de R$ {{ formatPrice(cartTotal / 2) }} sem juros
                      </option>
                      <option value="3">
                        3x de R$ {{ formatPrice(cartTotal / 3) }} sem juros
                      </option>
                      <option value="4">
                        4x de R$ {{ formatPrice(cartTotal / 4) }} sem juros
                      </option>
                      <option value="5">
                        5x de R$ {{ formatPrice(cartTotal / 5) }} sem juros
                      </option>
                      <option value="6">
                        6x de R$ {{ formatPrice(cartTotal / 6) }} sem juros
                      </option>
                      <option value="7">
                        7x de R$ {{ formatPrice(cartTotal / 7) }} sem juros
                      </option>
                      <option value="8">
                        8x de R$ {{ formatPrice(cartTotal / 8) }} sem juros
                      </option>
                      <option value="9">
                        9x de R$ {{ formatPrice(cartTotal / 9) }} sem juros
                      </option>
                      <option value="10">
                        10x de R$ {{ formatPrice(cartTotal / 10) }} sem juros
                      </option>
                      <option value="11">
                        11x de R$ {{ formatPrice(cartTotal / 11) }} sem juros
                      </option>
                      <option value="12">
                        12x de R$ {{ formatPrice(cartTotal / 12) }} sem juros
                      </option>
                    </select>
                  </div>

                  <div
                    class="flex items-start gap-2 p-3 bg-blue-100 rounded-lg"
                  >
                    <svg
                      class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                      />
                    </svg>
                    <p class="text-sm text-blue-800">
                      Seus dados estão seguros e protegidos. Não armazenamos
                      informações de cartão.
                    </p>
                  </div>
                </div>

                <!-- Detalhes do PIX -->
                <div
                  v-if="form.payment_method === 'pix'"
                  class="p-6 bg-green-50 rounded-xl border-2 border-green-200"
                >
                  <h3
                    class="font-bold text-gray-800 text-lg mb-4 flex items-center gap-2"
                  >
                    <svg
                      class="w-5 h-5 text-green-600"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                      />
                    </svg>
                    Pagamento via PIX
                  </h3>

                  <div class="space-y-4">
                    <div
                      class="flex items-center justify-between p-4 bg-green-100 rounded-lg"
                    >
                      <div>
                        <p class="text-sm text-gray-600 mb-1">
                          Valor original:
                        </p>
                        <p class="text-lg font-bold text-gray-800 line-through">
                          R$ {{ formatPrice(cartTotal) }}
                        </p>
                      </div>
                      <div class="text-right">
                        <p class="text-sm text-green-700 font-semibold mb-1">
                          Com 5% de desconto:
                        </p>
                        <p class="text-2xl font-bold text-green-600">
                          R$ {{ formatPrice(pixTotal) }}
                        </p>
                      </div>
                    </div>

                    <div
                      class="flex items-start gap-2 p-3 bg-white rounded-lg border border-green-200"
                    >
                      <svg
                        class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M13 10V3L4 14h7v7l9-11h-7z"
                        />
                      </svg>
                      <div>
                        <p class="font-semibold text-gray-800 mb-1">
                          Pagamento instantâneo
                        </p>
                        <p class="text-sm text-gray-600">
                          Após a confirmação do pedido, você receberá o QR Code
                          PIX para realizar o pagamento. A confirmação é
                          imediata!
                        </p>
                      </div>
                    </div>

                    <div
                      class="flex items-start gap-2 p-3 bg-green-100 rounded-lg"
                    >
                      <svg
                        class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                      </svg>
                      <p class="text-sm text-green-800">
                        Economize
                        <strong>R$ {{ formatPrice(pixDiscount) }}</strong>
                        pagando com PIX!
                      </p>
                    </div>
                  </div>
                </div>

                <!-- Detalhes do Boleto -->
                <div
                  v-if="form.payment_method === 'boleto'"
                  class="p-6 bg-orange-50 rounded-xl border-2 border-orange-200"
                >
                  <h3
                    class="font-bold text-gray-800 text-lg mb-4 flex items-center gap-2"
                  >
                    <svg
                      class="w-5 h-5 text-orange-600"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                      />
                    </svg>
                    Pagamento via Boleto
                  </h3>

                  <div class="space-y-4">
                    <div
                      class="p-4 bg-white rounded-lg border border-orange-200"
                    >
                      <div class="flex items-center justify-between mb-3">
                        <p class="text-sm text-gray-600">Valor total:</p>
                        <p class="text-xl font-bold text-gray-800">
                          R$ {{ formatPrice(cartTotal) }}
                        </p>
                      </div>
                      <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-600">Data de vencimento:</p>
                        <p class="text-sm font-semibold text-orange-700">
                          {{ boletoExpirationDate }}
                        </p>
                      </div>
                    </div>

                    <div
                      class="flex items-start gap-2 p-3 bg-orange-100 rounded-lg"
                    >
                      <svg
                        class="w-5 h-5 text-orange-600 flex-shrink-0 mt-0.5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                      </svg>
                      <p class="text-sm text-orange-800">
                        O boleto vence em <strong>3 dias úteis</strong>. Após o
                        pagamento, pode levar até 2 dias úteis para confirmação.
                      </p>
                    </div>

                    <div
                      class="flex items-start gap-2 p-3 bg-white rounded-lg border border-orange-200"
                    >
                      <svg
                        class="w-5 h-5 text-orange-600 flex-shrink-0 mt-0.5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                        />
                      </svg>
                      <div>
                        <p class="font-semibold text-gray-800 mb-1">
                          Como funciona?
                        </p>
                        <ul class="text-sm text-gray-600 space-y-1">
                          <li>
                            • Você receberá o boleto por e-mail após confirmar o
                            pedido
                          </li>
                          <li>• Pague em qualquer banco, lotérica ou app</li>
                          <li>
                            • Seu pedido será processado após a confirmação do
                            pagamento
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </Transition>
          </div>
        </div>

        <!-- Resumo do Pedido -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-lg shadow-md p-6 sticky top-8">
            <h2 class="text-xl font-bold mb-4">Resumo do Pedido</h2>

            <div class="space-y-3 mb-4">
              <div
                v-for="item in cartItems"
                :key="item.id"
                class="flex justify-between text-sm"
              >
                <span class="text-gray-600">
                  {{ item.quantity }}x {{ item.product.name }}
                </span>
                <span class="font-medium">
                  R$ {{ formatPrice(item.product.price * item.quantity) }}
                </span>
              </div>
            </div>

            <div class="border-t pt-4 space-y-2">
              <div class="flex justify-between text-sm">
                <span class="text-gray-600">Subtotal</span>
                <span>R$ {{ formatPrice(cartTotal) }}</span>
              </div>
              <div class="flex justify-between text-sm">
                <span class="text-gray-600">Frete</span>
                <span class="text-green-600">Grátis</span>
              </div>

              <!-- Mostrar desconto PIX se selecionado -->
              <div
                v-if="form.payment_method === 'pix'"
                class="flex justify-between text-sm text-green-600"
              >
                <span class="font-medium">Desconto PIX (5%)</span>
                <span class="font-medium"
                  >- R$ {{ formatPrice(pixDiscount) }}</span
                >
              </div>

              <div class="border-t pt-2 flex justify-between font-bold text-lg">
                <span>Total</span>
                <span class="text-blue-600">
                  R$
                  {{
                    formatPrice(
                      form.payment_method === "pix" ? pixTotal : cartTotal
                    )
                  }}
                </span>
              </div>

              <!-- Parcelamento do cartão -->
              <div
                v-if="
                  form.payment_method === 'credit_card' &&
                  cardDetails.installments !== '1'
                "
                class="text-xs text-gray-600 text-center pt-2"
              >
                {{ cardDetails.installments }}x de R$
                {{
                  formatPrice(cartTotal / parseInt(cardDetails.installments))
                }}
              </div>
            </div>

            <button
              @click="handleSubmit"
              :disabled="isSubmitting || !isFormValid"
              class="w-full mt-6 bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-4 rounded-xl hover:shadow-xl hover:scale-[1.02] transition-all duration-300 font-bold text-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 disabled:hover:shadow-none flex items-center justify-center gap-2 cursor-pointer"
            >
              <svg
                v-if="!isSubmitting"
                class="w-6 h-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <div
                v-else
                class="animate-spin rounded-full h-6 w-6 border-2 border-white border-t-transparent"
              ></div>
              <span v-if="isSubmitting">Processando...</span>
              <span v-else>Confirmar Pedido</span>
            </button>

            <!-- Mensagem de validação -->
            <div
              v-if="!isFormValid"
              class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-lg flex items-start gap-2"
            >
              <svg
                class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"
                />
              </svg>
              <p class="text-sm text-amber-800">
                Preencha todos os campos obrigatórios para continuar
              </p>
            </div>

            <p class="text-xs text-gray-500 text-center mt-4">
              Ao confirmar o pedido, você concorda com nossos
              <a href="#" class="text-blue-600 hover:underline"
                >termos e condições</a
              >
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch, computed } from "vue";
import { useRouter } from "vue-router";
import { useAuth } from "../composables/useAuth";
import { useCart } from "../composables/useCart";
import { useAddress } from "../composables/useAddress";
import { authenticatedFetch } from "../utils/api";
import AddressSelector from "../components/AddressSelector.vue";

const API_URL = "http://localhost:8000/api";
const FORM_STORAGE_KEY = "checkout_form_data";

const router = useRouter();
const { isAuthenticated, token } = useAuth();
const { cartItems, cartTotal, isLoading, fetchCart, clearCart } = useCart();
const { addresses, fetchAddresses } = useAddress();

const isSubmitting = ref(false);
const hasSavedData = ref(false);
const isSaving = ref(false);
const selectedAddressId = ref<number | null>(null);
const saveNewAddress = ref(false);
const form = ref({
  street: "",
  number: "",
  complement: "",
  neighborhood: "",
  city: "",
  state: "",
  zipcode: "",
  payment_method: "credit_card",
});

// Detalhes do cartão de crédito
const cardDetails = ref({
  number: "",
  expiry: "",
  cvv: "",
  name: "",
  installments: "1",
});

// Calcular desconto PIX (5%)
const pixDiscount = computed(() => cartTotal.value * 0.05);
const pixTotal = computed(() => cartTotal.value - pixDiscount.value);

// Calcular data de vencimento do boleto (3 dias úteis)
const boletoExpirationDate = computed(() => {
  const today = new Date();
  let businessDays = 0;
  let currentDate = new Date(today);

  while (businessDays < 3) {
    currentDate.setDate(currentDate.getDate() + 1);
    // Ignora sábados (6) e domingos (0)
    if (currentDate.getDay() !== 0 && currentDate.getDay() !== 6) {
      businessDays++;
    }
  }

  return currentDate.toLocaleDateString("pt-BR", {
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
  });
});

// Carregar dados salvos do localStorage
const loadSavedForm = () => {
  try {
    const savedData = localStorage.getItem(FORM_STORAGE_KEY);
    if (savedData) {
      const parsed = JSON.parse(savedData);
      form.value = { ...form.value, ...parsed };
      hasSavedData.value = true;
      console.log("📦 Formulário recuperado do auto-save");

      // Esconder badge após 3 segundos
      setTimeout(() => {
        hasSavedData.value = false;
      }, 3000);
    }
  } catch (error) {
    console.error("Erro ao carregar formulário salvo:", error);
  }
};

// Salvar dados no localStorage
const saveForm = () => {
  try {
    isSaving.value = true;
    localStorage.setItem(FORM_STORAGE_KEY, JSON.stringify(form.value));

    // Esconder indicador após 500ms
    setTimeout(() => {
      isSaving.value = false;
    }, 500);
  } catch (error) {
    console.error("Erro ao salvar formulário:", error);
    isSaving.value = false;
  }
};

// Limpar dados salvos
const clearSavedForm = () => {
  try {
    localStorage.removeItem(FORM_STORAGE_KEY);
    console.log("🗑️ Formulário salvo foi limpo");
  } catch (error) {
    console.error("Erro ao limpar formulário salvo:", error);
  }
};

// Auto-save: Salvar sempre que houver mudança no formulário
watch(
  form,
  () => {
    saveForm();
  },
  { deep: true }
);

// Validar se o formulário está completo
const isFormValid = computed(() => {
  const addressValid =
    form.value.street.trim() !== "" &&
    form.value.number.trim() !== "" &&
    form.value.neighborhood.trim() !== "" &&
    form.value.city.trim() !== "" &&
    form.value.state.trim() !== "" &&
    form.value.zipcode.trim() !== "" &&
    form.value.payment_method !== "";

  // Se for cartão de crédito, validar também os dados do cartão
  if (form.value.payment_method === "credit_card") {
    return (
      addressValid &&
      cardDetails.value.number.trim() !== "" &&
      cardDetails.value.expiry.trim() !== "" &&
      cardDetails.value.cvv.trim() !== "" &&
      cardDetails.value.name.trim() !== ""
    );
  }

  return addressValid;
});

onMounted(() => {
  if (isAuthenticated.value) {
    fetchCart();
    fetchAddresses(); // Carregar endereços salvos
    loadSavedForm(); // Carregar dados salvos
  }
});

const formatPrice = (price: number) => {
  return price.toFixed(2).replace(".", ",");
};

// Formatar número do cartão (adicionar espaços a cada 4 dígitos)
const formatCardNumber = (value: string) => {
  const cleaned = value.replace(/\s/g, "");
  const formatted = cleaned.match(/.{1,4}/g)?.join(" ") || cleaned;
  return formatted;
};

// Formatar data de validade (MM/AA)
const formatExpiry = (value: string) => {
  const cleaned = value.replace(/\D/g, "");
  if (cleaned.length >= 2) {
    return cleaned.substring(0, 2) + "/" + cleaned.substring(2, 4);
  }
  return cleaned;
};

// Watchers para formatar os campos do cartão em tempo real
watch(
  () => cardDetails.value.number,
  (newValue) => {
    if (newValue) {
      cardDetails.value.number = formatCardNumber(newValue);
    }
  }
);

watch(
  () => cardDetails.value.expiry,
  (newValue) => {
    if (newValue) {
      cardDetails.value.expiry = formatExpiry(newValue);
    }
  }
);

watch(
  () => cardDetails.value.cvv,
  (newValue) => {
    if (newValue) {
      // Apenas números
      cardDetails.value.cvv = newValue.replace(/\D/g, "");
    }
  }
);

const handleSubmit = async () => {
  // Validar formulário antes de enviar
  if (!isFormValid.value) {
    alert(
      "Por favor, preencha todos os campos obrigatórios antes de continuar."
    );
    return;
  }

  if (!form.value.payment_method) {
    alert("Por favor, selecione um método de pagamento");
    return;
  }

  isSubmitting.value = true;

  try {
    const orderData: any = {
      payment_method: form.value.payment_method,
    };

    // Se um endereço salvo foi selecionado, usa o ID
    if (selectedAddressId.value) {
      orderData.address_id = selectedAddressId.value;
      console.log("📍 Usando endereço salvo:", selectedAddressId.value);
    } else {
      // Caso contrário, envia o novo endereço
      orderData.shipping_address = {
        street: form.value.street,
        number: form.value.number,
        complement: form.value.complement || "",
        neighborhood: form.value.neighborhood,
        city: form.value.city,
        state: form.value.state,
        zip_code: form.value.zipcode,
      };
      // Adiciona flag para salvar o endereço se marcado
      orderData.save_address = saveNewAddress.value;
      console.log("📮 Enviando novo endereço | Salvar:", saveNewAddress.value);
      console.log("📦 Estado atual de saveNewAddress:", saveNewAddress.value);
      console.log("📦 orderData completo:", JSON.stringify(orderData, null, 2));
    }

    // Adicionar informações específicas baseado no método de pagamento
    if (form.value.payment_method === "credit_card") {
      orderData.payment_details = {
        card_number: cardDetails.value.number.replace(/\s/g, "").slice(-4), // Apenas últimos 4 dígitos
        card_holder: cardDetails.value.name,
        installments: parseInt(cardDetails.value.installments),
        total_amount: cartTotal.value,
      };
    } else if (form.value.payment_method === "pix") {
      orderData.payment_details = {
        discount_percentage: 5,
        original_amount: cartTotal.value,
        final_amount: pixTotal.value,
        discount_amount: pixDiscount.value,
      };
    } else if (form.value.payment_method === "boleto") {
      orderData.payment_details = {
        amount: cartTotal.value,
        expiration_date: boletoExpirationDate.value,
      };
    }

    console.log("📦 Enviando pedido:", orderData);

    const response = await authenticatedFetch(
      `${API_URL}/orders`,
      token.value || "",
      {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(orderData),
      }
    );

    const data = await response.json();

    console.log("📥 Resposta do servidor:", data);

    if (data.success) {
      // Limpar formulário salvo após sucesso
      clearSavedForm();

      // Mensagem personalizada baseada no método de pagamento
      let successMessage = "Pedido realizado com sucesso!";

      if (form.value.payment_method === "pix") {
        successMessage +=
          "\n\nVocê economizou R$ " +
          formatPrice(pixDiscount.value) +
          " pagando com PIX!";
      } else if (form.value.payment_method === "boleto") {
        successMessage +=
          "\n\nO boleto foi enviado para seu e-mail. Vencimento: " +
          boletoExpirationDate.value;
      } else if (form.value.payment_method === "credit_card") {
        const installments = parseInt(cardDetails.value.installments);
        if (installments > 1) {
          successMessage += `\n\nPagamento em ${installments}x de R$ ${formatPrice(
            cartTotal.value / installments
          )}`;
        }
      }

      alert(successMessage);
      await clearCart();
      router.push("/");
    } else {
      console.error("❌ Erro na resposta:", data);
      throw new Error(data.message || "Erro ao processar pedido");
    }
  } catch (error: any) {
    console.error("Erro ao criar pedido:", error);
    alert(error.message || "Erro ao processar pedido. Tente novamente.");
  } finally {
    isSubmitting.value = false;
  }
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.fade-enter-to,
.fade-leave-from {
  opacity: 1;
}

.slide-fade-enter-active {
  transition: all 0.3s ease-out;
}

.slide-fade-leave-active {
  transition: all 0.3s ease-in;
}

.slide-fade-enter-from {
  transform: translateY(-20px);
  opacity: 0;
}

.slide-fade-leave-to {
  transform: translateY(-20px);
  opacity: 0;
}
</style>
