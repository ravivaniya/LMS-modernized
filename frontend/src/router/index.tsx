import { createBrowserRouter, Navigate } from 'react-router-dom';
import AppLayout from '@/components/layout/AppLayout';
import ProtectedRoute from '@/components/layout/ProtectedRoute';

import LoginPage from '@/pages/auth/LoginPage';
import ChangePasswordPage from '@/pages/auth/ChangePasswordPage';
import DashboardPage from '@/pages/dashboard/DashboardPage';
import BooksListPage from '@/pages/books/BooksListPage';
import AddBookPage from '@/pages/books/AddBookPage';
import EditBookPage from '@/pages/books/EditBookPage';
import BookImportPage from '@/pages/books/BookImportPage';
import LoansPage from '@/pages/loans/LoansPage';
import IssueBookPage from '@/pages/loans/IssueBookPage';
import ReceiptPage from '@/pages/loans/ReceiptPage';
import LoanReportPage from '@/pages/loans/LoanReportPage';
import FineReportPage from '@/pages/loans/FineReportPage';
import UsersListPage from '@/pages/users/UsersListPage';
import AddUserPage from '@/pages/users/AddUserPage';
import ReferencePage from '@/pages/references/ReferencePage';
import BookRequestsPage from '@/pages/requests/BookRequestsPage';
import ProfilePage from '@/pages/auth/ProfilePage';
import MemberDashboardPage from '@/pages/member/MemberDashboardPage';
import { useAuthStore } from '@/stores/authStore';

export const router = createBrowserRouter([
  { path: '/login', element: <LoginPage /> },
  {
    element: <ProtectedRoute><AppLayout /></ProtectedRoute>,
    children: [
      { path: '/', element: <RoleBasedHome /> },
      { path: '/dashboard', element: <ProtectedRoute roles={['admin','librarian']}><DashboardPage /></ProtectedRoute> },
      { path: '/my-loans', element: <ProtectedRoute roles={['member']}><MemberDashboardPage /></ProtectedRoute> },
      { path: '/books', element: <BooksListPage /> },
      { path: '/books/add', element: <ProtectedRoute roles={['admin','librarian']}><AddBookPage /></ProtectedRoute> },
      { path: '/books/:id/edit', element: <ProtectedRoute roles={['admin','librarian']}><EditBookPage /></ProtectedRoute> },
      { path: '/books/import', element: <ProtectedRoute roles={['admin','librarian']}><BookImportPage /></ProtectedRoute> },
      { path: '/loans', element: <ProtectedRoute roles={['admin','librarian']}><LoansPage /></ProtectedRoute> },
      { path: '/loans/issue', element: <ProtectedRoute roles={['admin','librarian']}><IssueBookPage /></ProtectedRoute> },
      { path: '/loans/:id/receipt', element: <ProtectedRoute roles={['admin','librarian']}><ReceiptPage /></ProtectedRoute> },
      { path: '/reports/loans', element: <ProtectedRoute roles={['admin','librarian']}><LoanReportPage /></ProtectedRoute> },
      { path: '/reports/fines', element: <ProtectedRoute roles={['admin','librarian']}><FineReportPage /></ProtectedRoute> },
      { path: '/users', element: <ProtectedRoute roles={['admin']}><UsersListPage /></ProtectedRoute> },
      { path: '/users/add', element: <ProtectedRoute roles={['admin']}><AddUserPage /></ProtectedRoute> },
      { path: '/references/:type', element: <ProtectedRoute roles={['admin','librarian']}><ReferencePage /></ProtectedRoute> },
      { path: '/requests', element: <BookRequestsPage /> },
      { path: '/profile', element: <ProfilePage /> },
      { path: '/change-password', element: <ChangePasswordPage /> },
    ],
  },
]);

function RoleBasedHome() {
  const user = useAuthStore((s) => s.user);
  return <Navigate to={user?.role === 'member' ? '/my-loans' : '/dashboard'} replace />;
}
