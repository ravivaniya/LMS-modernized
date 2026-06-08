import { useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import { getFinesReport } from '@/api/loans';
import { Printer } from 'lucide-react';

type PaidFilter = 'all' | 'yes' | 'no';

export default function FineReportPage() {
  const [page, setPage] = useState(1);
  const [paid, setPaid] = useState<PaidFilter>('all');

  const { data, isLoading } = useQuery({
    queryKey: ['report-fines', page, paid],
    queryFn: () => getFinesReport({ page, paid: paid === 'all' ? undefined : paid }).then((r) => r.data),
  });

  const summary = (data?.data ?? []).reduce(
    (acc: { total: number; collected: number }, loan: any) => ({
      total: acc.total + Number(loan.fine),
      collected: acc.collected + (loan.fine_paid ? Number(loan.fine) : 0),
    }),
    { total: 0, collected: 0 }
  );

  return (
    <div>
      <div className="flex items-center justify-between mb-6">
        <h1 className="text-2xl font-bold">Fine Report</h1>
        <button onClick={() => window.print()} className="flex items-center gap-2 border rounded-lg px-4 py-2 text-sm hover:bg-gray-50">
          <Printer size={16} /> Print
        </button>
      </div>

      <div className="grid grid-cols-3 gap-4 mb-6">
        <div className="bg-white rounded-xl shadow p-4">
          <div className="text-sm text-gray-500">Total Fines (this page)</div>
          <div className="text-2xl font-bold text-red-600">₹{summary.total.toFixed(2)}</div>
        </div>
        <div className="bg-white rounded-xl shadow p-4">
          <div className="text-sm text-gray-500">Collected (this page)</div>
          <div className="text-2xl font-bold text-green-600">₹{summary.collected.toFixed(2)}</div>
        </div>
        <div className="bg-white rounded-xl shadow p-4">
          <div className="text-sm text-gray-500">Outstanding (this page)</div>
          <div className="text-2xl font-bold text-orange-500">₹{(summary.total - summary.collected).toFixed(2)}</div>
        </div>
      </div>

      <div className="flex gap-2 mb-4">
        {(['all', 'no', 'yes'] as PaidFilter[]).map((f) => (
          <button
            key={f}
            onClick={() => { setPaid(f); setPage(1); }}
            className={`px-4 py-1.5 rounded-full text-sm font-medium ${paid === f ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600'}`}
          >
            {f === 'all' ? 'All' : f === 'no' ? 'Unpaid' : 'Paid'}
          </button>
        ))}
      </div>

      {isLoading ? <div className="text-gray-500">Loading...</div> : (
        <div className="bg-white rounded-xl shadow overflow-hidden text-sm">
          <table className="w-full">
            <thead className="bg-gray-50 text-gray-600 text-left">
              <tr>
                {['Loan #', 'Book', 'Member', 'Due', 'Returned', 'Fine', 'Status'].map((h) => (
                  <th key={h} className="px-4 py-3">{h}</th>
                ))}
              </tr>
            </thead>
            <tbody className="divide-y">
              {(data?.data ?? []).map((loan: any) => (
                <tr key={loan.id} className={loan.fine_paid ? 'bg-green-50' : ''}>
                  <td className="px-4 py-2">{loan.id}</td>
                  <td className="px-4 py-2">{loan.book_title}</td>
                  <td className="px-4 py-2">
                    {loan.user_name}
                    {loan.member_id && <span className="text-gray-400 text-xs ml-1">{loan.member_id}</span>}
                  </td>
                  <td className="px-4 py-2">{loan.due_at}</td>
                  <td className="px-4 py-2">{loan.returned_at ?? '—'}</td>
                  <td className="px-4 py-2 font-medium text-red-600">₹{loan.fine}</td>
                  <td className="px-4 py-2">
                    {loan.fine_paid ? (
                      <span className="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs">
                        Paid {loan.fine_paid_at}
                      </span>
                    ) : (
                      <span className="px-2 py-0.5 bg-orange-100 text-orange-700 rounded-full text-xs">
                        Unpaid
                      </span>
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
