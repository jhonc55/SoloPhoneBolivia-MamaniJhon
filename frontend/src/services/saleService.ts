import api from './api'

export const saleService = {
  getAll() {
    return api.get('/sales')
  },

  create(data: any) {
    return api.post('/sales', data)
  }
}