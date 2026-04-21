import { Link, useForm, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { tr } from '../../../lib/adminI18n';

export default function LawForm({ item }) {
    const { app } = usePage().props;
    const locale = app.locale;

    const form = useForm({
        slug: item?.slug || '',
        title: item?.title || { ar: '', en: '' },
        summary: item?.summary || { ar: '', en: '' },
        category: item?.category || { ar: '', en: '' },
        issue_date: item?.issue_date || '',
        is_featured: item?.is_featured ?? false,
        document: null,
    });

    const submit = (event) => {
        event.preventDefault();
        if (item) {
            form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.laws.update', { law: item.slug }), { forceFormData: true });
            return;
        }
        form.post(route('admin.laws.store'), { forceFormData: true });
    };

    return (
        <AdminLayout title={item ? tr(locale, 'تعديل قانون', 'Edit Law') : tr(locale, 'قانون جديد', 'New Law')}>
            <form onSubmit={submit} className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{item ? tr(locale, 'تعديل قانون', 'Edit Law') : tr(locale, 'قانون جديد', 'New Law')}</h1>
                    <Link href={route('admin.laws.index')} className="btn-secondary">{tr(locale, 'رجوع', 'Back')}</Link>
                </div>
                <div className="mt-6 grid gap-4">
                    <input className="input mt-0" placeholder="Slug" value={form.data.slug} onChange={(e) => form.setData('slug', e.target.value)} />
                    {['ar', 'en'].map((locale) => (
                        <div key={locale} className="grid gap-4">
                            <h2 className="text-lg font-bold uppercase">{locale}</h2>
                            <input className="input mt-0" placeholder={`Title (${locale})`} value={form.data.title[locale]} onChange={(e) => form.setData('title', { ...form.data.title, [locale]: e.target.value })} />
                            <textarea className="input min-h-[110px]" placeholder={`Summary (${locale})`} value={form.data.summary[locale]} onChange={(e) => form.setData('summary', { ...form.data.summary, [locale]: e.target.value })} />
                            <input className="input mt-0" placeholder={`Category (${locale})`} value={form.data.category[locale]} onChange={(e) => form.setData('category', { ...form.data.category, [locale]: e.target.value })} />
                        </div>
                    ))}
                    <div className="grid gap-4 md:grid-cols-2">
                        <input type="date" className="input mt-0" value={form.data.issue_date} onChange={(e) => form.setData('issue_date', e.target.value)} />
                        <input type="file" className="input mt-0" onChange={(e) => form.setData('document', e.target.files[0])} />
                    </div>
                    <label className="flex items-center gap-3 text-sm font-medium">
                        <input type="checkbox" checked={form.data.is_featured} onChange={(e) => form.setData('is_featured', e.target.checked)} />
                        {tr(locale, 'مميز', 'Featured')}
                    </label>
                    <button type="submit" className="btn-primary w-fit">{tr(locale, 'حفظ', 'Save')}</button>
                </div>
            </form>
        </AdminLayout>
    );
}
