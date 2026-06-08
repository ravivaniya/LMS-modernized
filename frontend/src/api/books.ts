import client from './client';
import type { Book, PaginatedResponse } from '@/types';

export const getBooks = (params?: { q?: string; by?: string; page?: number }) =>
  client.get<PaginatedResponse<Book>>('/books', { params });

export const getBook = (id: string) => client.get<Book>(`/books/${id}`);

export const createBook = (data: Partial<Book>) => client.post<Book>('/books', data);

export const updateBook = (id: string, data: Partial<Book>) => client.put<Book>(`/books/${id}`, data);

export const deleteBook = (id: string) => client.delete(`/books/${id}`);

export const importBooks = (file: File) => {
  const form = new FormData();
  form.append('file', file);
  return client.post('/books/import', form, { headers: { 'Content-Type': 'multipart/form-data' } });
};
