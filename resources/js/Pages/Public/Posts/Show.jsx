import { Link } from '@inertiajs/react';
import PublicLayout from '../../../Layouts/PublicLayout';
import { formatDate } from '../../../lib/site';

export default function PostShow({ post, relatedPosts, seo }) {
    const locale = route().params.locale;

    return (
        <PublicLayout seo={seo}>
            <article className="section-space grid gap-8 lg:grid-cols-[1fr_320px]">
                <div className="surface overflow-hidden">
                    {post.image_url ? <img src={post.image_url} alt={post.title} className="h-80 w-full object-cover" /> : null}
                    <div className="p-8">
                        <p className="text-sm text-slate-500">{formatDate(post.published_at, locale)}</p>
                        <h1 className="mt-3 text-4xl font-black">{post.title}</h1>
                        <div className="prose mt-6 max-w-none leading-8 prose-p:text-slate-700" dangerouslySetInnerHTML={{ __html: post.content }} />
                    </div>
                </div>
                <aside className="surface h-fit p-6">
                    <h2 className="text-xl font-bold">{locale === 'ar' ? 'أخبار ذات صلة' : 'Related posts'}</h2>
                    <div className="mt-5 grid gap-4">
                        {relatedPosts.map((item) => (
                            <Link key={item.id} href={route('posts.show', { locale, postSlug: item.slug })} className="rounded-2xl border border-slate-200 p-4 hover:bg-stone-50">
                                <p className="font-semibold">{item.title}</p>
                                <p className="mt-2 text-sm text-slate-500">{formatDate(item.published_at, locale)}</p>
                            </Link>
                        ))}
                    </div>
                </aside>
            </article>
        </PublicLayout>
    );
}
