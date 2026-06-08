import { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { useForm } from 'react-hook-form';
import toast from 'react-hot-toast';
import { getBookRequests, createBookRequest, updateBookRequest } from '@/api/bookRequests';
import { useAuthStore } from '@/stores/authStore';
import type { BookRequest } from '@/types';

export default function BookRequestsPage() {
  const qc = useQueryClient();
  const user = useAuthStore((s) => s.user);
  const canManage = user?.role !== 'member';
  const [page, setPage] = useState(1);

  const { data, isLoading } = useQuery({
    queryKey: ['book-requests', page],
    queryFn: () => getBookRequests({ page }).then((r) => r.data),
  });

  const { register, handleSubmit, reset, formState: { isSubmitting } } = useForm();

  const createMut = useMutation({
    mutationFn: createBookRequest,
    onSuccess: () => { qc.invalidateQueries({ queryKey: ['book-requests'] }); reset(); toast.success('Request submitted.'); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Failed.'),
  });

  const updateMut = useMutation({
    mutationFn: ({ id, status }: { id: number; status: string }) => updateBookRequest(id, status),
    onSuccess: () => { qc.invalidateQueries({ queryKey: ['book-requests'] }); toast.success('Status updated.'); },
  });

  const statusColor = (s: string) => s === 'approved' ? 'bg-green-100 text-green-700' : s === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700';

  return (
    <div>
      <h1 className="text-2xl font-bold mb-6">Book Requests</h1>

      {user?.role === 'member' && (
        <div className="bg-white rounded-xl shadow p-6 mb-6">
          <h2 className="font-semibold mb-4">Request a Book</h2>
          <form onSubmit={handleSubmit((d) => createMut.mutate(d as any))} className="grid grid-cols-2 gap-3">
            <div className="col-span-2">
              <label className="block text-sm font-medium mb-1">Book Title *</label>
              <input {...register('title', { required: true })} className="w-full border rounded-lg px-3 py-2 text-sm" />
            </div>
            <div>
              <label className="block text-sm font-medium mb-1">Author</label>
              <input {...register('author')} className="w-full border rounded-lg px-3 py-2 text-sm" />
            </div>
            <div>
              <label className="block text-sm font-medium mb-1">Publisher</label>
              <input {...register('publisher')} className="w-full border rounded-lg px-3 py-2 text-sm" />
            </div>
            <div className="col-span-2">
              <button type="submit" disabled={isSubmitting} className="bg-blue-600 text-white rounded-lg px-6 py-2 text-sm font-medium hover:bg-blue-700 disabled:opacity-50">
                Submit Request
              </button>
            </div>
          </form>
        </div>
      )}

      {isLoading ? <div className="text-gray-500">Loading...</div> : (
        <div className="bg-white rounded-xl shadow overflow-hidden text-sm">
          <table className="w-full">
            <thead className="bg-gray-50 text-gray-600 text-left">
              <tr>
                {['Title', 'Author', 'Requested By', 'Status', canManage ? 'Action' : ''].filter(Boolean).map((h) => (
                  <th key={h} className="px-4 py-3">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y">
              {(data?.data ?? []).map((req: BookRequest) => (
                <tr key={req.id} className="hover:bg-gray-50">
                  <td className="px-4 py-2 font-medium">{req.title}</td>
                  <td className="px-4 py-2 text-gray-500">{req.author ?? '—'}</td>
                  <td className="px-4 py-2 text-gray-500">{req.user?.name ?? 'You'}</td>
                  <td className="px-4 py-2">
                    <span className={`px-2 py-0.5 rounded-full text-xs font-medium ${statusColor(req.status)}`}>{req.status}</span>
                  </td>
                  {canManage && (
                    <td className="px-4 py-2">
                      {req.status === 'pending' && (
                        <div className="flex gap-1">
                          <button onClick={() => updateMut.mutate({ id: req.id, status: 'approved' })} className="text-xs px-2 py-0.5 bg-green-600 text-white rounded hover:bg-green-700">Approve</button>
                          <button onClick={() => updateMut.mutate({ id: req.id, status: 'rejected' })} className="text-xs px-2 py-0.5 bg-red-500 text-white rounded hover:bg-red-600">Reject</button>
                        </div>
                      )}
                    </td>
                  )}
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
}
