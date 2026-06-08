import { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';
import toast from 'react-hot-toast';
import { getLoans, returnLoan, renewLoan, notifyLoan, payFine } from '@/api/loans';
import { Plus, Receipt } from 'lucide-react';
import type { Loan } from '@/types';

export default function LoansPage() {
  const navigate = useNavigate();
  const qc = useQueryClient();
  const [status, setStatus] = useState<'active' | 'all'>('active');
  const [page, setPage] = useState(1);
  const [fine, setFine] = useState<Record<number, string>>({});
  const [returning, setReturning] = useState<number | null>(null);

  const { data, isLoading } = useQuery({
    queryKey: ['loans', status, page],
    queryFn: () => getLoans({ status, page }).then((r) => r.data),
  });

  const returnMut = useMutation({
    mutationFn: ({ id, fineAmt }: { id: number; fineAmt: number }) => returnLoan(id, fineAmt),
    onSuccess: () => { qc.invalidateQueries({ queryKey: ['loans'] }); toast.success('Book returned.'); setReturning(null); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Failed.'),
  });

  const renewMut = useMutation({
    mutationFn: renewLoan,
    onSuccess: () => { qc.invalidateQueries({ queryKey: ['loans'] }); toast.success('Loan renewed.'); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Failed.'),
  });

  const notifyMut = useMutation({
    mutationFn: notifyLoan,
    onSuccess: () => toast.success('Reminder sent.'),
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Failed.'),
  });

  const payFineMut = useMutation({
    mutationFn: payFine,
    onSuccess: () => { qc.invalidateQueries({ queryKey: ['loans'] }); toast.success('Fine marked as paid.'); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Failed.'),
  });

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h1 className="text-2xl font-bold">Loans</h1>
        <button onClick={() => navigate('/loans/issue')} className="flex items-center gap-1 bg-blue-600 text-white rounded-lg px-3 py-2 text-sm hover:bg-blue-700">
          <Plus size={16} /> Issue Book
        </button>
      </div>

      <div className="flex gap-2 mb-4">
        {(['active', 'all'] as const).map((s) => (
          <button
            key={s}
            onClick={() => { setStatus(s); setPage(1); }}
            className={`px-4 py-1.5 rounded-full text-sm font-medium ${status === s ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600'}`}
          >
            {s === 'active' ? 'Active' : 'All'}
          </button>
        ))}
      </div>

      {isLoading ? (
        <div className="text-gray-500">Loading...</div>
      ) : (
        <div className="bg-white rounded-xl shadow overflow-hidden">
          <table className="w-full text-sm">
            <thead className="bg-gray-50 text-gray-600 text-left">
              <tr>
                <th className="px-4 py-3">Book</th>
                <th className="px-4 py-3">Member</th>
                <th className="px-4 py-3">Issued</th>
                <th className="px-4 py-3">Due</th>
                <th className="px-4 py-3">Status</th>
                <th className="px-4 py-3">Fine</th>
                <th className="px-4 py-3">Actions</th>
              </tr>
            </thead>
            <tbody className="divide-y">
              {(data?.data ?? []).map((loan: Loan) => (
                <tr key={loan.id} className="hover:bg-gray-50">
                  <td className="px-4 py-3">
                    <div className="font-medium">{loan.book_title}</div>
                    <div className="text-xs text-gray-400">{loan.book_author}</div>
                  </td>
                  <td className="px-4 py-3">
                    <div>{loan.user_name}</div>
                    <div className="text-xs text-gray-400">{loan.member_id}</div>
                  </td>
                  <td className="px-4 py-3 text-gray-500">{loan.issued_at}</td>
                  <td className="px-4 py-3">
                    <span className={loan.is_overdue ? 'text-red-600 font-medium' : ''}>
                      {loan.due_at}
                    </span>
                    {loan.is_overdue && <div className="text-xs text-red-400">{loan.days_overdue}d overdue</div>}
                  </td>
                  <td className="px-4 py-3">
                    {loan.return_status === 1 ? (
                      <span className="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs">Returned</span>
                    ) : loan.is_overdue ? (
                      <span className="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs">Overdue</span>
                    ) : (
                      <span className="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs">Active</span>
                    )}
                  </td>
                  <td className="px-4 py-3">
                    {loan.fine > 0 ? (
                      <div>
                        <span className={`font-medium ${loan.fine_paid ? 'text-gray-400 line-through' : 'text-red-600'}`}>
                          ₹{loan.fine}
                        </span>
                        {loan.fine_paid ? (
                          <div className="text-xs text-green-600">Paid {loan.fine_paid_at}</div>
                        ) : (
                          loan.return_status === 1 && (
                            <button
                              onClick={() => payFineMut.mutate(loan.id)}
                              className="block mt-0.5 text-xs px-2 py-0.5 bg-green-600 text-white rounded hover:bg-green-700"
                            >
                              Mark Paid
                            </button>
                          )
                        )}
                      </div>
                    ) : (
                      <span className="text-gray-300">—</span>
                    )}
                  </td>
                  <td className="px-4 py-3">
                    <div className="flex flex-wrap gap-1">
                      <button onClick={() => navigate(`/loans/${loan.id}/receipt`)} className="text-gray-500 hover:text-gray-700 p-1" title="Receipt">
                        <Receipt size={14} />
                      </button>
                      {loan.return_status === 0 && (
                        <>
                          <button onClick={() => renewMut.mutate(loan.id)} className="text-xs px-2 py-0.5 border rounded hover:bg-gray-50">
                            Renew
                          </button>
                          <button onClick={() => setReturning(loan.id)} className="text-xs px-2 py-0.5 bg-green-600 text-white rounded hover:bg-green-700">
                            Return
                          </button>
                          <button onClick={() => notifyMut.mutate(loan.id)} className="text-xs px-2 py-0.5 border rounded hover:bg-gray-50">
                            Remind
                          </button>
                        </>
                      )}
                    </div>
                    {returning === loan.id && (
                      <div className="mt-2 flex gap-1 items-center">
                        <input
                          type="number"
                          placeholder="Fine ₹"
                          value={fine[loan.id] ?? '0'}
                          onChange={(e) => setFine((f) => ({ ...f, [loan.id]: e.target.value }))}
                          className="w-20 border rounded px-2 py-0.5 text-xs"
                        />
                        <button
                          onClick={() => returnMut.mutate({ id: loan.id, fineAmt: Number(fine[loan.id] ?? 0) })}
                          className="text-xs px-2 py-0.5 bg-green-600 text-white rounded hover:bg-green-700"
                        >
                          Confirm
                        </button>
                        <button onClick={() => setReturning(null)} className="text-xs px-2 py-0.5 border rounded">Cancel</button>
                      </div>
                    )}
                  </td>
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
