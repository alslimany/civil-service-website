import { Link, router, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import Pagination from '../../../Components/Pagination';
import { tr } from '../../../lib/adminI18n';

export default function MagazinesIndex({ items }) {
    const { app } = usePage().props;
    const locale = app.locale;

    return (
        <AdminLayout title={tr(locale, 'المجلات', 'Magazines')}>
            <div className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{tr(locale, 'المجلات الإلكترونية', 'E-Magazines')}</h1>
                    <Link href={route('admin.magazines.create')} className="btn-primary">{tr(locale, 'عدد جديد', 'New issue')}</Link>
                </div>
                <div className="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    {items.data.map((item) => (
                        <div key={item.id} className="rounded-3xl border border-slate-200 p-4">
                            {item.cover_image_url ? <img src={item.cover_image_url} alt={item.title.ar || 'Issue'} className="h-60 w-full rounded-2xl object-cover" /> : null}
                            <p className="mt-3 font-semibold">{item.title.ar || item.title.en}</p>
                            <div className="mt-4 flex gap-3">
                                <Link href={route('admin.magazines.edit', item.id)} className="font-semibold text-emerald-700">{tr(locale, 'تعديل', 'Edit')}</Link>
                                <button type="button" className="font-semibold text-rose-700" onClick={() => router.delete(route('admin.magazines.destroy', item.id))}>
                                    {tr(locale, 'حذف', 'Delete')}
                                </button>
                            </div>
                        </div>
                    ))}
                </div>
                <Pagination meta={items} />
            </div>
        </AdminLayout>
    );
}
