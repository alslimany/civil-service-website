import { Link, router, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import Pagination from '../../../Components/Pagination';
import { tr } from '../../../lib/adminI18n';

export default function AppsIndex({ items }) {
    const { app } = usePage().props;
    const locale = app.locale;

    return (
        <AdminLayout title={tr(locale, 'التطبيقات', 'Apps')}>
            <div className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{tr(locale, 'التطبيقات', 'Apps')}</h1>
                    <Link href={route('admin.apps.create')} className="btn-primary">
                        {tr(locale, 'تطبيق جديد', 'New app')}
                    </Link>
                </div>
                <div className="mt-6 overflow-x-auto">
                    <table className="min-w-full text-left text-sm">
                        <thead>
                            <tr className="border-b border-slate-200 text-slate-500">
                                <th className="py-3">{tr(locale, 'الأيقونة', 'Icon')}</th>
                                <th className="py-3">{tr(locale, 'الاسم', 'Name')}</th>
                                <th className="py-3">{tr(locale, 'العنوان', 'Title')}</th>
                                <th className="py-3">{tr(locale, 'الروابط', 'Links')}</th>
                                <th className="py-3">{tr(locale, 'الترتيب', 'Order')}</th>
                                <th className="py-3 text-right">{tr(locale, 'الإجراءات', 'Actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((item) => (
                                <tr key={item.id} className="border-b border-slate-100">
                                    <td className="py-3">
                                        {item.icon_url ? (
                                            <img src={item.icon_url} alt="" className="h-10 w-10 rounded-xl object-cover ring-1 ring-slate-200" />
                                        ) : (
                                            <span className="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-xs text-slate-400">—</span>
                                        )}
                                    </td>
                                    <td className="py-3">{item.name.ar || item.name.en}</td>
                                    <td className="py-3">{item.title.ar || item.title.en}</td>
                                    <td className="py-3">
                                        <div className="flex flex-wrap gap-1">
                                            {item.website_url ? <span className="rounded-full bg-primary-100 px-2 py-1 text-xs text-brand-900">Web</span> : null}
                                            {item.app_store_url ? <span className="rounded-full bg-accent2-100 px-2 py-1 text-xs text-brand-900">iOS</span> : null}
                                            {item.play_store_url ? <span className="rounded-full bg-accent-100 px-2 py-1 text-xs text-brand-900">Android</span> : null}
                                        </div>
                                    </td>
                                    <td className="py-3">{item.sort_order}</td>
                                    <td className="py-3 text-right">
                                        <div className="flex justify-end gap-3">
                                            <Link href={route('admin.apps.edit', item.id)} className="font-semibold text-brand-700">
                                                {tr(locale, 'تعديل', 'Edit')}
                                            </Link>
                                            <button
                                                type="button"
                                                className="font-semibold text-rose-700"
                                                onClick={() => router.delete(route('admin.apps.destroy', item.id))}
                                            >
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
