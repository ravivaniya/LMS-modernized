import { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';
import toast from 'react-hot-toast';
import { getBooks, deleteBook } from '@/api/books';
import { useAuthStore } from '@/stores/authStore';
import { Plus, Upload, Pencil, Trash2, Search } from 'lucide-react';
import type { Book } from '@/types';

export default function BooksListPage() {
  const navigate = useNavigate();
  const qc = useQueryClient();
  const user = useAuthStore((s) => s.user);
  const canManage = user?.role !== 'member';

  const [search, setSearch] = useState('');
  const [by, setBy] = useState('all');
  const [page, setPage] = useState(1);

  const { data, isLoading } = useQuery({
    queryKey: ['books', search, by, page],
    queryFn: () => getBooks({ q: search || undefined, by, page }).then((r) => r.data),
  });

  const deleteMut = useMutation({
    mutationFn: deleteBook,
    onSuccess: () => { qc.invalidateQueries({ queryKey: ['books'] }); toast.success('Book deleted.'); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Cannot delete.'),
  });

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h1 className="text-2xl font-bold">Books</h1>
        {canManage && (
          <div className="flex gap-2">
            <button onClick={() => navigate('/books/import')} className="flex items-center gap-1 border rounded-lg px-3 py-2 text-sm hover:bg-gray-50">
              <Upload size={16} /> Import
            </button>
            <button onClick={() => navigate('/books/add')} className="flex items-center gap-1 bg-blue-600 text-white rounded-lg px-3 py-2 text-sm hover:bg-blue-700">
              <Plus size={16} /> Add Book
            </button>
          </div>
        )}
      </div>

      <div className="flex gap-2 mb-4">
        <div className="relative flex-1">
          <Search size={16} className="absolute left-3 top-2.5 text-gray-400" />
          <input
            value={search}
            onChange={(e) => { setSearch(e.target.value); setPage(1); }}
            placeholder="Search books..."
            className="w-full pl-9 pr-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>
        <select value={by} onChange={(e) => setBy(e.target.value)} className="border rounded-lg px-3 py-2 text-sm">
          <option value="all">All Fields</option>
          <option value="title">Title</option>
          <option value="author">Author</option>
          <option value="publisher">Publisher</option>
          <option value="category">Category</option>
        </select>
      </div>

      {isLoading ? (
        <div className="text-gray-500">Loading...</div>
      ) : (
        <div className="bg-white rounded-xl shadow overflow-hidden">
          <table className="w-full text-sm">
            <thead className="bg-gray-50 text-gray-600 text-left">
              <tr>
                <th className="px-4 py-3">ID</th>
                <th className="px-4 py-3">Title</th>
                <th className="px-4 py-3">Author</th>
                <th className="px-4 py-3">Category</th>
                <th className="px-4 py-3">Status</th>
                {canManage && <th className="px-4 py-3">Actions</th>}
              </tr>
            </thead>
            <tbody className="divide-y">
              {(data?.data ?? []).map((book: Book) => (
                <tr key={book.id} className="hover:bg-gray-50">
                  <td className="px-4 py-3 font-mono text-xs">{book.id}</td>
                  <td className="px-4 py-3 font-medium">{book.title}</td>
                  <td className="px-4 py-3 text-gray-500">{book.author ?? '—'}</td>
                  <td className="px-4 py-3 text-gray-500">{book.category ?? '—'}</td>
                  <td className="px-4 py-3">
                    <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${(book.copies_available ?? 0) > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}`}>
                      {book.copies_available ?? 0}/{book.copies_total ?? 1} available
                    </span>
                  </td>
                  {canManage && (
                    <td className="px-4 py-3 flex gap-2">
                      <button onClick={() => navigate(`/books/${book.id}/edit`)} className="text-blue-600 hover:text-blue-800">
                        <Pencil size={15} />
                      </button>
                      <button
                        onClick={() => { if (confirm('Delete this book?')) deleteMut.mutate(book.id); }}
                        className="text-red-500 hover:text-red-700"
                      >
                        <Trash2 size={15} />
                      </button>
                    </td>
                  )}
                </tr>
              ))}
            </tbody>
          </table>
          {(data?.last_page ?? 1) > 1 && (
            <div className="flex justify-between items-center px-4 py-3 border-t text-sm">
              <span className="text-gray-500">Page {data?.current_page} of {data?.last_page}</span>
              <div className="flex gap-2">
                <button disabled={page <= 1} onClick={() => setPage(p => p - 1)} className="px-3 py-1 border rounded disabled:opacity-40">Prev</button>
                <button disabled={page >= (data?.last_page ?? 1)} onClick={() => setPage(p => p + 1)} className="px-3 py-1 border rounded disabled:opacity-40">Next</button>
              </div>
            </div>
          )}
        </div>
      )}
    </div>
  );
}
