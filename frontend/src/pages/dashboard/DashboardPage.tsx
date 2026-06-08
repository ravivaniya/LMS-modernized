import { useQuery } from '@tanstack/react-query';
import { getDashboardStats } from '@/api/bookRequests';
import { BookOpen, BookMarked, AlertTriangle, Users, DollarSign } from 'lucide-react';
import type { DashboardStats } from '@/types';

interface StatCardProps { label: string; value: number | string; icon: React.ReactNode; color: string; }

function StatCard({ label, value, icon, color }: StatCardProps) {
  return (
    <div className={`bg-white rounded-xl shadow p-6 flex items-center gap-4 border-l-4 ${color}`}>
      <div className="text-gray-500">{icon}</div>
      <div>
        <p className="text-2xl font-bold text-gray-900">{value}</p>
        <p className="text-sm text-gray-500">{label}</p>
      </div>
    </div>
  );
}

export default function DashboardPage() {
  const { data, isLoading } = useQuery<DashboardStats>({
    queryKey: ['dashboard'],
    queryFn: () => getDashboardStats().then((r) => r.data),
  });

  if (isLoading) return <div className="text-gray-500">Loading...</div>;

  return (
    <div>
      <h1 className="text-3xl font-bold mb-8">Dashboard</h1>
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <StatCard label="Total Books" value={data?.total_books ?? 0} icon={<BookOpen size={28} />} color="border-blue-500" />
        <StatCard label="Active Loans" value={data?.active_loans ?? 0} icon={<BookMarked size={28} />} color="border-green-500" />
        <StatCard label="Overdue Loans" value={data?.overdue_loans ?? 0} icon={<AlertTriangle size={28} />} color="border-red-500" />
        <StatCard label="Total Users" value={data?.total_users ?? 0} icon={<Users size={28} />} color="border-purple-500" />
        <StatCard
          label="Outstanding Fines"
          value={`₹${Number(data?.fines_outstanding ?? 0).toFixed(2)}`}
          icon={<DollarSign size={28} />}
          color="border-orange-500"
        />
      </div>

      {data?.users_by_role && (
        <div className="mt-8 bg-white rounded-xl shadow p-6">
          <h2 className="text-lg font-semibold mb-4">Users by Role</h2>
          <div className="flex gap-6">
            {Object.entries(data.users_by_role).map(([role, count]) => (
              <div key={role} className="text-center">
                <p className="text-2xl font-bold">{count}</p>
                <p className="text-sm text-gray-500 capitalize">{role}s</p>
              </div>
            ))}
          </div>
        </div>
      )}
    </div>
  );
}
