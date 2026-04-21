import { useForm, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { tr } from '../../../lib/adminI18n';

export default function ContactForm({ item }) {
    const { app } = usePage().props;
    const locale = app.locale;

    const form = useForm({
        address: item.address || { ar: '', en: '' },
        phone: item.phone || '',
        email: item.email || '',
        map_url: item.map_url || '',
        secondary_map_url: item.secondary_map_url || '',
        social_links: item.social_links || { facebook: '', twitter: '', instagram: '', youtube: '' },
    });

    const submit = (event) => {
        event.preventDefault();
        form.put(route('admin.contact.update'));
    };

    return (
        <AdminLayout title={tr(locale, 'إعدادات التواصل', 'Contact Settings')}>
            <form onSubmit={submit} className="surface p-6 text-slate-900">
                <h1 className="text-2xl font-bold">{tr(locale, 'إعدادات التواصل', 'Contact settings')}</h1>
                <div className="mt-6 grid gap-4">
                    {['ar', 'en'].map((locale) => (
                        <textarea
                            key={locale}
                            className="input min-h-[110px] mt-0"
                            placeholder={`Address (${locale})`}
                            value={form.data.address[locale]}
                            onChange={(e) => form.setData('address', { ...form.data.address, [locale]: e.target.value })}
                        />
                    ))}
                    <div className="grid gap-4 md:grid-cols-2">
                        <input className="input mt-0" placeholder={tr(locale, 'الهاتف', 'Phone')} value={form.data.phone} onChange={(e) => form.setData('phone', e.target.value)} />
                        <input className="input mt-0" placeholder={tr(locale, 'البريد الإلكتروني', 'Email')} value={form.data.email} onChange={(e) => form.setData('email', e.target.value)} />
                        <input className="input mt-0" placeholder={tr(locale, 'رابط الخريطة الأساسية', 'Primary map URL')} value={form.data.map_url} onChange={(e) => form.setData('map_url', e.target.value)} />
                        <input className="input mt-0" placeholder={tr(locale, 'رابط الخريطة الثانوية', 'Secondary map URL')} value={form.data.secondary_map_url} onChange={(e) => form.setData('secondary_map_url', e.target.value)} />
                    </div>
                    {['facebook', 'twitter', 'instagram', 'youtube'].map((network) => (
                        <input
                            key={network}
                            className="input mt-0"
                            placeholder={`${network} URL`}
                            value={form.data.social_links[network] || ''}
                            onChange={(e) => form.setData('social_links', { ...form.data.social_links, [network]: e.target.value })}
                        />
                    ))}
                    <button type="submit" className="btn-primary w-fit">{tr(locale, 'حفظ', 'Save')}</button>
                </div>
            </form>
        </AdminLayout>
    );
}
