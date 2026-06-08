import { useState } from 'react';
import { NavLink } from 'react-router-dom';
import { useAuthStore } from '@/stores/authStore';
import {
  LayoutDashboard, BookOpen, BookMarked, Users,
  FileText, Tag, LogOut, BookPlus, ChevronLeft, ChevronRight, Library
} from 'lucide-react';
import type { Role } from '@/types';

interface NavItem {
  to: string;
  label: string;
  icon: React.ReactNode;
  roles?: Role[];
}

const navItems: NavItem[] = [
  { to: '/dashboard', label: 'Dashboard', icon: <LayoutDashboard size={18} />, roles: ['admin', 'librarian'] },
  { to: '/my-loans', label: 'My Library', icon: <Library size={18} />, roles: ['member'] },
  { to: '/books', label: 'Books', icon: <BookOpen size={18} /> },
  { to: '/loans', label: 'Loans', icon: <BookMarked size={18} />, roles: ['admin', 'librarian'] },
  { to: '/reports/loans', label: 'Loan Report', icon: <FileText size={18} />, roles: ['admin', 'librarian'] },
  { to: '/reports/fines', label: 'Fine Report', icon: <FileText size={18} />, roles: ['admin', 'librarian'] },
  { to: '/users', label: 'Users', icon: <Users size={18} />, roles: ['admin'] },
  { to: '/references/authors', label: 'Authors', icon: <Tag size={18} />, roles: ['admin', 'librarian'] },
  { to: '/references/publishers', label: 'Publishers', icon: <Tag size={18} />, roles: ['admin', 'librarian'] },
  { to: '/references/categories', label: 'Categories', icon: <Tag size={18} />, roles: ['admin', 'librarian'] },
  { to: '/references/book-types', label: 'Book Types', icon: <Tag size={18} />, roles: ['admin', 'librarian'] },
  { to: '/requests', label: 'Book Requests', icon: <BookPlus size={18} /> },
];

export default function Sidebar() {
  const { user, clearAuth } = useAuthStore();
  const [collapsed, setCollapsed] = useState(false);

  const visible = navItems.filter(
    (item) => !item.roles || (user && item.roles.includes(user.role))
  );

  return (
    <aside
      className={`${collapsed ? 'w-16' : 'w-64'} bg-gray-900 text-white flex flex-col min-h-screen transition-all duration-300 ease-in-out shrink-0`}
    >
      <div className={`p-4 border-b border-gray-700 flex items-center ${collapsed ? 'justify-center' : 'justify-between'}`}>
        {!collapsed && (
          <div>
            <h1 className="text-lg font-bold">Library MS</h1>
            {user && <p className="text-gray-400 text-sm mt-1">{user.name} · {user.role}</p>}
          </div>
        )}
        <button
          onClick={() => setCollapsed(!collapsed)}
          className="text-gray-400 hover:text-white transition-colors p-1 rounded hover:bg-gray-700 flex-shrink-0"
          title={collapsed ? 'Expand sidebar' : 'Collapse sidebar'}
        >
          {collapsed ? <ChevronRight size={18} /> : <ChevronLeft size={18} />}
        </button>
      </div>

      <nav className="flex-1 py-4">
        {visible.map((item) => (
          <NavLink
            key={item.to}
            to={item.to}
            title={collapsed ? item.label : undefined}
            className={({ isActive }) =>
              `flex items-center gap-3 py-2.5 text-sm transition-colors hover:bg-gray-800 ${
                collapsed ? 'justify-center px-0' : 'px-6'
              } ${isActive ? 'bg-blue-700 text-white' : 'text-gray-300'}`
            }
          >
            <span className="shrink-0">{item.icon}</span>
            {!collapsed && <span>{item.label}</span>}
          </NavLink>
        ))}
      </nav>

      <div className={`p-4 border-t border-gray-700 ${collapsed ? 'flex flex-col items-center gap-2' : ''}`}>
        {!collapsed && (
          <NavLink to="/profile" className="flex items-center gap-3 px-2 py-2 text-sm text-gray-300 hover:text-white mb-2">
            Profile
          </NavLink>
        )}
        <button
          onClick={clearAuth}
          title={collapsed ? 'Logout' : undefined}
          className={`flex items-center gap-2 text-sm text-gray-400 hover:text-red-400 transition-colors ${
            collapsed ? 'justify-center w-full py-2' : 'w-full px-2 py-1'
          }`}
        >
          <LogOut size={16} />
          {!collapsed && 'Logout'}
        </button>
      </div>
    </aside>
  );
}
