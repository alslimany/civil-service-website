import PublicLayout from '../../Layouts/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';
import Pagination from '../../Components/Pagination';
import { formatDate } from '../../lib/site';

export default function Magazines({ magazines, seo }) {
    const locale = route().params.locale;

    return (
        <PublicLayout seo={seo}>
            <section className="section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'منشورات' : 'Publications'}
                    title={locale === 'ar' ? 'المجلة الإلكترونية' : 'E-Magazine'}
                    description={locale === 'ar' ? 'قراءة وتنزيل الأعداد الرقمية.' : 'Read and download digital issues.'}
                />
                <div className="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    {magazines.data.map((magazine) => (
                        <article key={magazine.id} className="surface overflow-hidden">
                            {magazine.cover_image_url ? <img src={magazine.cover_image_url} alt={magazine.title} className="h-64 w-full object-cover" /> : null}
                            <div className="p-6">
                                <p className="text-sm text-slate-500">{formatDate(magazine.issue_date, locale)}</p>
                                <h3 className="mt-2 text-xl font-bold">{magazine.title}</h3>
                                <p className="mt-3 text-sm leading-7 text-slate-600">{magazine.description}</p>
                                {magazine.pdf_url ? (
                                    <a href={magazine.pdf_url} target="_blank" className="btn-primary mt-5">
                                        {locale === 'ar' ? 'فتح العدد' : 'Open issue'}
                                    </a>
                                ) : null}
                            </div>
                        </article>
                    ))}
                </div>
                <Pagination meta={magazines} />
            </section>
        </PublicLayout>
    );
}
