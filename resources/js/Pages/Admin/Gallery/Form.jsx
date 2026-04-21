import { Link, useForm, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { tr } from '../../../lib/adminI18n';

export default function GalleryForm({ item }) {
    const { app } = usePage().props;
    const locale = app.locale;

    const form = useForm({
        title: item?.title || { ar: '', en: '' },
        caption: item?.caption || { ar: '', en: '' },
        sort_order: item?.sort_order || 0,
        is_published: item?.is_published ?? true,
        image: null,
    });

    const submit = (event) => {
        event.preventDefault();
        if (item) {
            form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.gallery.update', item.id), { forceFormData: true });
            return;
        }
        form.post(route('admin.gallery.store'), { forceFormData: true });
    };

    return (
        <AdminLayout title={item ? tr(locale, 'تعديل عنصر معرض', 'Edit Gallery Item') : tr(locale, 'عنصر معرض جديد', 'New Gallery Item')}>
            <form onSubmit={submit} className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{item ? tr(locale, 'تعديل عنصر معرض', 'Edit Gallery Item') : tr(locale, 'عنصر معرض جديد', 'New Gallery Item')}</h1>
                    <Link href={route('admin.gallery.index')} className="btn-secondary">{tr(locale, 'رجوع', 'Back')}</Link>
                </div>
                <div className="mt-6 grid gap-4">
                    {['ar', 'en'].map((locale) => (
                        <div key={locale} className="grid gap-4">
                            <h2 className="text-lg font-bold uppercase">{locale}</h2>
                            <input className="input mt-0" placeholder={`Title (${locale})`} value={form.data.title[locale]} onChange={(e) => form.setData('title', { ...form.data.title, [locale]: e.target.value })} />
                            <textarea className="input min-h-[110px]" placeholder={`Caption (${locale})`} value={form.data.caption[locale]} onChange={(e) => form.setData('caption', { ...form.data.caption, [locale]: e.target.value })} />
                        </div>
                    ))}
                    <div className="grid gap-4 md:grid-cols-2">
                        <input type="number" className="input mt-0" value={form.data.sort_order} onChange={(e) => form.setData('sort_order', e.target.value)} />
                        <input type="file" className="input mt-0" onChange={(e) => form.setData('image', e.target.files[0])} />
                    </div>
                    <label className="flex items-center gap-3 text-sm font-medium">
                        <input type="checkbox" checked={form.data.is_published} onChange={(e) => form.setData('is_published', e.target.checked)} />
                        {tr(locale, 'منشور', 'Published')}
                    </label>
                    <button className="btn-primary w-fit" type="submit">{tr(locale, 'حفظ', 'Save')}</button>
                </div>
            </form>
        </AdminLayout>
    );
}
