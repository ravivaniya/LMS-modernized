import { useForm } from 'react-hook-form';
import toast from 'react-hot-toast';
import { updateProfile } from '@/api/auth';
import { useAuthStore } from '@/stores/authStore';

export default function ProfilePage() {
  const { user, setAuth, token } = useAuthStore();
  const { register, handleSubmit, formState: { isSubmitting } } = useForm({
    defaultValues: {
      name: user?.name ?? '',
      mobile: '',
      address: '',
      department: '',
    },
  });

  const onSubmit = async (data: any) => {
    try {
      const res = await updateProfile(data);
      if (token && user) setAuth(token, { ...user, name: res.data.name });
      toast.success('Profile updated.');
    } catch {
      toast.error('Failed to update profile.');
    }
  };

  return (
    <div className="max-w-lg">
      <h1 className="text-2xl font-bold mb-6">My Profile</h1>
      <form onSubmit={handleSubmit(onSubmit)} className="space-y-4 bg-white p-6 rounded-xl shadow">
        {[
          { name: 'name', label: 'Full Name' },
          { name: 'mobile', label: 'Mobile' },
          { name: 'address', label: 'Address' },
          { name: 'department', label: 'Department / Study' },
        ].map(({ name, label }) => (
          <div key={name}>
            <label className="block text-sm font-medium mb-1">{label}</label>
            <input {...register(name)} className="w-full border rounded-lg px-3 py-2 text-sm" />
          </div>
        ))}
        <button
          type="submit"
          disabled={isSubmitting}
          className="bg-blue-600 text-white rounded-lg px-6 py-2 font-medium hover:bg-blue-700 disabled:opacity-50"
        >
          Save
        </button>
      </form>
    </div>
  );
}
