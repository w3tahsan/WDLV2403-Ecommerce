import axios from 'axios';
import { createStore } from 'vuex'

export default createStore({
  state: {
    token: localStorage.getItem("token") || "",
    isAuthenticated: !!localStorage.getItem("token"),
    user: null,
    categories: null,
    new_products: null,
    all_products: null,
    product_details: null,
    tags: null,
    related_products: null,
    carts: null,
    orders: null,
    colors: null,
  },

  mutations: {
    updateToken(state, token) {
      state.token = token;
      localStorage.setItem("token", token);
    },
    updateAuthStatus(state, status) {
      state.isAuthenticated = status;
    },
    setUser(state, user) {
      state.user = user;
    },
    resetAuth(state) {
      state.token = "";
      state.isAuthenticated = false;
      state.user = null;
      localStorage.removeItem("token");
      delete axios.defaults.headers.common["Authorization"];
    },
    set_categories(state, categories) {
      state.categories = categories;
    },
    set_new_products(state, new_products) {
      state.new_products = new_products;
    },
    set_all_products(state, all_products) {
      state.all_products = all_products;
    },
    set_product_details(state, product_details) {
      state.product_details = product_details;
    },
    set_tags(state, tags) {
      state.tags = tags;
    },
    related_products(state, related_products) {
      state.related_products = related_products;
    },
    set_carts(state, carts) {
      state.carts = carts;
    },
    set_orders(state, orders) {
      state.orders = orders;
    },
    set_colors(state, colors) {
      state.colors = colors;
    },
  },
  actions: {
    setToken({ commit }, token) {
      commit("updateToken", token);
      commit("updateAuthStatus", true);
    },
    setStatus({ commit }, status) {
      commit("updateAuthStatus", status);
    },
    getUser({ commit }) {
      return axios
        .get("http://127.0.0.1:8000/api/customer/info")
        .then((response) => {
          commit("setUser", response.data);
          commit("updateAuthStatus", true);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    logout({ commit }) {
      commit("resetAuth");
    },
    get_categories({ commit }) {
      return axios
        .get("http://127.0.0.1:8000/api/categories")
        .then((response) => {
          commit("set_categories", response.data.categories);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    get_new_product({ commit }) {
      return axios
        .get("http://127.0.0.1:8000/api/new/products")
        .then((response) => {
          commit("set_new_products", response.data.new_products);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    get_all_product({ commit }) {
      return axios
        .get("http://127.0.0.1:8000/api/all/products")
        .then((response) => {
          commit("set_all_products", response.data.all_products);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    get_product_details({ commit }, id) {
      return axios
        .get(`http://127.0.0.1:8000/api/product/details/${id}`)
        .then((response) => {
          commit("set_product_details", response.data.product_details);
          commit("set_tags", response.data.tags);
          commit("related_products", response.data.related_products);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    get_carts({ commit }, id) {
      return axios
        .get(`http://127.0.0.1:8000/api/cart/${id}`)
        .then((response) => {
          commit("set_carts", response.data.carts);
        })
        .catch((error) => {
          console.log(error);
        });
    },
    get_orders({ commit }, id) {
      return axios.get(`http://127.0.0.1:8000/api/myorder/${id}`)
      .then(response => {
          commit('set_orders', response.data.myorders)
      })
      .catch(error => {
          console.log(error);
      })
    },
    get_colors({ commit }) {
      return axios.get('http://127.0.0.1:8000/api/colors')
      .then(response => {
          commit('set_colors', response.data.colors)
      })
      .catch(error => {
          console.log(error);
      })
    },
  },

  getters: {
    authStatus: (state) => state.isAuthenticated,
    user: (state) => state.user,
    categories: (state) => state.categories,
    new_products: (state) => state.new_products,
    all_products: (state) => state.all_products,
    product_details: (state) => state.product_details,
    tags: (state) => state.tags,
    related_products: (state) => state.related_products,
    carts: (state) => state.carts,
    orders: (state) => state.orders,
    colors: (state) => state.colors,
  },
});