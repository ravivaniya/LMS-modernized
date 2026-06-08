import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import toast from 'react-hot-toast';
import { getBook, updateBook } from '@/api/books';
import { getReferences } from '@/api/references';

export default function EditBookPage() {
  const { id } = useParams<{ id: string }>();
  const navigate = useNavigate();
  const qc = useQueryClient();

  const { data: book, isLoading } = useQuery({
    queryKey: ['book', id],
    queryFn: () => getBook(id!).then((r) => r.data),
  });

  const { data: authors } = useQuery({ queryKey: ['authors'], queryFn: () => getReferences('authors').then(r => r.data) });
  const { data: publishers } = useQuery({ queryKey: ['publishers'], queryFn: () => getReferences('publishers').then(r => r.data) });
  const { data: categories } = useQuery({ queryKey: ['categories'], queryFn: () => getReferences('categories').then(r => r.data) });
  const { data: bookTypes } = useQuery({ queryKey: ['book-types'], queryFn: () => getReferences('book-types').then(r => r.data) });

  const { register, handleSubmit, formState: { isSubmitting } } = useForm({ values: book });

  const mut = useMutation({
    mutationFn: (data: any) => updateBook(id!, data),
    onSuccess: () => { qc.invalidateQueries({ queryKey: ['books'] }); toast.success('Book updated.'); navigate('/books'); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Failed.'),
  });

  if (isLoading) return <div className="text-gray-500">Loading...</div>;

  return (
    <div className="max-w-2xl">
      <h1 className="text-2xl font-bold mb-6">Edit Book — {book?.id}</h1>
      <form onSubmit={handleSubmit((d) => mut.mutate(d))} className="bg-white rounded-xl shadow p-6 space-y-4">
        <div>
          <label className="block text-sm font-medium mb-1">Title</label>
          <input {...register('title')} className="w-full border rounded-lg px-3 py-2 text-sm" />
        </div>
        <div className="grid grid-cols-2 gap-4">
          {[
            { label: 'Author', name: 'author_id', options: authors },
            { label: 'Publisher', name: 'publisher_id', options: publishers },
            { label: 'Category', name: 'category_id', options: categories },
            { label: 'Book Type', name: 'book_type_id', options: bookTypes },
          ].map(({ label, name, options }) => (
            <div key={name}>
              <label className="block text-sm font-medium mb-1">{label}</label>
              <select {...register(name)} className="w-full border rounded-lg px-3 py-2 text-sm">
                <option value="">— None —</option>
                {(options ?? []).map((o: any) => <option key={o.id} value={o.id}>{o.name}</option>)}
              </select>
            </div>
          ))}
        </div>
        <div className="grid grid-cols-4 gap-4">
          <div>
            <label className="block text-sm font-medium mb-1">Copies</label>
            <input {...register('copies_total', { valueAsNumber: true })} type="number" min={1} className="w-full border rounded-lg px-3 py-2 text-sm" />
          </div>
          <div>
            <label className="block text-sm font-medium mb-1">Pages</label>
            <input {...register('pages', { valueAsNumber: true })} type="number" className="w-full border rounded-lg px-3 py-2 text-sm" />
          </div>
          <div>
            <label className="block text-sm font-medium mb-1">Price</label>
            <input {...register('price', { valueAsNumber: true })} type="number" step="0.01" className="w-full border rounded-lg px-3 py-2 text-sm" />
          </div>
          <div>
            <label className="block text-sm font-medium mb-1">Edition</label>
            <input {...register('edition')} className="w-full border rounded-lg px-3 py-2 text-sm" />
          </div>
        </div>
        <div className="flex gap-3 pt-2">
          <button type="submit" disabled={isSubmitting} className="bg-blue-600 text-white rounded-lg px-6 py-2 text-sm font-medium hover:bg-blue-700 disabled:opacity-50">
            Save Changes
          </button>
          <button type="button" onClick={() => navigate('/books')} className="border rounded-lg px-6 py-2 text-sm hover:bg-gray-50">
            Cancel
          </button>
        </div>
      </form>
    </div>
  );
}
