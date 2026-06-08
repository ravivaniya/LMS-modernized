import client from './client';
import type { Reference } from '@/types';

export type RefType = 'authors' | 'publishers' | 'categories' | 'book-types';

export const getReferences = (type: RefType) => client.get<Reference[]>(`/${type}`);

export const createReference = (type: RefType, data: Partial<Reference>) =>
  client.post<Reference>(`/${type}`, data);

export const updateReference = (type: RefType, id: number, data: Partial<Reference>) =>
  client.put<Reference>(`/${type}/${id}`, data);

export const deleteReference = (type: RefType, id: number) =>
  client.delete(`/${type}/${id}`);
