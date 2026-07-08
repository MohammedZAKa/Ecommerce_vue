<template>
  <div class="flex items-center justify-between mb-2">
    <h1 class="text-3xl font-semibold">Dashboard</h1>
    <div class="flex items-center">
      <label class="mr-2">Change Date Period</label>
      <CustomInput type="select" v-model="chosenDate" @change="onDatePickerChange" :select-options="dateOptions"/>
    </div>
  </div>
  <div class="grid grid-cols-1 gap-3 mb-4 md:grid-cols-4">
    <!--    Active Customers-->
    <div class="flex flex-col items-center justify-center px-5 py-6 bg-white rounded-lg shadow animate-fade-in-down">
      <label class="block mb-2 text-lg font-semibold">Active Customers</label>
      <template v-if="!loading.customersCount">
        <span class="text-3xl font-semibold">{{ customersCount }}</span>
      </template>
      <Spinner v-else text="" class=""/>
    </div>
    <!--/    Active Customers-->
    <!--    Active Products -->
    <div class="flex flex-col items-center justify-center px-5 py-6 bg-white rounded-lg shadow animate-fade-in-down"
         style="animation-delay: 0.1s">
      <label class="block mb-2 text-lg font-semibold">Active Products</label>
      <template v-if="!loading.productsCount">
        <span class="text-3xl font-semibold">{{ productsCount }}</span>
      </template>
      <Spinner v-else text="" class=""/>
    </div>
    <!--/    Active Products -->
    <!--    Paid Orders -->
    <div class="flex flex-col items-center justify-center px-5 py-6 bg-white rounded-lg shadow animate-fade-in-down"
         style="animation-delay: 0.2s">
      <label class="block mb-2 text-lg font-semibold">Paid Orders</label>
      <template v-if="!loading.paidOrders">
        <span class="text-3xl font-semibold">{{ paidOrders }}</span>
      </template>
      <Spinner v-else text="" class=""/>
    </div>
    <!--/    Paid Orders -->
    <!--    Total Income -->
    <div class="flex flex-col items-center px-5 py-6 bg-white rounded-lg shadow animate-fade-in-down"
         style="animation-delay: 0.3s">
      <label class="block mb-2 text-lg font-semibold">Total Income</label>
      <template v-if="!loading.totalIncome">
        <span class="text-3xl font-semibold">{{ totalIncome }}</span>
      </template>
      <Spinner v-else text="" class=""/>
    </div>
    <!--/    Total Income -->
  </div>

  <div class="grid grid-cols-1 grid-rows-1 gap-3 md:grid-rows-2 md:grid-flow-col md:grid-cols-3">
    <div class="col-span-1 row-span-1 px-5 py-6 bg-white rounded-lg shadow md:col-span-2 md:row-span-2">
      <label class="block mb-2 text-lg font-semibold">Latest Orders</label>
      <template v-if="!loading.latestOrders">
        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="text-left text-gray-600 border-b">
              <tr>
                <th class="py-2 pr-3">Order</th>
                <th class="py-2 pr-3">Status</th>
                <th class="py-2 pr-3">Customer</th>
                <th class="py-2 pr-3">Items</th>
                <th class="py-2 pr-3">Date</th>
                <th class="py-2 text-right">Total</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="o of latestOrders" :key="o.id" class="border-b last:border-b-0 hover:bg-gray-50">
                <td class="py-2 pr-3">
                  <router-link :to="{name: 'app.orders.view', params: {id: o.id}}" class="font-semibold text-indigo-700">
                    #{{ o.id }}
                  </router-link>
                </td>
                <td class="py-2 pr-3 capitalize">{{ o.status }}</td>
                <td class="py-2 pr-3">{{ o.first_name }} {{ o.last_name }}</td>
                <td class="py-2 pr-3">{{ o.items }}</td>
                <td class="py-2 pr-3">{{ o.created_at }}</td>
                <td class="py-2 text-right">{{ $filters.currencyUSD(o.total_price) }}</td>
              </tr>
              <tr v-if="latestOrders.length === 0">
                <td colspan="6" class="py-4 text-center text-gray-500">No recent orders yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </template>
      <Spinner v-else text="" class=""/>
    </div>
    <div class="flex flex-col items-center justify-center px-5 py-6 bg-white rounded-lg shadow">
      <label class="block mb-2 text-lg font-semibold">Orders by Country</label>
      <template v-if="!loading.ordersByCountry">
        <DoughnutChart :width="140" :height="200" :data="ordersByCountry"/>
      </template>
      <Spinner v-else text="" class=""/>
    </div>
    <div class="px-5 py-6 bg-white rounded-lg shadow">
      <label class="block mb-2 text-lg font-semibold">Latest Customers</label>
      <template v-if="!loading.latestCustomers">
        <router-link :to="{name: 'app.customers.view', params: {id: c.user_id}}" v-for="c of latestCustomers" :key="c.user_id"
                     class="flex mb-3">
          <div class="flex items-center justify-center w-12 h-12 mr-2 bg-gray-200 rounded-full">
            <UserIcon class="w-5"/>
          </div>
          <div>
            <h3>{{ c.name }}</h3>
            <p>{{ c.email }}</p>
          </div>
        </router-link>
      </template>
      <Spinner v-else text="" class=""/>
    </div>
  </div>

</template>

<script setup>
import {UserIcon} from '@heroicons/vue/outline'
import DoughnutChart from '../components/core/Charts/Doughnut.vue'
import axiosClient from "../axios.js";
import {computed, onMounted, ref} from "vue";
import Spinner from "../components/core/Spinner.vue";
import CustomInput from "../components/core/CustomInput.vue";
import {useStore} from "vuex";

const store = useStore();
const dateOptions = computed(() => store.state.dateOptions);
const chosenDate = ref('all')

const loading = ref({
  customersCount: true,
  productsCount: true,
  paidOrders: true,
  totalIncome: true,
  ordersByCountry: true,
  latestCustomers: true,
  latestOrders: true
})
const customersCount = ref(0);
const productsCount = ref(0);
const paidOrders = ref(0);
const totalIncome = ref(0);
const ordersByCountry = ref([]);
const latestCustomers = ref([]);
const latestOrders = ref([]);

function updateDashboard() {
      console.log("updateDashboard called");

  const d = chosenDate.value
  loading.value = {
    customersCount: true,
    productsCount: true,
    paidOrders: true,
    totalIncome: true,
    ordersByCountry: true,
    latestCustomers: true,
    latestOrders: true
  }
  console.log("before customers request");

  axiosClient.get(`/dashboard/customers-count`, {params: {d}}).then(({data}) => {
    customersCount.value = data
    loading.value.customersCount = false;
  })
  axiosClient.get(`/dashboard/products-count`, {params: {d}}).then(({data}) => {
    productsCount.value = data;
    loading.value.productsCount = false;
  })
  axiosClient.get(`/dashboard/orders-count`, {params: {d}}).then(({data}) => {
    paidOrders.value = data;
    loading.value.paidOrders = false;
  })
  axiosClient.get(`/dashboard/income-amount`, {params: {d}}).then(({data}) => {
    totalIncome.value = new Intl.NumberFormat('ar-EG', {
      style: 'currency',
      currency: 'EGP',
      minimumFractionDigits: 0
    })
      .format(data);
    loading.value.totalIncome = false;
  })
  axiosClient.get(`/dashboard/orders-by-country`, {params: {d}}).then(({data: countries}) => {
    const chartData = {
      labels: [],
      datasets: [{
        backgroundColor: ['#41B883', '#E46651', '#00D8FF', '#DD1B16'],
        data: []
      }]
    }
    countries.forEach(c => {
      chartData.labels.push(c.name);
      chartData.datasets[0].data.push(c.count);
    })
    ordersByCountry.value = chartData
    loading.value.ordersByCountry = false;
  })

  axiosClient.get(`/dashboard/latest-customers`).then(({data: customers}) => {
    if (Array.isArray(customers)) {
      latestCustomers.value = customers;
    }
    loading.value.latestCustomers = false;
  }).catch(err => {
    console.error("Error loading latest customers:", err)
    loading.value.latestCustomers = false;
  })
  axiosClient.get(`/dashboard/latest-orders`, {params: {d}}).then(({data: orders}) => {
    latestOrders.value = Array.isArray(orders.data) ? orders.data : orders;
    loading.value.latestOrders = false;
  }).catch(err => {
    console.error('Error loading latest orders:', err)
    loading.value.latestOrders = false;
  })
}

function onDatePickerChange() {
  updateDashboard()
}
onMounted(() => {
  console.log("Dashboard mounted");
  updateDashboard();
});
</script>

<style scoped>

</style>
