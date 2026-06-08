import { useState } from 'react';
import { useParams } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import toast from 'react-hot-toast';
import { getReferences, createReference, updateReference, deleteReference } from '@/api/references';
import type { RefType } from '@/api/references';
import type { Reference } from '@/types';
import { Plus, Pencil, Trash2, Check, X } from 'lucide-react';

const LABELS: Record<string, string> = {
  authors: 'Authors', publishers: 'Publishers', categories: 'Categories', 'book-types': 'Book Types',
};

export default function ReferencePage() {
  const { type } = useParams<{ type: RefType }>();
  const qc = useQueryClient();
  const [newName, setNewName] = useState('');
  const [editId, setEditId] = useState<number | null>(null);
  const [editName, setEditName] = useState('');

  const { data: items, isLoading } = useQuery({
    queryKey: [type],
    queryFn: () => getReferences(type as RefType).then((r) => r.data),
    enabled: !!type,
  });

  const createMut = useMutation({
    mutationFn: () => createReference(type as RefType, { name: newName.trim() }),
    onSuccess: () => { qc.invalidateQueries({ queryKey: [type] }); setNewName(''); toast.success('Added.'); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Failed.'),
  });

  const updateMut = useMutation({
    mutationFn: ({ id, name }: { id: number; name: string }) => updateReference(type as RefType, id, { name }),
    onSuccess: () => { qc.invalidateQueries({ queryKey: [type] }); setEditId(null); toast.success('Updated.'); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Failed.'),
  });

  const deleteMut = useMutation({
    mutationFn: (id: number) => deleteReference(type as RefType, id),
    onSuccess: () => { qc.invalidateQueries({ queryKey: [type] }); toast.success('Deleted.'); },
    onError: (err: any) => toast.error(err.response?.data?.message ?? 'Cannot delete.'),
  });

  return (
    <div className="max-w-xl">
      <h1 className="text-2xl font-bold mb-6">{LABELS[type ?? ''] ?? type}</h1>
      <div className="bg-white rounded-xl shadow overflow-hidden">
        <div className="p-4 border-b flex gap-2">
          <input
            value={newName}
            onChange={(e) => setNewName(e.target.value)}
            placeholder="Add new..."
            onKeyDown={(e) => e.key === 'Enter' && newName.trim() && createMut.mutate()}
            className="flex-1 border rounded-lg px-3 py-2 text-sm"
          />
          <button
            disabled={!newName.trim() || createMut.isPending}
            onClick={() => createMut.mutate()}
            className="flex items-center gap-1 bg-blue-600 text-white rounded-lg px-3 py-2 text-sm hover:bg-blue-700 disabled:opacity-50"
          >
            <Plus size={15} /> Add
          </button>
        </div>
        {isLoading ? (
          <div className="p-4 text-gray-500">Loading...</div>
        ) : (
          <ul className="divide-y">
            {(items ?? []).map((item: Reference) => (
              <li key={item.id} className="flex items-center justify-between px-4 py-2.5 hover:bg-gray-50">
                {editId === item.id ? (
                  <div className="flex gap-2 flex-1">
                    <input
                      value={editName}
                      onChange={(e) => setEditName(e.target.value)}
                      className="flex-1 border rounded px-2 py-1 text-sm"
                      autoFocus
                    />
                    <button onClick={() => updateMut.mutate({ id: item.id, name: editName })} className="text-green-600 hover:text-green-800">
                      <Check size={16} />
                    </button>
                    <button onClick={() => setEditId(null)} className="text-gray-400 hover:text-gray-600">
                      <X size={16} />
                    </button>
                  </div>
                ) : (
                  <>
                    <span className="text-sm">{item.name}</span>
                    <div className="flex gap-2">
                      <button onClick={() => { setEditId(item.id); setEditName(item.name); }} className="text-blue-500 hover:text-blue-700">
                        <Pencil size={14} />
                      </button>
                      <button onClick={() => { if (confirm('Delete?')) deleteMut.mutate(item.id); }} className="text-red-400 hover:text-red-600">
                        <Trash2 size={14} />
                      </button>
                    </div>
                  </>
                )}
              </li>
            ))}
          </ul>
        )}
      </div>
    </div>
  );
}
