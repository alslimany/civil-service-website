import PublicLayout from '../../../Layouts/PublicLayout';
import SectionHeading from '../../../Components/SectionHeading';
import Pagination from '../../../Components/Pagination';
import { Link } from '@inertiajs/react';
import { formatDate } from '../../../lib/site';

export default function PostsIndex({ posts, seo }) {
    const locale = route().params.locale;

    return (
        <PublicLayout seo={seo}>
            <section className="section-space">
                <SectionHeading
                    eyebrow={locale === 'ar' ? 'مقالات' : 'Articles'}
                    title={locale === 'ar' ? 'الأخبار والمنشورات' : 'News and posts'}
                    description={locale === 'ar' ? 'كل الأخبار المنشورة على بوابة الوزارة.' : 'All published updates from the ministry portal.'}
                />
                <div className="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    {posts.data.map((post) => (
                        <article key={post.id} className="surface overflow-hidden">
                            {post.image_url ? <img src={post.image_url} alt={post.title} className="h-56 w-full object-cover" /> : null}
                            <div className="p-6">
                                <p className="text-sm text-slate-500">{formatDate(post.published_at, locale)}</p>
                                <h3 className="mt-3 text-xl font-bold">{post.title}</h3>
                                <p className="mt-3 text-sm leading-7 text-slate-600">{post.excerpt}</p>
                                <Link href={route('posts.show', { locale, postSlug: post.slug })} className="mt-5 inline-flex text-sm font-semibold text-[color:var(--brand-800)]">
                                    {locale === 'ar' ? 'فتح الخبر' : 'Open post'}
                                </Link>
                            </div>
                        </article>
                    ))}
                </div>
                <Pagination meta={posts} />
            </section>
        </PublicLayout>
    );
}
