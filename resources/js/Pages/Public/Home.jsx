import { Head, Link } from '@inertiajs/react';
import PublicLayout from '../../Layouts/PublicLayout';
import SectionHeading from '../../Components/SectionHeading';
import { formatDate } from '../../lib/site';

function DocumentIcon() {
    return (
        <svg viewBox="0 0 24 24" aria-hidden="true" className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="1.8">
            <path d="M8 3h6l4 4v14H8V3Z" />
            <path d="M14 3v4h4" />
            <path d="M10 13h6M10 17h4" />
        </svg>
    );
}

function ServiceIcon() {
    return (
        <svg viewBox="0 0 24 24" aria-hidden="true" className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="1.8">
            <path d="M12 3 4 7v6c0 5 3.5 8 8 8s8-3 8-8V7l-8-4Z" />
            <path d="M9.5 12.5 11 14l3.5-3.5" />
        </svg>
    );
}

export default function Home({ page, heroPost, posts, laws, services, gallery, magazines, seo }) {
    const locale = route().params.locale;
    const slides = page.sections?.hero_slides || [];
    const hero = slides[0];
    const heroImage = heroPost?.image_url || hero?.image_url;

    return (
        <PublicLayout seo={seo} transparentHeader fullWidth>
            <div className="relative">
                {heroImage ? (
                    <img
                        src={heroImage}
                        alt={heroPost?.title || hero?.title?.[locale] || 'Hero image'}
                        className="absolute inset-0 h-screen w-full object-cover"
                    />
                ) : (
                    <div className="absolute inset-0 h-screen bg-gradient-to-br from-brand-900 via-primary-700 to-accent2" />
                )}
                <div className="absolute inset-0 h-screen bg-gradient-to-t from-brand-900/95 via-brand-900/55 to-brand-900/20" />
                <div className="absolute inset-0 h-screen home-hero-pattern opacity-[0.07]" />
                <section className="relative flex min-h-screen items-end overflow-hidden">
                    <div className="shell relative z-10 w-full pb-16 pt-36 sm:pb-24 sm:pt-44">
                        <div className="max-w-4xl home-fade-up">
                            {heroPost ? (
                                <>
                                    <div className="mb-5 flex flex-wrap items-center gap-3">
                                        <span className="inline-flex items-center gap-2 rounded-full border border-accent-200 bg-accent/90 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-white">
                                            <span className="h-1.5 w-1.5 rounded-full bg-white" />
                                            {locale === 'ar' ? 'خبر رئيسي' : 'Headline'}
                                        </span>
                                    </div>
                                    <p className="text-sm font-semibold text-accent-200">{formatDate(heroPost.published_at, locale)}</p>
                                    <h1 className="mt-4 text-4xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">{heroPost.title}</h1>
                                    {heroPost.excerpt ? (
                                        <p className="mt-5 max-w-3xl text-base leading-8 text-white/80 sm:text-lg">{heroPost.excerpt}</p>
                                    ) : null}
                                    <div className="mt-8 flex flex-wrap gap-3">
                                        <Link href={route('posts.show', { locale, postSlug: heroPost.slug })} className="btn-primary">
                                            {locale === 'ar' ? 'قراءة المزيد' : 'Read more'}
                                        </Link>
                                        <Link
                                            href={route('posts.index', { locale })}
                                            className="btn-secondary border-white/30 bg-white/10 text-white hover:border-white/40 hover:bg-white/15"
                                        >
                                            {locale === 'ar' ? 'كل الأخبار' : 'All news'}
                                        </Link>
                                    </div>
                                </>
                            ) : (
                                <>
                                    <span className="eyebrow border-white/20 bg-white/10 text-white">{locale === 'ar' ? 'بوابة الوزارة' : 'Ministry Portal'}</span>
                                    <h1 className="mt-5 text-4xl font-black leading-tight text-white sm:text-5xl lg:text-6xl">{page.content}</h1>
                                    <p className="mt-5 max-w-2xl text-base leading-8 text-white/85 sm:text-lg">{page.summary}</p>
                                </>
                            )}
                        </div>
                    </div>
                </section>
            </div>

            <section className="home-section-band shell section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'الأخبار' : 'News'}
                    title={locale === 'ar' ? 'آخر المستجدات' : 'Latest updates'}
                    description={locale === 'ar' ? 'أهم الأخبار والأنشطة الصادرة عن الوزارة.' : 'Featured announcements and ministry activity highlights.'}
                />
                <div className="grid gap-6 lg:grid-cols-3">
                    {posts.map((post, index) => (
                        <article key={post.id} className={`home-card group overflow-hidden ${index === 0 ? 'home-fade-up' : 'home-fade-up-delay'}`}>
                            {post.image_url ? (
                                <div className="relative overflow-hidden">
                                    <img
                                        src={post.image_url}
                                        alt={post.title}
                                        className="h-56 w-full object-cover transition duration-500 group-hover:scale-105"
                                    />
                                    <div className="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-900 via-accent to-accent2" />
                                </div>
                            ) : (
                                <div className="h-1 bg-gradient-to-r from-brand-900 via-accent to-accent2" />
                            )}
                            <div className="p-6">
                                <p className="text-xs font-semibold uppercase tracking-[0.18em] text-brand-700">{formatDate(post.published_at, locale)}</p>
                                <h3 className="mt-3 text-xl font-bold text-slate-950 transition group-hover:text-brand-900">{post.title}</h3>
                                <p className="mt-3 line-clamp-3 text-sm leading-7 text-slate-600">{post.excerpt}</p>
                                <Link
                                    href={route('posts.show', { locale, postSlug: post.slug })}
                                    className="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-900"
                                >
                                    {locale === 'ar' ? 'قراءة المزيد' : 'Read more'}
                                    <span aria-hidden="true">{locale === 'ar' ? '←' : '→'}</span>
                                </Link>
                            </div>
                        </article>
                    ))}
                </div>
            </section>

            <section className="shell section-space">
                <div className="grid gap-6 lg:grid-cols-2">
                    <div className="home-panel surface p-8">
                        <SectionHeading
                            eyebrow={locale === 'ar' ? 'تشريعات' : 'Legislation'}
                            title={locale === 'ar' ? 'اللوائح والقوانين' : 'Laws and regulations'}
                            description={locale === 'ar' ? 'وصول سريع إلى أهم الوثائق واللوائح.' : 'Quick access to core official documents.'}
                        />
                        <div className="grid gap-3">
                            {laws.map((law) => (
                                <a
                                    key={law.id}
                                    href={law.pdf_url}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="home-list-item group"
                                >
                                    <span className="home-list-icon bg-primary-100 text-brand-900">
                                        <DocumentIcon />
                                    </span>
                                    <span>
                                        <p className="font-semibold text-slate-900 transition group-hover:text-brand-900">{law.title}</p>
                                        <p className="mt-1 text-sm text-slate-500">{law.issue_date}</p>
                                    </span>
                                </a>
                            ))}
                        </div>
                    </div>
                    <div className="home-panel surface p-8">
                        <SectionHeading
                            eyebrow={locale === 'ar' ? 'خدمات' : 'Services'}
                            title={locale === 'ar' ? 'روابط سريعة ومفيدة' : 'Useful service links'}
                            description={locale === 'ar' ? 'خدمات وروابط للجهات الحكومية ذات الصلة.' : 'Important service and government links.'}
                        />
                        <div className="grid gap-3 sm:grid-cols-2">
                            {services.map((service) => (
                                <a
                                    key={service.id}
                                    href={service.url}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="home-service-card group"
                                >
                                    <span className="home-list-icon bg-accent-100 text-brand-900">
                                        <ServiceIcon />
                                    </span>
                                    <span>
                                        <p className="font-semibold text-slate-900 transition group-hover:text-brand-900">{service.title}</p>
                                        <p className="mt-2 line-clamp-2 text-sm text-slate-600">{service.description}</p>
                                    </span>
                                </a>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            <section className="home-section-band shell section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'المعرض والمجلة' : 'Gallery and magazine'}
                    title={locale === 'ar' ? 'وسائط ومطبوعات رقمية' : 'Media and digital publications'}
                    description={locale === 'ar' ? 'صور رسمية وأعداد إلكترونية قابلة للتنزيل.' : 'Official photos and downloadable digital issues.'}
                />
                <div className="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                    <div className="grid gap-4 sm:grid-cols-3">
                        {gallery.slice(0, 6).map((item) => (
                            <div key={item.id} className="home-gallery-item group overflow-hidden">
                                <img
                                    src={item.image_url}
                                    alt={item.title}
                                    className="h-40 w-full object-cover transition duration-500 group-hover:scale-105"
                                />
                                <div className="absolute inset-0 bg-gradient-to-t from-brand-900/70 to-transparent opacity-0 transition group-hover:opacity-100" />
                            </div>
                        ))}
                    </div>
                    <div className="home-panel surface p-6">
                        <div className="grid gap-4">
                            {magazines.length ? (
                                magazines.map((magazine) => (
                                    <a
                                        key={magazine.id}
                                        href={magazine.pdf_url}
                                        target="_blank"
                                        rel="noreferrer"
                                        className="home-magazine-card group"
                                    >
                                        {magazine.cover_image_url ? (
                                            <img
                                                src={magazine.cover_image_url}
                                                alt={magazine.title}
                                                className="h-24 w-20 shrink-0 rounded-2xl object-cover shadow-md ring-1 ring-black/5"
                                            />
                                        ) : (
                                            <span className="flex h-24 w-20 shrink-0 items-center justify-center rounded-2xl bg-primary-100 text-brand-900">
                                                <DocumentIcon />
                                            </span>
                                        )}
                                        <span>
                                            <p className="font-semibold text-slate-900 transition group-hover:text-brand-900">{magazine.title}</p>
                                            <p className="mt-2 line-clamp-2 text-sm text-slate-600">{magazine.description}</p>
                                        </span>
                                    </a>
                                ))
                            ) : (
                                <div className="rounded-2xl border border-dashed border-slate-300 bg-white/60 p-6 text-sm text-slate-500">
                                    {locale === 'ar' ? 'لا توجد أعداد منشورة بعد.' : 'No digital issues have been published yet.'}
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
