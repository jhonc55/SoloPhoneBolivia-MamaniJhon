import api from './api'

export const authService = {

  login(data:any) {
    return api.post('/login', data)
  },

  logout() {
    return api.post('/logout')
  }

}