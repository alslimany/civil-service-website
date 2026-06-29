import { Link, useForm, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { tr } from '../../../lib/adminI18n';

export default function AppForm({ item }) {
    const { app } = usePage().props;
    const locale = app.locale;

    const form = useForm({
        name: item?.name || { ar: '', en: '' },
        title: item?.title || { ar: '', en: '' },
        website_url: item?.website_url || '',
        app_store_url: item?.app_store_url || '',
        play_store_url: item?.play_store_url || '',
        sort_order: item?.sort_order || 0,
        is_active: item?.is_active ?? true,
        icon: null,
    });

    const submit = (event) => {
        event.preventDefault();

        if (item) {
            form.transform((data) => ({ ...data, _method: 'put' })).post(route('admin.apps.update', item.id), { forceFormData: true });

            return;
        }

        form.post(route('admin.apps.store'), { forceFormData: true });
    };

    return (
        <AdminLayout title={item ? tr(locale, 'تعديل تطبيق', 'Edit App') : tr(locale, 'تطبيق جديد', 'New App')}>
            <form onSubmit={submit} className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{item ? tr(locale, 'تعديل تطبيق', 'Edit App') : tr(locale, 'تطبيق جديد', 'New App')}</h1>
                    <Link href={route('admin.apps.index')} className="btn-secondary">
                        {tr(locale, 'رجوع', 'Back')}
                    </Link>
                </div>

                <div className="mt-6 grid gap-6">
                    {['ar', 'en'].map((lang) => (
                        <div key={lang} className="grid gap-4 rounded-2xl border border-slate-200 p-4">
                            <h2 className="text-lg font-bold uppercase">{lang}</h2>
                            <input
                                className="input mt-0"
                                placeholder={tr(locale, `الاسم (${lang})`, `Name (${lang})`)}
                                value={form.data.name[lang]}
                                onChange={(e) => form.setData('name', { ...form.data.name, [lang]: e.target.value })}
                            />
                            <input
                                className="input mt-0"
                                placeholder={tr(locale, `العنوان (${lang})`, `Title (${lang})`)}
                                value={form.data.title[lang]}
                                onChange={(e) => form.setData('title', { ...form.data.title, [lang]: e.target.value })}
                            />
                        </div>
                    ))}

                    <div className="grid gap-4 rounded-2xl border border-slate-200 p-4">
                        <h2 className="text-lg font-bold">{tr(locale, 'الروابط', 'Links')}</h2>
                        <p className="text-sm text-slate-500">
                            {tr(locale, 'أضف رابط موقع أو متجر تطبيقات أو كليهما.', 'Add a website link, app store links, or both.')}
                        </p>
                        <input
                            className="input mt-0"
                            placeholder={tr(locale, 'رابط الموقع', 'Website URL')}
                            value={form.data.website_url}
                            onChange={(e) => form.setData('website_url', e.target.value)}
                        />
                        <input
                            className="input mt-0"
                            placeholder="App Store URL"
                            value={form.data.app_store_url}
                            onChange={(e) => form.setData('app_store_url', e.target.value)}
                        />
                        <input
                            className="input mt-0"
                            placeholder="Google Play URL"
                            value={form.data.play_store_url}
                            onChange={(e) => form.setData('play_store_url', e.target.value)}
                        />
                    </div>

                    <div className="grid gap-4 md:grid-cols-2">
                        <div>
                            <label className="label">{tr(locale, 'أيقونة التطبيق', 'App icon')}</label>
                            <input type="file" accept="image/*" className="input mt-2" onChange={(e) => form.setData('icon', e.target.files[0])} />
                            {item?.icon_url ? (
                                <img src={item.icon_url} alt="" className="mt-3 h-16 w-16 rounded-2xl object-cover ring-1 ring-slate-200" />
                            ) : null}
                        </div>
                        <div>
                            <label className="label">{tr(locale, 'الترتيب', 'Sort order')}</label>
                            <input
                                type="number"
                                className="input mt-2"
                                value={form.data.sort_order}
                                onChange={(e) => form.setData('sort_order', e.target.value)}
                            />
                        </div>
                    </div>

                    <label className="flex items-center gap-3 text-sm font-medium">
                        <input type="checkbox" checked={form.data.is_active} onChange={(e) => form.setData('is_active', e.target.checked)} />
                        {tr(locale, 'نشط', 'Active')}
                    </label>

                    <button className="btn-primary w-fit" type="submit" disabled={form.processing}>
                        {tr(locale, 'حفظ', 'Save')}
                    </button>
                </div>
            </form>
        </AdminLayout>
    );
}
