import { useQuery } from '@tanstack/react-query';
import { useAuthStore } from '@/stores/authStore';
import { getUserLoans } from '@/api/loans';
import { BookMarked, AlertTriangle, IndianRupee, Clock } from 'lucide-react';
import type { Loan } from '@/types';

export default function MemberDashboardPage() {
  const user = useAuthStore((s) => s.user);

  const { data: loans = [], isLoading } = useQuery<Loan[]>({
    queryKey: ['my-loans', user?.id],
    queryFn: () => getUserLoans(user!.id).then((r) => r.data),
    enabled: !!user,
  });

  const active = loans.filter((l) => l.return_status === 0);
  const overdue = active.filter((l) => l.is_overdue);
  const unpaidFines = loans.filter((l) => l.fine > 0 && !l.fine_paid);
  const totalFineOwed = unpaidFines.reduce((sum, l) => sum + Number(l.fine), 0);

  if (isLoading) return <div className="text-gray-500">Loading...</div>;

  return (
    <div>
      <div className="mb-6">
        <h1 className="text-2xl font-bold">My Library</h1>
        {user && <p className="text-gray-500 text-sm mt-1">Welcome back, {user.name}</p>}
      </div>

      <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <StatCard icon={<BookMarked size={20} />} label="Active Loans" value={active.length} color="blue" />
        <StatCard icon={<AlertTriangle size={20} />} label="Overdue" value={overdue.length} color={overdue.length > 0 ? 'red' : 'gray'} />
        <StatCard icon={<IndianRupee size={20} />} label="Fine Owed" value={`₹${totalFineOwed.toFixed(2)}`} color={totalFineOwed > 0 ? 'orange' : 'gray'} />
        <StatCard icon={<Clock size={20} />} label="Total Loans" value={loans.length} color="gray" />
      </div>

      {overdue.length > 0 && (
        <div className="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
          <h2 className="font-semibold text-red-700 mb-3">Overdue Books</h2>
          <div className="space-y-2">
            {overdue.map((loan) => (
              <div key={loan.id} className="flex items-center justify-between bg-white rounded-lg px-4 py-2 text-sm border border-red-100">
                <div>
                  <span className="font-medium">{loan.book_title}</span>
                  {loan.book_author && <span className="text-gray-400 ml-2">{loan.book_author}</span>}
                </div>
                <span className="text-red-600 font-medium">{loan.days_overdue}d overdue</span>
              </div>
            ))}
          </div>
        </div>
      )}

      <div className="bg-white rounded-xl shadow overflow-hidden">
        <div className="px-4 py-3 border-b">
          <h2 className="font-semibold">Active Loans</h2>
        </div>
        {active.length === 0 ? (
          <div className="px-4 py-8 text-center text-gray-400 text-sm">No active loans.</div>
        ) : (
          <table className="w-full text-sm">
            <thead className="bg-gray-50 text-gray-600 text-left">
              <tr>
                <th className="px-4 py-3">Book</th>
                <th className="px-4 py-3">Issued</th>
                <th className="px-4 py-3">Due</th>
                <th className="px-4 py-3">Status</th>
              </tr>
            </thead>
            <tbody className="divide-y">
              {active.map((loan) => (
                <tr key={loan.id} className={loan.is_overdue ? 'bg-red-50' : 'hover:bg-gray-50'}>
                  <td className="px-4 py-3">
                    <div className="font-medium">{loan.book_title}</div>
                    <div className="text-xs text-gray-400">{loan.book_author}</div>
                  </td>
                  <td className="px-4 py-3 text-gray-500">{loan.issued_at}</td>
                  <td className="px-4 py-3">
                    <span className={loan.is_overdue ? 'text-red-600 font-medium' : ''}>{loan.due_at}</span>
                  </td>
                  <td className="px-4 py-3">
                    {loan.is_overdue ? (
                      <span className="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs">{loan.days_overdue}d overdue</span>
                    ) : (
                      <span className="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs">Active</span>
                    )}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>

      <div className="bg-white rounded-xl shadow overflow-hidden mt-6">
        <div className="px-4 py-3 border-b">
          <h2 className="font-semibold">Loan History</h2>
        </div>
        {loans.filter((l) => l.return_status === 1).length === 0 ? (
          <div className="px-4 py-8 text-center text-gray-400 text-sm">No returned loans yet.</div>
        ) : (
          <table className="w-full text-sm">
            <thead className="bg-gray-50 text-gray-600 text-left">
              <tr>
                <th className="px-4 py-3">Book</th>
                <th className="px-4 py-3">Issued</th>
                <th className="px-4 py-3">Returned</th>
                <th className="px-4 py-3">Fine</th>
              </tr>
            </thead>
            <tbody className="divide-y">
              {loans
                .filter((l) => l.return_status === 1)
                .map((loan) => (
                  <tr key={loan.id} className="hover:bg-gray-50">
                    <td className="px-4 py-3">
                      <div className="font-medium">{loan.book_title}</div>
                      <div className="text-xs text-gray-400">{loan.book_author}</div>
                    </td>
                    <td className="px-4 py-3 text-gray-500">{loan.issued_at}</td>
                    <td className="px-4 py-3 text-gray-500">{loan.returned_at}</td>
                    <td className="px-4 py-3">
                      {loan.fine > 0 ? (
                        loan.fine_paid ? (
                          <span className="text-green-600 text-xs">₹{loan.fine} (paid)</span>
                        ) : (
                          <span className="text-red-600 font-medium">₹{loan.fine}</span>
                        )
                      ) : (
                        <span className="text-gray-300">—</span>
                      )}
                    </td>
                  </tr>
                ))}
            </tbody>
          </table>
        )}
      </div>
    </div>
  );
}

function StatCard({ icon, label, value, color }: { icon: React.ReactNode; label: string; value: number | string; color: string }) {
  const colors: Record<string, string> = {
    blue: 'bg-blue-50 text-blue-600',
    red: 'bg-red-50 text-red-600',
    orange: 'bg-orange-50 text-orange-600',
    gray: 'bg-gray-50 text-gray-500',
  };

  return (
    <div className="bg-white rounded-xl shadow p-4">
      <div className={`inline-flex p-2 rounded-lg mb-2 ${colors[color]}`}>{icon}</div>
      <div className="text-2xl font-bold">{value}</div>
      <div className="text-sm text-gray-500">{label}</div>
    </div>
  );
}
