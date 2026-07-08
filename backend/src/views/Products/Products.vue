<template>
  <div class="flex items-center justify-between mb-3">
    <h1 class="text-3xl font-semibold">Products</h1>
    <button type="button"
            @click="showAddNewModal()"
            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
    >
      Add new Product
    </button>
  </div>
  <ProductsTable @clickEdit="editProduct"/>
  <ProductModal v-model="showProductModal" :product="productModel" @close="onModalClose"/>
</template>

<script setup>
import {computed, onMounted, ref} from "vue";
import store from "../../store";
import ProductModal from "./ProductModal.vue";
import ProductsTable from "./ProductsTable.vue";

const DEFAULT_PRODUCT = {
  id: '',
  title: '',
  description: '',
  image: '',
  price: ''
}

const products = computed(() => store.state.products);

const productModel = ref({...DEFAULT_PRODUCT})


const showProductModal = ref(false);

function showAddNewModal() {
  productModel.value = { ...DEFAULT_PRODUCT };
  showProductModal.value = true;
}



function editProduct(p) {
  store.dispatch('getProduct', p.id)
    .then(({ data }) => {
      productModel.value = data;
      showProductModal.value = true;
    });
}


function onModalClose() {
  productModel.value = {...DEFAULT_PRODUCT}
}
</script>

<style scoped>

</style>
