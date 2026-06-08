import { useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import { getLoansReport } from '@/api/loans';
import { Printer } from 'lucide-react';
import type { Loan } from '@/types';

export default function LoanReportPage() {
  const [from, setFrom] = useState('');
  const [to, setTo] = useState('');
  const [page, setPage] = useState(1);

  const { data, isLoading } = useQuery({
    queryKey: ['report-loans', from, to, page],
    queryFn: () => getLoansReport({ from: from || undefined, to: to || undefined, page }).then((r) => r.data),
  });

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h1 className="text-2xl font-bold">Loan Report</h1>
        <button onClick={() => window.print()} className="flex items-center gap-2 border rounded-lg px-4 py-2 text-sm hover:bg-gray-50">
          <Printer size={16} /> Print
        </button>
      </div>
      <div className="flex gap-3 mb-4">
        <div>
          <label className="block text-xs text-gray-500 mb-1">From</label>
          <input type="date" value={from} onChange={(e) => setFrom(e.target.value)} className="border rounded-lg px-3 py-1.5 text-sm" />
        </div>
        <div>
          <label className="block text-xs text-gray-500 mb-1">To</label>
          <input type="date" value={to} onChange={(e) => setTo(e.target.value)} className="border rounded-lg px-3 py-1.5 text-sm" />
        </div>
      </div>
      {isLoading ? <div className="text-gray-500">Loading...</div> : (
        <div className="bg-white rounded-xl shadow overflow-hidden text-sm">
          <table className="w-full">
            <thead className="bg-gray-50 text-gray-600 text-left">
              <tr>
                {['#', 'Book', 'Member', 'Issued', 'Due', 'Returned', 'Status', 'Fine'].map((h) => (
                  <th key={h} className="px-4 py-3">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y">
              {(data?.data ?? []).map((loan: Loan) => (
                <tr key={loan.id}>
                  <td className="px-4 py-2">{loan.id}</td>
                  <td className="px-4 py-2">{loan.book_title}</td>
                  <td className="px-4 py-2">{loan.user_name}</td>
                  <td className="px-4 py-2">{loan.issued_at}</td>
                  <td className="px-4 py-2">{loan.due_at}</td>
                  <td className="px-4 py-2">{loan.returned_at ?? '—'}</td>
                  <td className="px-4 py-2">{loan.return_status === 1 ? 'Returned' : loan.is_overdue ? 'Overdue' : 'Active'}</td>
                  <td className="px-4 py-2">{loan.fine ? `₹${loan.fine}` : '—'}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
}
