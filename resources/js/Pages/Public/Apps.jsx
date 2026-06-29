import PublicLayout from '../../Layouts/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';

function StoreBadge({ label }) {
    return (
        <span className="inline-flex items-center rounded-full border border-accent-200 bg-accent-100 px-3 py-1 text-xs font-semibold text-brand-900">
            {label}
        </span>
    );
}

function AppLinks({ app, locale }) {
    const links = [];

    if (app.website_url) {
        links.push({
            href: app.website_url,
            label: locale === 'ar' ? 'زيارة الموقع' : 'Visit website',
            variant: 'primary',
        });
    }

    if (app.app_store_url) {
        links.push({
            href: app.app_store_url,
            label: 'App Store',
            variant: 'secondary',
        });
    }

    if (app.play_store_url) {
        links.push({
            href: app.play_store_url,
            label: locale === 'ar' ? 'Google Play' : 'Google Play',
            variant: 'secondary',
        });
    }

    if (!links.length) {
        return null;
    }

    return (
        <div className="mt-5 flex flex-wrap gap-2">
            {links.map((link) => (
                <a
                    key={link.label}
                    href={link.href}
                    target="_blank"
                    rel="noreferrer"
                    className={link.variant === 'primary' ? 'btn-primary' : 'btn-secondary'}
                >
                    {link.label}
                </a>
            ))}
        </div>
    );
}

export default function Apps({ apps, seo }) {
    const locale = route().params.locale;

    return (
        <PublicLayout seo={seo}>
            <section className="section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'التطبيقات' : 'Apps'}
                    title={locale === 'ar' ? 'تطبيقات الوزارة الرقمية' : 'Ministry digital apps'}
                    description={
                        locale === 'ar'
                            ? 'حمّل تطبيقات الوزارة أو زر روابط الخدمات الرقمية الرسمية.'
                            : 'Download ministry apps or visit official digital service links.'
                    }
                />

                {apps.length ? (
                    <div className="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        {apps.map((app) => (
                            <article key={app.id} className="home-card group overflow-hidden">
                                <div className="h-1 bg-gradient-to-r from-brand-900 via-accent to-accent2" />
                                <div className="p-6">
                                    <div className="flex items-start gap-4">
                                        {app.icon_url ? (
                                            <img
                                                src={app.icon_url}
                                                alt={app.name}
                                                className="h-16 w-16 shrink-0 rounded-2xl object-cover shadow-md ring-1 ring-slate-200"
                                            />
                                        ) : (
                                            <span className="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-primary-100 text-lg font-bold text-brand-900">
                                                {app.name?.charAt(0)}
                                            </span>
                                        )}
                                        <div>
                                            <p className="text-xs font-semibold uppercase tracking-[0.18em] text-brand-700">{app.name}</p>
                                            <h3 className="mt-2 text-xl font-bold text-slate-950">{app.title}</h3>
                                        </div>
                                    </div>

                                    <div className="mt-4 flex flex-wrap gap-2">
                                        {app.website_url ? <StoreBadge label={locale === 'ar' ? 'موقع' : 'Website'} /> : null}
                                        {app.app_store_url ? <StoreBadge label="iOS" /> : null}
                                        {app.play_store_url ? <StoreBadge label="Android" /> : null}
                                    </div>

                                    <AppLinks app={app} locale={locale} />
                                </div>
                            </article>
                        ))}
                    </div>
                ) : (
                    <div className="surface p-8 text-center text-sm text-slate-500">
                        {locale === 'ar' ? 'لا توجد تطبيقات متاحة حالياً.' : 'No apps are available at the moment.'}
                    </div>
                )}
            </section>
        </PublicLayout>
    );
}
