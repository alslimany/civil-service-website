import { Link, useForm, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { tr } from '../../../lib/adminI18n';

export default function ServiceForm({ item }) {
    const { app } = usePage().props;
    const locale = app.locale;

    const form = useForm({
        title: item?.title || { ar: '', en: '' },
        description: item?.description || { ar: '', en: '' },
        url: item?.url || '',
        icon: item?.icon || '',
        sort_order: item?.sort_order || 0,
        is_active: item?.is_active ?? true,
    });

    const submit = (event) => {
        event.preventDefault();
        if (item) {
            form.put(route('admin.services.update', item.id));
            return;
        }
        form.post(route('admin.services.store'));
    };

    return (
        <AdminLayout title={item ? tr(locale, 'تعديل خدمة', 'Edit Service') : tr(locale, 'خدمة جديدة', 'New Service')}>
            <form onSubmit={submit} className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{item ? tr(locale, 'تعديل خدمة', 'Edit Service') : tr(locale, 'خدمة جديدة', 'New Service')}</h1>
                    <Link href={route('admin.services.index')} className="btn-secondary">{tr(locale, 'رجوع', 'Back')}</Link>
                </div>
                <div className="mt-6 grid gap-4">
                    {['ar', 'en'].map((locale) => (
                        <div key={locale} className="grid gap-4">
                            <h2 className="text-lg font-bold uppercase">{locale}</h2>
                            <input className="input mt-0" placeholder={`Title (${locale})`} value={form.data.title[locale]} onChange={(e) => form.setData('title', { ...form.data.title, [locale]: e.target.value })} />
                            <textarea className="input min-h-[110px]" placeholder={`Description (${locale})`} value={form.data.description[locale]} onChange={(e) => form.setData('description', { ...form.data.description, [locale]: e.target.value })} />
                        </div>
                    ))}
                    <div className="grid gap-4 md:grid-cols-3">
                        <input className="input mt-0" placeholder="URL" value={form.data.url} onChange={(e) => form.setData('url', e.target.value)} />
                        <input className="input mt-0" placeholder="Icon name" value={form.data.icon} onChange={(e) => form.setData('icon', e.target.value)} />
                        <input type="number" className="input mt-0" value={form.data.sort_order} onChange={(e) => form.setData('sort_order', e.target.value)} />
                    </div>
                    <label className="flex items-center gap-3 text-sm font-medium">
                        <input type="checkbox" checked={form.data.is_active} onChange={(e) => form.setData('is_active', e.target.checked)} />
                        {tr(locale, 'نشط', 'Active')}
                    </label>
                    <button className="btn-primary w-fit" type="submit">{tr(locale, 'حفظ', 'Save')}</button>
                </div>
            </form>
        </AdminLayout>
    );
}
