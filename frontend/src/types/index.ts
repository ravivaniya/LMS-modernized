export type Role = 'admin' | 'librarian' | 'member';

export interface AuthUser {
  id: number;
  name: string;
  email: string | null;
  member_id: string | null;
  role: Role;
  must_change_password: boolean;
}

export interface Book {
  id: string;
  title: string;
  author?: string;
  publisher?: string;
  book_type?: string;
  category?: string;
  author_id?: number | null;
  publisher_id?: number | null;
  book_type_id?: number | null;
  category_id?: number | null;
  edition?: string | null;
  pages?: number | null;
  price?: number;
  source?: string | null;
  copies_total?: number;
  copies_available?: number;
}

export interface Loan {
  id: number;
  book_id: string;
  book_title?: string;
  book_author?: string;
  user_id: number;
  user_name?: string;
  member_id?: string;
  issued_at: string;
  due_at: string;
  returned_at?: string | null;
  return_status: 0 | 1;
  fine: number;
  fine_paid: boolean;
  fine_paid_at?: string | null;
  renewal_count: number;
  is_overdue: boolean;
  days_overdue: number;
}

export interface User {
  id: number;
  member_id?: string | null;
  name: string;
  email?: string | null;
  mobile?: string | null;
  address?: string | null;
  department?: string | null;
  role: Role;
  created_at?: string;
}

export interface Reference {
  id: number;
  name: string;
  email?: string | null;
  mobile?: string | null;
}

export interface BookRequest {
  id: number;
  user_id: number;
  user?: User;
  title: string;
  author?: string | null;
  publisher?: string | null;
  edition?: string | null;
  status: 'pending' | 'approved' | 'rejected';
  notes?: string | null;
  created_at?: string;
}

export interface DashboardStats {
  total_books: number;
  active_loans: number;
  overdue_loans: number;
  fines_outstanding: number;
  total_users: number;
  users_by_role: Record<Role, number>;
}

export interface PaginatedResponse<T> {
  data: T[];
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}
