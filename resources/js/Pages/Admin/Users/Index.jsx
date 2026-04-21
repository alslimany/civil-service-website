import { Link, router, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import AdminLayout from '../../../Layouts/AdminLayout';
import Pagination from '../../../Components/Pagination';
import { tr } from '../../../lib/adminI18n';

export default function UsersIndex({ items, filters }) {
    const { app, auth } = usePage().props;
    const locale = app.locale;
    const [search, setSearch] = useState(filters?.search || '');

    useEffect(() => {
        const timer = setTimeout(() => {
            router.get(
                route('admin.users.index'),
                { search },
                { preserveState: true, preserveScroll: true, replace: true },
            );
        }, 300);

        return () => clearTimeout(timer);
    }, [search]);

    return (
        <AdminLayout title={tr(locale, 'إدارة المستخدمين', 'Users management')}>
            <div className="surface p-6 text-slate-900">
                <div className="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <h1 className="text-2xl font-bold">{tr(locale, 'إدارة المستخدمين', 'Users management')}</h1>
                    <div className="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                        <input
                            value={search}
                            onChange={(event) => setSearch(event.target.value)}
                            className="input mt-0 w-full sm:w-96"
                            placeholder={tr(locale, 'ابحث بالاسم أو البريد الإلكتروني', 'Search by name or email')}
                        />
                        <Link href={route('admin.users.create')} className="btn-primary">{tr(locale, 'مستخدم جديد', 'New user')}</Link>
                    </div>
                </div>

                <div className="mt-6 overflow-x-auto">
                    <table className="min-w-full text-left text-sm">
                        <thead>
                            <tr className="border-b border-slate-200 text-slate-500">
                                <th className="py-3">{tr(locale, 'الاسم', 'Name')}</th>
                                <th className="py-3">{tr(locale, 'البريد الإلكتروني', 'Email')}</th>
                                <th className="py-3">{tr(locale, 'الدور', 'Role')}</th>
                                <th className="py-3">2FA</th>
                                <th className="py-3">{tr(locale, 'تاريخ الإنشاء', 'Created')}</th>
                                <th className="py-3 text-right">{tr(locale, 'الإجراءات', 'Actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((item) => (
                                <tr key={item.id} className="border-b border-slate-100">
                                    <td className="py-3">{item.name}</td>
                                    <td className="py-3">{item.email}</td>
                                    <td className="py-3">{item.role || '-'}</td>
                                    <td className="py-3">{item.two_factor_enabled ? tr(locale, 'مفعل', 'Enabled') : tr(locale, 'غير مفعل', 'Not enabled')}</td>
                                    <td className="py-3">{item.created_at || '-'}</td>
                                    <td className="py-3 text-right">
                                        <div className="flex justify-end gap-3">
                                            <Link href={route('admin.users.edit', { user: item.id })} className="text-sm font-semibold text-emerald-700">
                                                {tr(locale, 'تعديل', 'Edit')}
                                            </Link>
                                            {auth?.user?.id !== item.id ? (
                                                <button
                                                    type="button"
                                                    className="text-sm font-semibold text-rose-700"
                                                    onClick={() => router.delete(route('admin.users.destroy', { user: item.id }))}
                                                >
                                                    {tr(locale, 'حذف', 'Delete')}
                                                </button>
                                            ) : null}
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <Pagination meta={items} />
            </div>
        </AdminLayout>
    );
}