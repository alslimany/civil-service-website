import { Link, useForm, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { tr } from '../../../lib/adminI18n';

export default function MagazineForm({ item }) {
    const { app } = usePage().props;
    const locale = app.locale;

    const form = useForm({
        slug: item?.slug || '',
        title: item?.title || { ar: '', en: '' },
        description: item?.description || { ar: '', en: '' },
        issue_date: item?.issue_date || '',
        is_published: item?.is_published ?? true,
        cover_image: null,
        document: null,
    });

    const submit = (event) => {
        event.preventDefault();
        if (item) {
            form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.magazines.update', item.id), { forceFormData: true });
            return;
        }
        form.post(route('admin.magazines.store'), { forceFormData: true });
    };

    return (
        <AdminLayout title={item ? tr(locale, 'تعديل مجلة', 'Edit Magazine') : tr(locale, 'مجلة جديدة', 'New Magazine')}>
            <form onSubmit={submit} className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{item ? tr(locale, 'تعديل مجلة', 'Edit Magazine') : tr(locale, 'مجلة جديدة', 'New Magazine')}</h1>
                    <Link href={route('admin.magazines.index')} className="btn-secondary">{tr(locale, 'رجوع', 'Back')}</Link>
                </div>
                <div className="mt-6 grid gap-4">
                    <input className="input mt-0" placeholder="Slug" value={form.data.slug} onChange={(e) => form.setData('slug', e.target.value)} />
                    {['ar', 'en'].map((locale) => (
                        <div key={locale} className="grid gap-4">
                            <h2 className="text-lg font-bold uppercase">{locale}</h2>
                            <input className="input mt-0" placeholder={`Title (${locale})`} value={form.data.title[locale]} onChange={(e) => form.setData('title', { ...form.data.title, [locale]: e.target.value })} />
                            <textarea className="input min-h-[110px]" placeholder={`Description (${locale})`} value={form.data.description[locale]} onChange={(e) => form.setData('description', { ...form.data.description, [locale]: e.target.value })} />
                        </div>
                    ))}
                    <div className="grid gap-4 md:grid-cols-3">
                        <input type="date" className="input mt-0" value={form.data.issue_date} onChange={(e) => form.setData('issue_date', e.target.value)} />
                        <input type="file" className="input mt-0" onChange={(e) => form.setData('cover_image', e.target.files[0])} />
                        <input type="file" className="input mt-0" onChange={(e) => form.setData('document', e.target.files[0])} />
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
