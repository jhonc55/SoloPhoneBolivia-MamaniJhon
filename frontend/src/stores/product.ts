import { defineStore } from 'pinia'

export interface Product {
  id: number
  brand: string
  model: string
  imei?: string
  color?: string
  capacity?: string
  description?: string
  price: number
  status: string
}

export const useProductStore = defineStore('products', {
  state: () => ({
    products:
      JSON.parse(
        localStorage.getItem('products') || 'null'
      ) ||
      [
        {
          id: 1,
          brand: 'Samsung',
          model: 'Galaxy S24',
          price: 4500,
          status: 'Nuevo',
        },
        {
          id: 2,
          brand: 'Apple',
          model: 'iPhone 13',
          price: 3800,
          status: 'Reacondicionado',
        },
      ],
  }),

  getters: {
    totalProducts: (state) => state.products.length,

    totalNewProducts: (state) =>
      state.products.filter(
        (p) => p.status === 'Nuevo',
      ).length,

    totalRefurbishedProducts: (state) =>
      state.products.filter(
        (p) => p.status === 'Reacondicionado',
      ).length,
    getProductById: (state) => {
      return (id: number) =>
        state.products.find(
          product => product.id === id
        )
    },
  },

  actions: {
    addProduct(product: Product) {
      this.products.push(product)

      localStorage.setItem(
        'products',
        JSON.stringify(this.products)
      )
    },
    deleteProduct(id: number) {
      this.products = this.products.filter(
        product => product.id !== id
      )

      localStorage.setItem(
        'products',
        JSON.stringify(this.products)
      )
    },

    updateProduct(updatedProduct: Product) {
      const index = this.products.findIndex(
        product => product.id === updatedProduct.id
      )

      if (index !== -1) {
        this.products[index] = updatedProduct

        localStorage.setItem(
          'products',
          JSON.stringify(this.products)
        )
      }
    }
  },
})
function saveToLocalStorage(products: Product[]) {
  localStorage.setItem(
    'products',
    JSON.stringify(products),
  )
}