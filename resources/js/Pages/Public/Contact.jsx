import { useForm } from '@inertiajs/react';
import PublicLayout from '../../Layouts/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';

export default function Contact({ contact, seo }) {
    const locale = route().params.locale;
    const socialLinks = Object.entries(contact.social_links || {}).filter(([, url]) => typeof url === 'string' && url.trim() !== '');
    const form = useForm({
        name: '',
        phone: '',
        email: '',
        subject: '',
        message: '',
        website: '',
    });

    const submit = (event) => {
        event.preventDefault();
        form.post(route('contact.store', { locale }));
    };

    return (
        <PublicLayout seo={seo}>
            <section className="section-space">
                <div className="grid gap-8 lg:grid-cols-[0.85fr_1.15fr]">
                    <div className="surface p-8">
                        <SectionHeading
                            eyebrow={locale === 'ar' ? 'معلومات' : 'Information'}
                            title={locale === 'ar' ? 'بيانات التواصل' : 'Contact details'}
                            description={contact.address}
                        />
                        <div className="space-y-4 text-sm text-slate-700">
                            <p>{contact.email}</p>
                            <p>{contact.phone}</p>
                        </div>
                        {socialLinks.length ? (
                            <div className="mt-4 flex flex-wrap gap-2">
                                {socialLinks.map(([network, url]) => (
                                    <a
                                        key={network}
                                        href={url.trim()}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="rounded-full border border-slate-300 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-700 hover:border-[color:var(--brand-700)] hover:text-[color:var(--brand-800)]"
                                    >
                                        {network}
                                    </a>
                                ))}
                            </div>
                        ) : null}
                        {contact.map_url ? (
                            <iframe
                                title="Primary map"
                                src={contact.map_url}
                                className="mt-6 h-72 w-full rounded-3xl border-0"
                                loading="lazy"
                            />
                        ) : null}
                    </div>
                    <form onSubmit={submit} className="surface p-8">
                        <SectionHeading
                            eyebrow={locale === 'ar' ? 'راسلنا' : 'Write to us'}
                            title={locale === 'ar' ? 'أرسل رسالة' : 'Send a message'}
                            description={locale === 'ar' ? 'نرد على الاستفسارات الرسمية في أسرع وقت ممكن.' : 'We respond to official enquiries as quickly as possible.'}
                        />
                        <div className="grid gap-4 md:grid-cols-2">
                            <div>
                                <label className="label">{locale === 'ar' ? 'الاسم' : 'Name'}</label>
                                <input className="input" value={form.data.name} onChange={(e) => form.setData('name', e.target.value)} />
                            </div>
                            <div>
                                <label className="label">{locale === 'ar' ? 'الهاتف' : 'Phone'}</label>
                                <input className="input" value={form.data.phone} onChange={(e) => form.setData('phone', e.target.value)} />
                            </div>
                        </div>
                        <div className="mt-4">
                            <label className="label">{locale === 'ar' ? 'البريد الإلكتروني' : 'Email'}</label>
                            <input type="email" className="input" value={form.data.email} onChange={(e) => form.setData('email', e.target.value)} />
                        </div>
                        <div className="mt-4">
                            <label className="label">{locale === 'ar' ? 'الموضوع' : 'Subject'}</label>
                            <input className="input" value={form.data.subject} onChange={(e) => form.setData('subject', e.target.value)} />
                        </div>
                        <div className="hidden">
                            <input value={form.data.website} onChange={(e) => form.setData('website', e.target.value)} />
                        </div>
                        <div className="mt-4">
                            <label className="label">{locale === 'ar' ? 'الرسالة' : 'Message'}</label>
                            <textarea className="input min-h-[180px]" value={form.data.message} onChange={(e) => form.setData('message', e.target.value)} />
                        </div>
                        <button type="submit" disabled={form.processing} className="btn-primary mt-6">
                            {locale === 'ar' ? 'إرسال الرسالة' : 'Send message'}
                        </button>
                    </form>
                </div>
            </section>
        </PublicLayout>
    );
}
