import { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';
import toast from 'react-hot-toast';
import { getUsers, deleteUser } from '@/api/users';
import { Plus, Trash2 } from 'lucide-react';
import type { User } from '@/types';

export default function UsersListPage() {
  const navigate = useNavigate();
  const qc = useQueryClient();
  const [role, setRole] = useState('');
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const { data, isLoading } = useQuery({
    queryKey: ['users', role, search, page],
    queryFn: () => getUsers({ role: role || undefined, q: search || undefined, page }).then((r) => r.data),
  });

  const deleteMut = useMutation({
    mutationFn: deleteUser,
    onSuccess: () => { qc.invalidateQueries({ queryKey: ['users'] }); toast.success('User deleted.'); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Cannot delete.'),
  });

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h1 className="text-2xl font-bold">Users</h1>
        <button onClick={() => navigate('/users/add')} className="flex items-center gap-1 bg-blue-600 text-white rounded-lg px-3 py-2 text-sm hover:bg-blue-700">
          <Plus size={16} /> Add User
        </button>
      </div>
      <div className="flex gap-2 mb-4">
        <input value={search} onChange={(e) => setSearch(e.target.value)} placeholder="Search..." className="border rounded-lg px-3 py-2 text-sm flex-1" />
        <select value={role} onChange={(e) => setRole(e.target.value)} className="border rounded-lg px-3 py-2 text-sm">
          <option value="">All Roles</option>
          <option value="admin">Admin</option>
          <option value="librarian">Librarian</option>
          <option value="member">Member</option>
        </select>
      </div>
      {isLoading ? <div className="text-gray-500">Loading...</div> : (
        <div className="bg-white rounded-xl shadow overflow-hidden text-sm">
          <table className="w-full">
            <thead className="bg-gray-50 text-gray-600 text-left">
              <tr>
                {['Member ID', 'Name', 'Email', 'Mobile', 'Role', 'Actions'].map((h) => (
                  <th key={h} className="px-4 py-3">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y">
              {(data?.data ?? []).map((user: User) => (
                <tr key={user.id} className="hover:bg-gray-50">
                  <td className="px-4 py-2 font-mono text-xs">{user.member_id ?? '—'}</td>
                  <td className="px-4 py-2 font-medium">{user.name}</td>
                  <td className="px-4 py-2 text-gray-500">{user.email ?? '—'}</td>
                  <td className="px-4 py-2 text-gray-500">{user.mobile ?? '—'}</td>
                  <td className="px-4 py-2">
                    <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${
                      user.role === 'admin' ? 'bg-purple-100 text-purple-700' :
                      user.role === 'librarian' ? 'bg-blue-100 text-blue-700' :
                      'bg-gray-100 text-gray-600'
                    }`}>{user.role}</span>
                  </td>
                  <td className="px-4 py-2">
                    <button onClick={() => { if (confirm('Delete user?')) deleteMut.mutate(user.id); }} className="text-red-500 hover:text-red-700">
                      <Trash2 size={15} />
                    </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
}
