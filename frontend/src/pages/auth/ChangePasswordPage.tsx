import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import toast from 'react-hot-toast';
import { changePassword } from '@/api/auth';
import { useNavigate } from 'react-router-dom';
import { useAuthStore } from '@/stores/authStore';

const schema = z.object({
  current_password: z.string().min(1),
  password: z.string().min(8, 'Minimum 8 characters'),
  password_confirmation: z.string(),
}).refine((d) => d.password === d.password_confirmation, {
  message: 'Passwords do not match', path: ['password_confirmation'],
});

type FormData = z.infer<typeof schema>;

export default function ChangePasswordPage() {
  const navigate = useNavigate();
  const user = useAuthStore((s) => s.user);
  const { register, handleSubmit, formState: { errors, isSubmitting } } = useForm<FormData>({
    resolver: zodResolver(schema),
  });

  const onSubmit = async (data: FormData) => {
    try {
      await changePassword(data.current_password, data.password, data.password_confirmation);
      toast.success('Password changed successfully.');
      navigate(user?.role === 'member' ? '/books' : '/dashboard');
    } catch (err: any) {
      toast.error(err.response?.data?.message ?? 'Failed to change password.');
    }
  };

  return (
    <div className="max-w-md mx-auto mt-16">
      <h1 className="text-2xl font-bold mb-6">Change Password</h1>
      <form onSubmit={handleSubmit(onSubmit)} className="space-y-4 bg-white p-6 rounded-xl shadow">
        {[
          { name: 'current_password', label: 'Current Password' },
          { name: 'password', label: 'New Password' },
          { name: 'password_confirmation', label: 'Confirm New Password' },
        ].map(({ name, label }) => (
          <div key={name}>
            <label className="block text-sm font-medium mb-1">{label}</label>
            <input
              {...register(name as keyof FormData)}
              type="password"
              className="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            {errors[name as keyof FormData] && (
              <p className="text-red-500 text-xs mt-1">{errors[name as keyof FormData]?.message}</p>
            )}
          </div>
        ))}
        <button
          type="submit"
          disabled={isSubmitting}
          className="w-full bg-blue-600 text-white rounded-lg py-2 font-medium hover:bg-blue-700 disabled:opacity-50"
        >
          {isSubmitting ? 'Saving...' : 'Change Password'}
        </button>
      </form>
    </div>
  );
}
