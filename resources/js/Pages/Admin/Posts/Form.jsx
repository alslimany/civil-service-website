import { Link, useForm, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import RichTextEditor from '../../../Components/RichTextEditor';
import { tr } from '../../../lib/adminI18n';

export default function PostForm({ item }) {
    const { app, auth } = usePage().props;
    const locale = app.locale;
    const canPublish = auth?.can?.publishPosts;

    const form = useForm({
        title: item?.title || { ar: '', en: '' },
        excerpt: item?.excerpt || { ar: '', en: '' },
        content: item?.content || { ar: '', en: '' },
        published_at: item?.published_at || '',
        is_published: item?.is_published ?? true,
        is_featured: item?.is_featured ?? false,
        image: null,
    });

    const submit = (event) => {
        event.preventDefault();
        if (item) {
            form.put(route('admin.posts.update', { post: item.slug }), { forceFormData: true });
            return;
        }
        form.post(route('admin.posts.store'), { forceFormData: true });
    };

    return (
        <AdminLayout title={item ? tr(locale, 'تعديل خبر', 'Edit Post') : tr(locale, 'خبر جديد', 'New Post')}>
            <form onSubmit={submit} className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{item ? tr(locale, 'تعديل خبر', 'Edit Post') : tr(locale, 'خبر جديد', 'New Post')}</h1>
                    <Link href={route('admin.posts.index')} className="btn-secondary">{tr(locale, 'رجوع', 'Back')}</Link>
                </div>
                <div className="mt-6 grid gap-6">
                    <p className="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                        {tr(locale, 'سيتم توليد الرابط تلقائيا باللغتين العربية والانجليزية اعتمادا على العنوان.', 'Slugs are auto-generated in Arabic and English from the titles.')}
                    </p>
                    {['ar', 'en'].map((locale) => (
                        <div key={locale} className="grid gap-4">
                            <h2 className="text-lg font-bold uppercase">{locale === 'ar' ? tr(app.locale, 'العربية', 'Arabic') : tr(app.locale, 'الإنجليزية', 'English')}</h2>
                            <input className="input" placeholder={`Title (${locale})`} value={form.data.title[locale]} onChange={(e) => form.setData('title', { ...form.data.title, [locale]: e.target.value })} />
                            <textarea className="input min-h-[110px]" placeholder={`Excerpt (${locale})`} value={form.data.excerpt[locale]} onChange={(e) => form.setData('excerpt', { ...form.data.excerpt, [locale]: e.target.value })} />
                            <RichTextEditor
                                dir={locale === 'ar' ? 'rtl' : 'ltr'}
                                value={form.data.content[locale]}
                                uploadUrl={route('admin.posts.upload-image')}
                                onChange={(value) => form.setData('content', { ...form.data.content, [locale]: value })}
                            />
                        </div>
                    ))}
                    <div className="grid gap-4 md:grid-cols-2">
                        <input type="datetime-local" className="input mt-0" value={form.data.published_at} onChange={(e) => form.setData('published_at', e.target.value)} />
                        <input type="file" className="input mt-0" onChange={(e) => form.setData('image', e.target.files[0])} />
                    </div>
                    {item?.image_url ? <img src={item.image_url} alt="Featured" className="h-40 w-64 rounded-3xl object-cover" /> : null}
                    {canPublish ? (
                        <label className="flex items-center gap-3 text-sm font-medium">
                            <input type="checkbox" checked={form.data.is_published} onChange={(e) => form.setData('is_published', e.target.checked)} />
                            {tr(locale, 'منشور', 'Published')}
                        </label>
                    ) : (
                        <p className="text-sm text-amber-700">
                            {tr(locale, 'يمكنك إنشاء وتحديث الأخبار فقط. صلاحية النشر متاحة للناشر.', 'You can create and update posts. Publishing is restricted to publisher role.')}
                        </p>
                    )}
                    <label className="flex items-center gap-3 text-sm font-medium">
                        <input type="checkbox" checked={form.data.is_featured} onChange={(e) => form.setData('is_featured', e.target.checked)} />
                        {tr(locale, 'مميز في الصفحة الرئيسية', 'Featured on homepage')}
                    </label>
                    <button type="submit" className="btn-primary w-fit" disabled={form.processing}>
                        {tr(locale, 'حفظ', 'Save')}
                    </button>
                </div>
            </form>
        </AdminLayout>
    );
}
