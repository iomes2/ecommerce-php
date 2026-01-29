import { createRouter, createWebHistory } from "vue-router";
import Home from "../views/Home.vue";
import Checkout from "../views/Checkout.vue";
import ProductDetail from "../components/Products/ProductDetail.vue";
import LoginForm from "../components/Auth/LoginForm.vue";
import RegisterForm from "../components/Auth/RegisterForm.vue";
import Search from "../views/Search.vue";
import Profile from "../views/Profile.vue";
import Orders from "../views/Orders.vue";

const routes = [
  {
    path: "/",
    name: "Home",
    component: Home,
  },
  {
    path: "/busca",
    name: "Search",
    component: Search,
  },
  {
    path: "/produto/:id",
    name: "ProductDetail",
    component: ProductDetail,
  },
  {
    path: "/checkout",
    name: "Checkout",
    component: Checkout,
  },
  {
    path: "/login",
    name: "Login",
    component: LoginForm,
    meta: { requiresGuest: true },
  },
  {
    path: "/cadastro",
    name: "Register",
    component: RegisterForm,
    meta: { requiresGuest: true },
  },
  {
    path: "/meu-perfil",
    name: "Profile",
    component: Profile,
    meta: { requiresAuth: true },
  },
  {
    path: "/meus-pedidos",
    name: "Orders",
    component: Orders,
    meta: { requiresAuth: true },
  },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(_to, _from, savedPosition) {
    if (savedPosition) {
      return savedPosition;
    } else {
      return { top: 0 };
    }
  },
});

router.beforeEach((to, _from, next) => {
  const token = localStorage.getItem("auth_token");
  const isAuthenticated = !!token;

  if (to.meta.requiresGuest && isAuthenticated) {
    next("/");
    return;
  }

  if (to.meta.requiresAuth && !isAuthenticated) {
    next("/login");
    return;
  }

  next();
});

export default router;
