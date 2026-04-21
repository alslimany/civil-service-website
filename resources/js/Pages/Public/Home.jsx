import { Head, Link } from '@inertiajs/react';
import PublicLayout from '../../Layouts/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';
import { formatDate } from '../../lib/site';

export default function Home({ page, heroPost, posts, laws, services, gallery, magazines, seo }) {
    const locale = route().params.locale;
    const slides = page.sections?.hero_slides || [];
    const hero = slides[0];
    const heroImage = heroPost?.image_url || hero?.image_url;

    return (
        <PublicLayout seo={seo} transparentHeader fullWidth>
            <div className="">
                {heroImage ? (
                    <img
                        src={heroImage}
                        alt={heroPost?.title || hero?.title?.[locale] || 'Hero image'}
                        className="absolute inset-0 h-screen w-full object-cover"
                    />
                ) : null}
                <div className="absolute inset-0 h-screen bg-gradient-to-t from-black/75 via-black/45 to-black/15" />
                <section className="flex min-h-screen items-end overflow-hidden">
                    <div className="shell relative z-10 w-full pb-16 pt-36 sm:pb-24 sm:pt-44">
                        <div className="max-w-4xl">
                            <div className="mb-5 flex flex-wrap items-center gap-3">
                            {heroPost ? (
                                <div className="rounded-full bg-rose-600 px-3 py-2 text-xs font-bold uppercase tracking-[0.2em] text-white">
                                    {locale === 'ar' ? 'خبر رئيسي' : 'Headline'}
                                </div>
                            ) : null}
                        </div>

                        {heroPost ? (
                            <>
                                <p className="text-sm font-semibold text-white/80">{formatDate(heroPost.published_at, locale)}</p>
                                <h1 className="mt-4 text-4xl font-black leading-tight text-white sm:text-6xl">{heroPost.title}</h1>
                                <p>&nbsp;</p>
                                <p>&nbsp;</p>
                                <p>&nbsp;</p>
                                <div className="mt-0 mb-10 flex flex-wrap gap-3">
                                    <Link href={route('posts.show', { locale, postSlug: heroPost.slug })} className="btn-primary">
                                        {locale === 'ar' ? 'قراءة المزيد' : 'Read more'}
                                    </Link>
                                    <Link href={route('posts.index', { locale })} className="btn-secondary border-white/30 bg-white/10 text-white hover:bg-white/15">
                                        {locale === 'ar' ? 'كل الأخبار' : 'All news'}
                                    </Link>
                                </div>
                            </>
                        ) : (
                            <>
                                <h1 className="mt-5 text-4xl font-black leading-tight text-white sm:text-6xl">{page.content}</h1>
                                <p className="mt-5 max-w-2xl text-base leading-8 text-white/85">{page.summary}</p>
                            </>
                        )}
                    </div>
                </div>
                </section>
            </div>

            <section className="shell section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'الأخبار' : 'News'}
                    title={locale === 'ar' ? 'آخر المستجدات' : 'Latest updates'}
                    description={locale === 'ar' ? 'أهم الأخبار والأنشطة الصادرة عن الوزارة.' : 'Featured announcements and ministry activity highlights.'}
                />
                <div className="grid gap-6 lg:grid-cols-3">
                    {posts.map((post) => (
                        <article key={post.id} className="surface overflow-hidden">
                            {post.image_url ? <img src={post.image_url} alt={post.title} className="h-56 w-full object-cover" /> : null}
                            <div className="p-6">
                                <p className="text-sm text-slate-500">{formatDate(post.published_at, locale)}</p>
                                <h3 className="mt-3 text-xl font-bold">{post.title}</h3>
                                <p className="mt-3 text-sm leading-7 text-slate-600">{post.excerpt}</p>
                                <Link href={route('posts.show', { locale, postSlug: post.slug })} className="mt-5 inline-flex text-sm font-semibold text-[color:var(--brand-800)]">
                                    {locale === 'ar' ? 'قراءة المزيد' : 'Read more'}
                                </Link>
                            </div>
                        </article>
                    ))}
                </div>
            </section>

            <section className="shell section-space">
                <div className="grid gap-6 lg:grid-cols-2">
                    <div className="surface p-8">
                        <SectionHeading
                            eyebrow={locale === 'ar' ? 'تشريعات' : 'Legislation'}
                            title={locale === 'ar' ? 'اللوائح والقوانين' : 'Laws and regulations'}
                            description={locale === 'ar' ? 'وصول سريع إلى أهم الوثائق واللوائح.' : 'Quick access to core official documents.'}
                        />
                        <div className="grid gap-4">
                            {laws.map((law) => (
                                <a key={law.id} href={law.pdf_url} target="_blank" className="rounded-2xl border border-slate-200 p-4 hover:bg-stone-50">
                                    <p className="font-semibold">{law.title}</p>
                                    <p className="mt-1 text-sm text-slate-500">{law.issue_date}</p>
                                </a>
                            ))}
                        </div>
                    </div>
                    <div className="surface p-8">
                        <SectionHeading
                            eyebrow={locale === 'ar' ? 'خدمات' : 'Services'}
                            title={locale === 'ar' ? 'روابط سريعة ومفيدة' : 'Useful service links'}
                            description={locale === 'ar' ? 'خدمات وروابط للجهات الحكومية ذات الصلة.' : 'Important service and government links.'}
                        />
                        <div className="grid gap-4 sm:grid-cols-2">
                            {services.map((service) => (
                                <a key={service.id} href={service.url} target="_blank" className="rounded-2xl border border-slate-200 p-4 hover:bg-stone-50">
                                    <p className="font-semibold">{service.title}</p>
                                    <p className="mt-2 text-sm text-slate-600">{service.description}</p>
                                </a>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            <section className="shell section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'المعرض والمجلة' : 'Gallery and magazine'}
                    title={locale === 'ar' ? 'وسائط ومطبوعات رقمية' : 'Media and digital publications'}
                    description={locale === 'ar' ? 'صور رسمية وأعداد إلكترونية قابلة للتنزيل.' : 'Official photos and downloadable digital issues.'}
                />
                <div className="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                    <div className="grid gap-4 sm:grid-cols-3">
                        {gallery.slice(0, 6).map((item) => (
                            <div key={item.id} className="surface overflow-hidden">
                                <img src={item.image_url} alt={item.title} className="h-40 w-full object-cover" />
                            </div>
                        ))}
                    </div>
                    <div className="surface p-6">
                        <div className="grid gap-4">
                            {magazines.length ? (
                                magazines.map((magazine) => (
                                    <a key={magazine.id} href={magazine.pdf_url} target="_blank" className="flex gap-4 rounded-2xl border border-slate-200 p-4 hover:bg-stone-50">
                                        {magazine.cover_image_url ? (
                                            <img src={magazine.cover_image_url} alt={magazine.title} className="h-24 w-20 rounded-2xl object-cover" />
                                        ) : null}
                                        <div>
                                            <p className="font-semibold">{magazine.title}</p>
                                            <p className="mt-2 text-sm text-slate-600">{magazine.description}</p>
                                        </div>
                                    </a>
                                ))
                            ) : (
                                <div className="rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">
                                    {locale === 'ar'
                                        ? 'لا توجد أعداد منشورة بعد.'
                                        : 'No digital issues have been published yet.'}
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
