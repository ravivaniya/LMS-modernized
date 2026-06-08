import client from './client';
import type { AuthUser } from '@/types';

export const login = (username: string, password: string) =>
  client.post<{ token: string; user: AuthUser }>('/auth/login', { username, password });

export const logout = () => client.post('/auth/logout');

export const me = () => client.get<AuthUser>('/auth/me');

export const changePassword = (current_password: string, password: string, password_confirmation: string) =>
  client.post('/auth/change-password', { current_password, password, password_confirmation });

export const forgotPassword = (email: string) =>
  client.post('/auth/forgot-password', { email });

export const updateProfile = (data: Partial<{ name: string; mobile: string; address: string; department: string }>) =>
  client.put('/profile', data);
