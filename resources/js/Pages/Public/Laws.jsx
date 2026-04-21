import { useMemo, useState } from 'react';
import PublicLayout from '../../Layouts/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';

export default function Laws({ laws, seo }) {
    const locale = route().params.locale;
    const [year, setYear] = useState('');
    const [category, setCategory] = useState('');

    const years = [...new Set(laws.map((law) => law.issue_year).filter(Boolean))];
    const categories = [...new Set(laws.map((law) => law.category).filter(Boolean))];

    const filtered = useMemo(
        () =>
            laws.filter((law) => {
                const yearMatch = year ? String(law.issue_year) === year : true;
                const categoryMatch = category ? law.category === category : true;

                return yearMatch && categoryMatch;
            }),
        [category, laws, year],
    );

    return (
        <PublicLayout seo={seo}>
            <section className="section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'وثائق' : 'Documents'}
                    title={locale === 'ar' ? 'لوائح وقوانين' : 'Laws and Regulations'}
                    description={locale === 'ar' ? 'تصفية حسب السنة أو التصنيف.' : 'Filter by year or category.'}
                />
                <div className="surface p-6">
                    <div className="grid gap-4 border-b border-slate-200 pb-6 md:grid-cols-2">
                        <select value={year} onChange={(event) => setYear(event.target.value)} className="input mt-0">
                            <option value="">{locale === 'ar' ? 'كل السنوات' : 'All years'}</option>
                            {years.map((value) => (
                                <option key={value} value={value}>
                                    {value}
                                </option>
                            ))}
                        </select>
                        <select value={category} onChange={(event) => setCategory(event.target.value)} className="input mt-0">
                            <option value="">{locale === 'ar' ? 'كل التصنيفات' : 'All categories'}</option>
                            {categories.map((value) => (
                                <option key={value} value={value}>
                                    {value}
                                </option>
                            ))}
                        </select>
                    </div>
                    <div className="mt-6 grid gap-4">
                        {filtered.map((law) => (
                            <a key={law.id} href={law.pdf_url} target="_blank" className="rounded-2xl border border-slate-200 p-5 hover:bg-stone-50">
                                <div className="flex flex-wrap items-center justify-between gap-4">
                                    <div>
                                        <h3 className="text-lg font-bold">{law.title}</h3>
                                        <p className="mt-2 text-sm text-slate-600">{law.summary}</p>
                                    </div>
                                    <div className="text-sm text-slate-500">{law.issue_year}</div>
                                </div>
                            </a>
                        ))}
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
