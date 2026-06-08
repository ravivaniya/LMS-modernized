import client from './client';
import type { BookRequest, PaginatedResponse } from '@/types';

export const getBookRequests = (params?: { page?: number }) =>
  client.get<PaginatedResponse<BookRequest>>('/book-requests', { params });

export const createBookRequest = (data: { title: string; author?: string; publisher?: string; edition?: string }) =>
  client.post<BookRequest>('/book-requests', data);

export const updateBookRequest = (id: number, status: string, notes?: string) =>
  client.put<BookRequest>(`/book-requests/${id}`, { status, notes });

export const getDashboardStats = () => client.get('/dashboard/stats');
