import { useForm, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import RichTextEditor from '../../../Components/RichTextEditor';
import { tr } from '../../../lib/adminI18n';

export default function PageForm({ page }) {
    const { app } = usePage().props;
    const locale = app.locale;

    const form = useForm({
        title: page.title || { ar: '', en: '' },
        summary: page.summary || { ar: '', en: '' },
        content: page.content || { ar: '', en: '' },
    });

    const submit = (event) => {
        event.preventDefault();
        form.put(route('admin.pages.update', { page: page.key }));
    };

    return (
        <AdminLayout title={tr(locale, 'محتوى الصفحة', 'Page Content')}>
            <form onSubmit={submit} className="surface p-6 text-slate-900">
                <h1 className="text-2xl font-bold">{tr(locale, `تعديل صفحة ${page.key}`, `Edit ${page.key} page`)}</h1>
                <div className="mt-6 grid gap-6">
                    {['ar', 'en'].map((locale) => (
                        <div key={locale} className="grid gap-4">
                            <h2 className="text-lg font-bold uppercase">{locale}</h2>
                            <input className="input mt-0" placeholder={`Title (${locale})`} value={form.data.title[locale]} onChange={(e) => form.setData('title', { ...form.data.title, [locale]: e.target.value })} />
                            <textarea className="input min-h-[110px]" placeholder={`Summary (${locale})`} value={form.data.summary[locale]} onChange={(e) => form.setData('summary', { ...form.data.summary, [locale]: e.target.value })} />
                            <RichTextEditor dir={locale === 'ar' ? 'rtl' : 'ltr'} value={form.data.content[locale]} onChange={(value) => form.setData('content', { ...form.data.content, [locale]: value })} />
                        </div>
                    ))}
                    <button type="submit" className="btn-primary w-fit">{tr(locale, 'حفظ', 'Save')}</button>
                </div>
            </form>
        </AdminLayout>
    );
}
