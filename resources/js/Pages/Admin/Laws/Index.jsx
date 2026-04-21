import { Link, router, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import Pagination from '../../../Components/Pagination';
import { tr } from '../../../lib/adminI18n';

export default function LawsIndex({ items }) {
    const { app } = usePage().props;
    const locale = app.locale;

    return (
        <AdminLayout title={tr(locale, 'القوانين', 'Laws')}>
            <div className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{tr(locale, 'اللوائح والقوانين', 'Laws & Regulations')}</h1>
                    <Link href={route('admin.laws.create')} className="btn-primary">{tr(locale, 'قانون جديد', 'New law')}</Link>
                </div>
                <div className="mt-6 overflow-x-auto">
                    <table className="min-w-full text-left text-sm">
                        <thead>
                            <tr className="border-b border-slate-200 text-slate-500">
                                <th className="py-3">{tr(locale, 'العنوان', 'Title')}</th>
                                <th className="py-3">{tr(locale, 'التاريخ', 'Date')}</th>
                                <th className="py-3">{tr(locale, 'الملف', 'Document')}</th>
                                <th className="py-3 text-right">{tr(locale, 'الإجراءات', 'Actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((item) => (
                                <tr key={item.id} className="border-b border-slate-100">
                                    <td className="py-3">{item.title.ar || item.title.en}</td>
                                    <td className="py-3">{item.issue_date || '-'}</td>
                                    <td className="py-3">{item.pdf_url ? tr(locale, 'متاح', 'Available') : tr(locale, 'غير متوفر', 'Missing')}</td>
                                    <td className="py-3 text-right">
                                        <div className="flex justify-end gap-3">
                                            <Link href={route('admin.laws.edit', { law: item.slug })} className="font-semibold text-emerald-700">{tr(locale, 'تعديل', 'Edit')}</Link>
                                            <button type="button" className="font-semibold text-rose-700" onClick={() => router.delete(route('admin.laws.destroy', { law: item.slug }))}>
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
