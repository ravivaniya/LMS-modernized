import { useQuery } from '@tanstack/react-query';
import { useParams } from 'react-router-dom';
import { getReceipt } from '@/api/loans';
import { Printer } from 'lucide-react';

export default function ReceiptPage() {
  const { id } = useParams<{ id: string }>();
  const { data, isLoading } = useQuery({
    queryKey: ['receipt', id],
    queryFn: () => getReceipt(Number(id)).then((r) => r.data),
  });

  if (isLoading) return <div className="text-gray-500">Loading receipt...</div>;

  return (
    <div className="max-w-md mx-auto">
      <div className="flex justify-end mb-4">
        <button onClick={() => window.print()} className="flex items-center gap-2 border rounded-lg px-4 py-2 text-sm hover:bg-gray-50">
          <Printer size={16} /> Print
        </button>
      </div>
      <div id="receipt" className="bg-white border rounded-xl p-8 space-y-3 text-sm">
        <h2 className="text-xl font-bold text-center mb-4">{data?.library_name}</h2>
        <h3 className="text-base font-semibold text-center border-b pb-2 mb-4">Book Issue Receipt</h3>
        {[
          ['Loan ID', data?.loan_id],
          ['Book ID', data?.book_id],
          ['Book Title', data?.book_title],
          ['Author', data?.book_author],
          ['Member', data?.user_name],
          ['Member ID', data?.user_id],
          ['Issued On', data?.issued_at],
          ['Due Date', data?.due_at],
          ['Returned On', data?.returned_at ?? '—'],
          ['Fine', data?.fine ? `₹${data.fine}` : 'None'],
          ['Renewals', data?.renewal_count],
        ].map(([label, value]) => (
          <div key={label as string} className="flex justify-between">
            <span className="text-gray-500">{label}:</span>
            <span className="font-medium">{value}</span>
          </div>
        ))}
      </div>
    </div>
  );
}
