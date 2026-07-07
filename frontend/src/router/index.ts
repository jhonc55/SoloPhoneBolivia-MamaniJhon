import { createRouter, createWebHistory } from 'vue-router'

import Home from '@/pages/public/Home.vue'
import Catalog from '@/pages/public/Catalog.vue'
import Login from '@/pages/auth/Login.vue'

import AdminLayout from '@/layouts/AdminLayout.vue'

import Dashboard from '@/pages/admin/Dashboard.vue'
import Products from '@/pages/admin/Products.vue'
import CreateProduct from '@/pages/admin/CreateProduct.vue'
import EditProduct from '@/pages/admin/EditProduct.vue'
import Audit from '@/pages/admin/Audit.vue'
import Users from '@/pages/admin/Users.vue'
import Sales from '@/pages/admin/Sales.vue'
import Reports from '@/pages/admin/Reports.vue'
import PublicLayout from '@/layouts/PublicLayout.vue'
import ProductDetail from '@/pages/public/ProductDetail.vue'
import Categories from '@/pages/admin/Categories.vue'
import Brands from '@/pages/admin/Brands.vue'
import Customers from '@/pages/admin/Customers.vue'
import CreateUser from '@/pages/admin/CreateUser.vue'
import EditUser from '@/pages/admin/EditUser.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      component: PublicLayout,
      children: [
        {
          path: '',
          component: Home,
        },
        {
          path: 'catalogo',
          component: Catalog,
        },
        {
          path: '/producto/:id',
          name: 'product-detail',
          component: ProductDetail
        },
      ],
    },
    {
      path: '/login',
      component: Login,
    },

    {
      path: '/admin',
      component: AdminLayout,
      children: [
        {
          path: 'dashboard',
          component: Dashboard,
        },
        {
          path: 'productos',
          component: Products,
        },
        {
          path: 'productos/crear',
          component: CreateProduct,
        },
        {
          path: 'productos/:id/editar',
          component: EditProduct,
        },
        {
          path: 'ventas',
          component: Sales,
        },
        {
          path: 'clientes',
          component: Customers,
        },
        {
          path: 'categorias',
          component: Categories,
        },
        {
          path: 'marcas',
          component: Brands,
        },
        {
          path: 'usuarios',
          component: Users,
        },
        {
          path: 'usuarios/crear',
          component: CreateUser,
        },
        {
          path: 'usuarios/:id/editar',
          component: EditUser,
        },
        {
          path: 'auditoria',
          component: Audit,
        },
        {
          path: 'reportes',
          component: Reports,
        },

      ],
    },
  ],
})

router.beforeEach((to, from, next) => {

  const user = JSON.parse(
    localStorage.getItem('user') || 'null'
  )

  // Requiere login para todo admin
  if (
    to.path.startsWith('/admin')
    && !user
  ) {
    return next('/login')
  }

  // Rutas exclusivas de administrador
  const adminRoutes = [
    '/admin/usuarios',
    '/admin/auditoria'
  ]

  if (
    adminRoutes.includes(to.path)
    && user?.role?.name !== 'Administrador'
  ) {
    return next('/admin/dashboard')
  }

  next()

})

export default router