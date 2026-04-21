import { Link, router, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import Pagination from '../../../Components/Pagination';
import { tr } from '../../../lib/adminI18n';

export default function ServicesIndex({ items }) {
    const { app } = usePage().props;
    const locale = app.locale;

    return (
        <AdminLayout title={tr(locale, 'الخدمات', 'Services')}>
            <div className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{tr(locale, 'الخدمات', 'Services')}</h1>
                    <Link href={route('admin.services.create')} className="btn-primary">{tr(locale, 'خدمة جديدة', 'New service')}</Link>
                </div>
                <div className="mt-6 overflow-x-auto">
                    <table className="min-w-full text-left text-sm">
                        <thead>
                            <tr className="border-b border-slate-200 text-slate-500">
                                <th className="py-3">{tr(locale, 'العنوان', 'Title')}</th>
                                <th className="py-3">URL</th>
                                <th className="py-3">{tr(locale, 'الترتيب', 'Order')}</th>
                                <th className="py-3 text-right">{tr(locale, 'الإجراءات', 'Actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((item) => (
                                <tr key={item.id} className="border-b border-slate-100">
                                    <td className="py-3">{item.title.ar || item.title.en}</td>
                                    <td className="py-3">{item.url}</td>
                                    <td className="py-3">{item.sort_order}</td>
                                    <td className="py-3 text-right">
                                        <div className="flex justify-end gap-3">
                                            <Link href={route('admin.services.edit', item.id)} className="font-semibold text-emerald-700">{tr(locale, 'تعديل', 'Edit')}</Link>
                                            <button type="button" className="font-semibold text-rose-700" onClick={() => router.delete(route('admin.services.destroy', item.id))}>
                                                {tr(locale, 'حذف', 'Delete')}
                                            </button>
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
