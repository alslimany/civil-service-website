import PublicLayout from '../../Layouts/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';

export default function Services({ services, seo }) {
    const locale = route().params.locale;

    return (
        <PublicLayout seo={seo}>
            <section className="section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'خدمات' : 'Services'}
                    title={locale === 'ar' ? 'الخدمات والروابط الخارجية' : 'Services and external links'}
                    description={locale === 'ar' ? 'منصة موحدة للوصول إلى الخدمات المهمة.' : 'One place for important government and ministry services.'}
                />
                <div className="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    {services.map((service) => (
                        <a key={service.id} href={service.url} target="_blank" className="surface p-6 hover:-translate-y-1">
                            <h3 className="text-xl font-bold">{service.title}</h3>
                            <p className="mt-3 text-sm leading-7 text-slate-600">{service.description}</p>
                        </a>
                    ))}
                </div>
            </section>
        </PublicLayout>
    );
}
