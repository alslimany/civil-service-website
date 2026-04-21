import PublicLayout from '../../Layouts/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';

export default function About({ page, seo }) {
    const locale = route().params.locale;

    return (
        <PublicLayout seo={seo}>
            <section className="section-space">
                <SectionHeading eyebrow={locale === 'ar' ? 'عن الوزارة' : 'About'} title={page.title} description={page.summary} />
                <div className="surface p-8 sm:p-10">
                    <div className="prose max-w-none prose-headings:text-slate-950 prose-p:leading-8" dangerouslySetInnerHTML={{ __html: page.content }} />
                </div>
            </section>
        </PublicLayout>
    );
}
