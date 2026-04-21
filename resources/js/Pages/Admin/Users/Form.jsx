import { Link, useForm, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { tr } from '../../../lib/adminI18n';

export default function UserForm({ item, roles }) {
    const { app } = usePage().props;
    const locale = app.locale;

    const form = useForm({
        name: item?.name || '',
        email: item?.email || '',
        role: item?.role || 'editor',
        password: '',
        password_confirmation: '',
    });

    const submit = (event) => {
        event.preventDefault();
        if (item) {
            form.put(route('admin.users.update', { user: item.id }));
            return;
        }

        form.post(route('admin.users.store'));
    };

    return (
        <AdminLayout title={item ? tr(locale, 'تعديل مستخدم', 'Edit user') : tr(locale, 'مستخدم جديد', 'New user')}>
            <form onSubmit={submit} className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{item ? tr(locale, 'تعديل مستخدم', 'Edit user') : tr(locale, 'مستخدم جديد', 'New user')}</h1>
                    <Link href={route('admin.users.index')} className="btn-secondary">{tr(locale, 'رجوع', 'Back')}</Link>
                </div>

                <div className="mt-6 grid gap-4">
                    <input className="input" placeholder={tr(locale, 'الاسم', 'Name')} value={form.data.name} onChange={(event) => form.setData('name', event.target.value)} />
                    <input className="input" placeholder={tr(locale, 'البريد الإلكتروني', 'Email')} value={form.data.email} onChange={(event) => form.setData('email', event.target.value)} />

                    <select className="input" value={form.data.role} onChange={(event) => form.setData('role', event.target.value)}>
                        {roles.map((role) => (
                            <option key={role.value} value={role.value}>{role.label}</option>
                        ))}
                    </select>

                    <input className="input" type="password" placeholder={item ? tr(locale, 'كلمة المرور (اختياري)', 'Password (optional)') : tr(locale, 'كلمة المرور', 'Password')} value={form.data.password} onChange={(event) => form.setData('password', event.target.value)} />
                    <input className="input" type="password" placeholder={tr(locale, 'تأكيد كلمة المرور', 'Confirm password')} value={form.data.password_confirmation} onChange={(event) => form.setData('password_confirmation', event.target.value)} />

                    <button type="submit" className="btn-primary w-fit" disabled={form.processing}>{tr(locale, 'حفظ', 'Save')}</button>
                </div>
            </form>
        </AdminLayout>
    );
}