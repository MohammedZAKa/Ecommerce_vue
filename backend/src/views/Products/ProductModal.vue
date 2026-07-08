<!-- This example requires Tailwind CSS v2.0+ -->
<template>
  <TransitionRoot as="template" :show="show">
    <Dialog as="div" class="relative z-10" @close="show = false">
      <TransitionChild as="template" enter="ease-out duration-300" enter-from="opacity-0" enter-to="opacity-100"
                       leave="ease-in duration-200" leave-from="opacity-100" leave-to="opacity-0">
        <div class="fixed inset-0 transition-opacity bg-black bg-opacity-70"/>
      </TransitionChild>

      <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex items-end justify-center min-h-full p-4 text-center sm:items-center sm:p-0">
          <TransitionChild as="template" enter="ease-out duration-300"
                           enter-from="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                           enter-to="opacity-100 translate-y-0 sm:scale-100" leave="ease-in duration-200"
                           leave-from="opacity-100 translate-y-0 sm:scale-100"
                           leave-to="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            <DialogPanel
              class="relative bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-[700px] sm:w-full">
              <Spinner v-if="loading"
                       class="absolute top-0 bottom-0 left-0 right-0 flex items-center justify-center bg-white"/>
              <header class="flex items-center justify-between px-4 py-3">
                <DialogTitle as="h3" class="text-lg font-medium leading-6 text-gray-900">
                  {{ product.id ? `Update product: "${props.product.title}"` : 'Create new Product' }}
                </DialogTitle>
                <button
                  @click="closeModal()"
                  class="w-8 h-8 flex items-center justify-center rounded-full transition-colors cursor-pointer hover:bg-[rgba(0,0,0,0.2)]"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-6 h-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"
                    />
                  </svg>
                </button>
              </header>
              <form @submit.prevent="onSubmit">
                <div class="px-4 pt-5 pb-4 bg-white">
                  <CustomInput class="mb-2" v-model="product.title" label="Product Title"/>
                  <CustomInput type="file" class="mb-2" label="Product Image" @change="file => product.image = file"/>
                  <CustomInput type="textarea" class="mb-2" v-model="product.description" label="Description"/>
                  <CustomInput type="number" class="mb-2" v-model="product.price" label="Price" prepend="$"/>
                  <CustomInput type="checkbox" class="mb-2" v-model="product.published" label="Published"/>
                </div>
                <footer class="px-4 py-3 bg-gray-50 sm:px-6 sm:flex sm:flex-row-reverse">
                  <button type="submit"
                          class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-white text-gray-700 bg-white bg-indigo-600 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm hover:bg-indigo-700 focus:ring-indigo-500">
                    Submit
                  </button>
                  <button type="button"
                          class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                          @click="closeModal" ref="cancelButtonRef">
                    Cancel
                  </button>
                </footer>
              </form>
            </DialogPanel>
          </TransitionChild>
        </div>
      </div>
    </Dialog>
  </TransitionRoot>
</template>

<script setup>
import { computed, onUpdated, ref, watch } from 'vue'
import { Dialog, DialogPanel, DialogTitle, TransitionChild, TransitionRoot } from '@headlessui/vue'
import CustomInput from "../../components/core/CustomInput.vue";
import store from "../../store/index.js";
import Spinner from "../../components/core/Spinner.vue";


const props = defineProps({
  modelValue: Boolean,
  product: {
    required: true,
    type: Object,
  }
})

const emit = defineEmits(['update:modelValue', 'close'])

const product = ref({
  id: props.product?.id || null,
  title: props.product?.title || '',
  image: props.product?.image || null,
  description: props.product?.description || '',
  price: props.product?.price || '',
  published: props.product?.published || false
})

const loading = ref(false)

const show = computed({
  get: () => props.modelValue,
  set: (value) => emit('update:modelValue', value)
})
/*
onUpdated(() => {
  product.value = {
    id: props.product?.id || null,
    title: props.product?.title || '',
    image: props.product?.image || null,
    description: props.product?.description || '',
    price: props.product?.price || '',
    published: props.product?.published || false,
  }
})
*/

watch(
  () => props.product,
  (newProduct) => {
    product.value = {
      id: newProduct?.id || null,
      title: newProduct?.title || '',
      image: null, // لا تضع رابط الصورة داخل input file
      description: newProduct?.description || '',
      price: newProduct?.price || '',
      published: newProduct?.published || false,
    }
  },
  {
    immediate: true,
    deep: true
  }
)

function closeModal() {
  show.value = false
  emit('close')
}

function onSubmit() {
  loading.value = true

  if (product.value.id) {
    store.dispatch('updateProduct', product.value)
      .then(response => {
        loading.value = false
        if (response.status === 200) {
          store.dispatch('getProducts')
          closeModal()
        }
      })
      .catch(() => {
        loading.value = false
      })
  } else {
    store.dispatch('createProduct', product.value)
      .then(response => {
        loading.value = false
        if (response.status === 201) {
          store.dispatch('getProducts')
          closeModal()
        }
      })
      .catch(() => {
        loading.value = false
      })
  }
}
</script>
