import client from './client';
import type { Loan, PaginatedResponse } from '@/types';

export const getLoans = (params?: { status?: 'active' | 'all'; user_id?: number; book_id?: string; page?: number }) =>
  client.get<PaginatedResponse<Loan>>('/loans', { params });

export const getLoan = (id: number) => client.get<Loan>(`/loans/${id}`);

export const getUserLoans = (userId: number) => client.get<Loan[]>(`/loans/user/${userId}`);

export const issueLoan = (book_id: string, user_id: number) =>
  client.post<Loan>('/loans', { book_id, user_id });

export const returnLoan = (id: number, fine: number) =>
  client.put<Loan>(`/loans/${id}/return`, { fine });

export const renewLoan = (id: number) => client.put<Loan>(`/loans/${id}/renew`);

export const notifyLoan = (id: number) => client.post(`/loans/${id}/notify`);

export const payFine = (id: number) => client.put<Loan>(`/loans/${id}/pay-fine`);

export const getReceipt = (id: number) => client.get(`/loans/${id}/receipt`);

export const getLoansReport = (params?: { from?: string; to?: string; page?: number }) =>
  client.get('/reports/loans', { params });

export const getFinesReport = (params?: { page?: number; paid?: 'yes' | 'no' }) =>
  client.get('/reports/fines', { params });
