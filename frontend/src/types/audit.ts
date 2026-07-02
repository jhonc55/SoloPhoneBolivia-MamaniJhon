export interface AuditLog {
  id: number
  date: string
  user: string
  action: string
  module: string
}