import { defineStore } from 'pinia'

export interface AuditLog {
  id: number
  date: string
  user: string
  action: string
  module: string
}

export const useAuditStore = defineStore('audit', {
  state: () => ({
    logs: JSON.parse(
      localStorage.getItem('auditLogs') || '[]'
    ) as AuditLog[],
  }),

  actions: {
    addLog(
      action: string,
      module: string,
    ) {
      this.logs.unshift({
        id: Date.now(),
        date: new Date().toLocaleString(),
        user: 'Administrador',
        action,
        module,
      })

      localStorage.setItem(
        'auditLogs',
        JSON.stringify(this.logs),
      )
    },
  },
})