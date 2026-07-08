/**
 * Created by Zura on 12/25/2021.
 */
import axios from "axios";
import store from "./store";
import router from "./router/index.js";

const axiosClient = axios.create({
  baseURL: `${import.meta.env.VITE_API_BASE_URL}/api`,
    headers: {
    'ngrok-skip-browser-warning': 'true'
  }
})

axiosClient.interceptors.request.use(config => {
      console.log("Request:", config.url);

  config.headers.Authorization = `Bearer ${store.state.user.token}`
  return config;
})

axiosClient.interceptors.response.use(response => {
        console.log("Response:", response.config.url, response.status);
  return response;
}, error => {
        console.log("Error:", error.response.config.url, error.response.status);
  if (error.response.status === 401) {
    store.commit('setToken', null)
    router.push({name: 'login'})
  }
  throw error;
})



export default axiosClient;
