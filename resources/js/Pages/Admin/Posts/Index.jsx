import { Link, router, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import AdminLayout from '../../../Layouts/AdminLayout';
import Pagination from '../../../Components/Pagination';
import { tr } from '../../../lib/adminI18n';

export default function PostsIndex({ items, filters }) {
    const { app } = usePage().props;
    const locale = app.locale;
    const [search, setSearch] = useState(filters?.search || '');

    useEffect(() => {
        const timer = setTimeout(() => {
            router.get(
                route('admin.posts.index'),
                { search },
                { preserveState: true, preserveScroll: true, replace: true },
            );
        }, 300);

        return () => clearTimeout(timer);
    }, [search]);

    return (
        <AdminLayout title={tr(locale, 'الأخبار', 'Posts')}>
            <div className="surface p-6 text-slate-900">
                <div className="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <h1 className="text-2xl font-bold">{tr(locale, 'الأخبار', 'Posts')}</h1>
                    <div className="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                        <input
                            value={search}
                            onChange={(event) => setSearch(event.target.value)}
                            className="input mt-0 w-full sm:w-96"
                            placeholder={tr(locale, 'ابحث بالعنوان أو المحتوى', 'Search by title or content')}
                        />
                        <Link href={route('admin.posts.create')} className="btn-primary">{tr(locale, 'خبر جديد', 'New post')}</Link>
                    </div>
                </div>
                <div className="mt-6 overflow-x-auto">
                    <table className="min-w-full text-left text-sm">
                        <thead>
                            <tr className="border-b border-slate-200 text-slate-500">
                                <th className="py-3">{tr(locale, 'العنوان', 'Title')}</th>
                                <th className="py-3">{tr(locale, 'الرابط العربي', 'Arabic slug')}</th>
                                <th className="py-3">{tr(locale, 'الرابط الإنجليزي', 'English slug')}</th>
                                <th className="py-3">{tr(locale, 'تاريخ النشر', 'Published')}</th>
                                <th className="py-3">{tr(locale, 'الحالة', 'Status')}</th>
                                <th className="py-3 text-right">{tr(locale, 'الإجراءات', 'Actions')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((item) => (
                                <tr key={item.id} className="border-b border-slate-100">
                                    <td className="py-3">{item.title.ar || item.title.en}</td>
                                    <td className="py-3">{item.slug_ar || '-'}</td>
                                    <td className="py-3">{item.slug_en || '-'}</td>
                                    <td className="py-3">{item.published_at || '-'}</td>
                                    <td className="py-3">{item.is_published ? tr(locale, 'منشور', 'Published') : tr(locale, 'مسودة', 'Draft')}</td>
                                    <td className="py-3 text-right">
                                        <div className="flex justify-end gap-3">
                                            <Link href={route('admin.posts.edit', { post: item.slug })} className="text-sm font-semibold text-emerald-700">{tr(locale, 'تعديل', 'Edit')}</Link>
                                            <button type="button" className="text-sm font-semibold text-rose-700" onClick={() => router.delete(route('admin.posts.destroy', { post: item.slug }))}>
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
