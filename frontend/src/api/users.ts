import client from './client';
import type { User, PaginatedResponse } from '@/types';

export const getUsers = (params?: { role?: string; q?: string; page?: number }) =>
  client.get<PaginatedResponse<User>>('/users', { params });

export const getUser = (id: number) => client.get<User>(`/users/${id}`);

export const createUser = (data: Partial<User> & { password: string }) =>
  client.post<User>('/users', data);

export const updateUser = (id: number, data: Partial<User>) =>
  client.put<User>(`/users/${id}`, data);

export const deleteUser = (id: number) => client.delete(`/users/${id}`);
