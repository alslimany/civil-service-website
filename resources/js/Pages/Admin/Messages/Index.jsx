import { Link, router, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import AdminLayout from '../../../Layouts/AdminLayout';
import Pagination from '../../../Components/Pagination';
import { tr } from '../../../lib/adminI18n';

export default function MessagesIndex({ items, filters }) {
    const { app } = usePage().props;
    const locale = app.locale;
    const [search, setSearch] = useState(filters?.search || '');

    useEffect(() => {
        const timer = setTimeout(() => {
            router.get(
                route('admin.messages.index'),
                { search },
                { preserveState: true, preserveScroll: true, replace: true },
            );
        }, 300);

        return () => clearTimeout(timer);
    }, [search]);

    return (
        <AdminLayout title={tr(locale, 'الرسائل', 'Messages')}>
            <div className="surface p-6 text-slate-900">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <h1 className="text-2xl font-bold">{tr(locale, 'رسائل التواصل', 'Contact messages')}</h1>
                    <input
                        value={search}
                        onChange={(event) => setSearch(event.target.value)}
                        className="input mt-0 w-full sm:w-96"
                        placeholder={tr(locale, 'ابحث بالاسم أو البريد أو الموضوع أو نص الرسالة', 'Search by name, email, subject, or message')}
                    />
                </div>

                <div className="mt-6 overflow-x-auto">
                    <table className="min-w-full text-left text-sm">
                        <thead>
                            <tr className="border-b border-slate-200 text-slate-500">
                                <th className="py-3">{tr(locale, 'الاسم', 'Name')}</th>
                                <th className="py-3">{tr(locale, 'البريد الإلكتروني', 'Email')}</th>
                                <th className="py-3">{tr(locale, 'الهاتف', 'Phone')}</th>
                                <th className="py-3">{tr(locale, 'الموضوع', 'Subject')}</th>
                                <th className="py-3">{tr(locale, 'الرسالة', 'Message')}</th>
                                <th className="py-3">{tr(locale, 'تاريخ الاستلام', 'Received')}</th>
                                <th className="py-3 text-right">{tr(locale, 'الإجراءات', 'Actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((item) => (
                                <tr key={item.id} className="border-b border-slate-100 align-top">
                                    <td className="py-3">{item.name}</td>
                                    <td className="py-3">{item.email}</td>
                                    <td className="py-3">{item.phone || '-'}</td>
                                    <td className="py-3">{item.subject || '-'}</td>
                                    <td className="py-3 max-w-md whitespace-pre-wrap">{item.message}</td>
                                    <td className="py-3">{item.created_at}</td>
                                    <td className="py-3 text-right">
                                        <div className="flex justify-end gap-3">
                                            <Link href={route('admin.messages.show', { contactMessage: item.id })} className="text-sm font-semibold text-emerald-700">
                                                {tr(locale, 'عرض', 'View')}
                                            </Link>
                                            <Link href={route('admin.messages.print', { contactMessage: item.id })} className="text-sm font-semibold text-slate-700">
                                                {tr(locale, 'طباعة', 'Print')}
                                            </Link>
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
