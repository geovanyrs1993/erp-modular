import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/core/auth/auth.store'

import inventarioRoutes from '@/modules/inventario/routes'
import facturacionRoutes from '@/modules/facturacion/routes'
import finanzasRoutes from '@/modules/finanzas/routes'
import rrhhRoutes from '@/modules/rrhh/routes'

const moduleRoutes = [
  ...inventarioRoutes,
  ...facturacionRoutes,
  ...finanzasRoutes,
  ...rrhhRoutes,
]

const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('@/core/auth/LoginView.vue'),
    meta: { public: true },
  },
  {
    path: '/',
    component: () => import('@/core/layout/AppShell.vue'),
    redirect: { name: 'inventario.list' },
    children: [
      { path: '', name: 'home', redirect: { name: 'inventario.list' } },
      ...moduleRoutes,
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Guard global: exige sesión válida y, si la ruta declara permiso, lo valida
router.beforeEach((to) => {
  const auth = useAuthStore()

  if (!to.meta.public && !auth.isAuthenticated) {
    return { name: 'login' }
  }

  if (to.meta.permission && !auth.hasPermission(to.meta.permission)) {
    return { name: 'home' }
  }

  return true
})

export default router
