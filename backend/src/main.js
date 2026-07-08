import { createApp } from 'vue'
import store from './store'
import router from './router'
import './index.css'
import currencyUSD from './filters/currency.js'
import App from './App.vue'

const app = createApp(App)

app.config.globalProperties.$filters = {
  currencyUSD
}

app
  .use(store)
  .use(router)
  .mount('#app')
