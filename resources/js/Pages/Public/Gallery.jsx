import { useState } from 'react';
import PublicLayout from '../../Layouts/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';
import Pagination from '../../Components/Pagination';
import Lightbox from '../../Components/Lightbox';

export default function Gallery({ items, seo }) {
    const locale = route().params.locale;
    const [activeItem, setActiveItem] = useState(null);

    return (
        <PublicLayout seo={seo}>
            <section className="section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'صور' : 'Photos'}
                    title={locale === 'ar' ? 'معرض الصور' : 'Image gallery'}
                    description={locale === 'ar' ? 'صور رسمية من أنشطة الوزارة ومرافقها.' : 'Official images from ministry activities and facilities.'}
                />
                <div className="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                    {items.data.map((item) => (
                        <button key={item.id} type="button" className="surface overflow-hidden text-left" onClick={() => setActiveItem(item)}>
                            <img src={item.image_url} alt={item.title} className="h-64 w-full object-cover" />
                            <div className="p-4">
                                <h3 className="font-semibold">{item.title}</h3>
                                <p className="mt-2 text-sm text-slate-600">{item.caption}</p>
                            </div>
                        </button>
                    ))}
                </div>
                <Pagination meta={items} />
                <Lightbox item={activeItem} onClose={() => setActiveItem(null)} />
            </section>
        </PublicLayout>
    );
}
