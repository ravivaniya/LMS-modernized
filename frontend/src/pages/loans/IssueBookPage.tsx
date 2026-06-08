import { useState } from 'react';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';
import toast from 'react-hot-toast';
import { issueLoan } from '@/api/loans';

export default function IssueBookPage() {
  const navigate = useNavigate();
  const qc = useQueryClient();
  const [bookId, setBookId] = useState('');
  const [userId, setUserId] = useState('');

  const mut = useMutation({
    mutationFn: () => issueLoan(bookId.trim(), Number(userId)),
    onSuccess: (res) => {
      qc.invalidateQueries({ queryKey: ['loans'] });
      toast.success('Book issued successfully.');
      navigate(`/loans/${res.data.id}/receipt`);
    },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Issue failed.'),
  });

  return (
    <div className="max-w-md">
      <h1 className="text-2xl font-bold mb-6">Issue Book</h1>
      <div className="bg-white rounded-xl shadow p-6 space-y-4">
        <div>
          <label className="block text-sm font-medium mb-1">Book ID</label>
          <input
            value={bookId}
            onChange={(e) => setBookId(e.target.value)}
            placeholder="Enter book ID"
            className="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>
        <div>
          <label className="block text-sm font-medium mb-1">User ID (numeric)</label>
          <input
            value={userId}
            onChange={(e) => setUserId(e.target.value)}
            type="number"
            placeholder="Enter user ID"
            className="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>
        <div className="flex gap-3">
          <button
            disabled={!bookId || !userId || mut.isPending}
            onClick={() => mut.mutate()}
            className="bg-blue-600 text-white rounded-lg px-6 py-2 text-sm font-medium hover:bg-blue-700 disabled:opacity-50"
          >
            {mut.isPending ? 'Issuing...' : 'Issue Book'}
          </button>
          <button onClick={() => navigate('/loans')} className="border rounded-lg px-6 py-2 text-sm hover:bg-gray-50">
            Cancel
          </button>
        </div>
      </div>
    </div>
  );
}
