import { useState } from 'react';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';
import toast from 'react-hot-toast';
import { importBooks } from '@/api/books';
import { Upload } from 'lucide-react';

export default function BookImportPage() {
  const navigate = useNavigate();
  const qc = useQueryClient();
  const [file, setFile] = useState<File | null>(null);
  const [result, setResult] = useState<any>(null);

  const mut = useMutation({
    mutationFn: () => importBooks(file!),
    onSuccess: (res) => {
      setResult(res.data);
      qc.invalidateQueries({ queryKey: ['books'] });
      toast.success(`Imported ${res.data.imported} books.`);
    },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Import failed.'),
  });

  return (
    <div className="max-w-xl">
      <h1 className="text-2xl font-bold mb-6">Import Books from Excel</h1>
      <div className="bg-white rounded-xl shadow p-6 space-y-4">
        <p className="text-sm text-gray-500">
          Upload an <strong>.xlsx</strong>, <strong>.xls</strong>, or <strong>.csv</strong> file.
          Required columns: <code className="bg-gray-100 px-1 rounded">id, title</code>.
          Optional: <code className="bg-gray-100 px-1 rounded">author, publisher, booktype, category, edition, page, price, source</code>.
        </p>
        <label className="block cursor-pointer border-2 border-dashed rounded-xl p-8 text-center hover:border-blue-400 transition">
          <Upload size={32} className="mx-auto mb-2 text-gray-400" />
          <span className="text-sm text-gray-500">{file ? file.name : 'Click to choose file'}</span>
          <input
            type="file"
            accept=".xlsx,.xls,.csv"
            className="hidden"
            onChange={(e) => setFile(e.target.files?.[0] ?? null)}
          />
        </label>
        <div className="flex gap-3">
          <button
            disabled={!file || mut.isPending}
            onClick={() => mut.mutate()}
            className="bg-blue-600 text-white rounded-lg px-6 py-2 text-sm font-medium hover:bg-blue-700 disabled:opacity-50"
          >
            {mut.isPending ? 'Importing...' : 'Import'}
          </button>
          <button onClick={() => navigate('/books')} className="border rounded-lg px-6 py-2 text-sm hover:bg-gray-50">
            Cancel
          </button>
        </div>
        {result && (
          <div className="bg-gray-50 rounded-lg p-4 text-sm space-y-1">
            <p className="font-medium">Import Result:</p>
            <p className="text-green-700">✓ Imported: {result.imported}</p>
            {result.failed > 0 && <p className="text-red-600">✗ Failed: {result.failed}</p>}
            {result.errors?.map((e: string, i: number) => <p key={i} className="text-red-500 text-xs">{e}</p>)}
          </div>
        )}
      </div>
    </div>
  );
}
