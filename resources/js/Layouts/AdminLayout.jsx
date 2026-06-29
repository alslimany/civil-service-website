import { Head, Link, usePage } from '@inertiajs/react';
import { useEffect } from 'react';
import FlashMessage from '../Components/FlashMessage';
import { tr } from '../lib/adminI18n';

const menu = (locale, can) => {
    const items = [];

    if (can.viewDashboard) {
        items.push({ label: tr(locale, 'لوحة التحكم', 'Dashboard'), route: 'admin.dashboard' });
    }

    if (can.managePosts) {
        items.push({ label: tr(locale, 'الأخبار', 'Posts'), route: 'admin.posts.index' });
    }

    if (can.manageWebsite) {
        items.push({ label: tr(locale, 'القوانين', 'Laws'), route: 'admin.laws.index' });
        items.push({ label: tr(locale, 'المعرض', 'Gallery'), route: 'admin.gallery.index' });
        items.push({ label: tr(locale, 'المجلات', 'Magazines'), route: 'admin.magazines.index' });
        items.push({ label: tr(locale, 'الخدمات', 'Services'), route: 'admin.services.index' });
        items.push({ label: tr(locale, 'التطبيقات', 'Apps'), route: 'admin.apps.index' });
        items.push({ label: tr(locale, 'صفحة من نحن', 'About Page'), route: 'admin.pages.edit', params: { page: 'about' } });
        items.push({ label: tr(locale, 'إعدادات التواصل', 'Contact Settings'), route: 'admin.contact.edit' });
    }

    if (can.viewMessages) {
        items.push({ label: tr(locale, 'الرسائل', 'Messages'), route: 'admin.messages.index' });
    }

    if (can.viewActivityLogs) {
        items.push({ label: tr(locale, 'سجل النشاط', 'Activity Log'), route: 'admin.activity.index' });
    }

    if (can.manageUsers) {
        items.push({ label: tr(locale, 'إدارة المستخدمين', 'Users Management'), route: 'admin.users.index' });
    }

    return items;
};

export default function AdminLayout({ children, title }) {
    const { app, auth, ziggy } = usePage().props;
    const locale = app.locale;
    const can = auth?.can || {};
    const targetLocale = locale === 'ar' ? 'en' : 'ar';
    const currentUrl = new URL(ziggy.location);
    currentUrl.searchParams.set('lang', targetLocale);

    useEffect(() => {
        document.documentElement.lang = app.locale;
        document.documentElement.dir = app.direction;
    }, [app.direction, app.locale]);

    return (
        <div className="admin-shell">
            <Head title={title || tr(locale, 'الإدارة', 'Admin')} />
            <div className="mx-auto grid min-h-screen max-w-7xl gap-6 px-4 py-6 lg:grid-cols-[280px_1fr]">
                <aside className="surface-soft h-fit p-6 text-slate-900">
                    <Link href={route('home', { locale: app.locale })} className="flex items-center gap-3">
                        <img src="/img/icon.svg" alt="Logo" className="h-12 w-12" />
                        <div>
                            <p className="text-xs uppercase tracking-[0.28em] text-slate-500">{tr(locale, 'الإدارة', 'Admin')}</p>
                            <p className="text-lg font-bold">{app.name[locale]}</p>
                        </div>
                    </Link>
                    <a
                        href={`${currentUrl.pathname}${currentUrl.search}`}
                        className="mt-4 inline-flex rounded-full border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                    >
                        {targetLocale === 'ar' ? 'العربية' : 'English'}
                    </a>
                    <nav className="mt-8 grid gap-2">
                        {menu(locale, can).map((item) => (
                            <Link
                                key={item.label}
                                href={route(item.route, item.params || {})}
                                className="rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100"
                            >
                                {item.label}
                            </Link>
                        ))}
                    </nav>

                    <div className="mt-8 border-t border-slate-200 pt-6">
                        <p className="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{auth?.user?.name}</p>
                        <Link
                            href={route('logout')}
                            method="post"
                            as="button"
                            className="w-full rounded-2xl border border-rose-200 px-4 py-3 text-sm font-semibold text-rose-700 hover:bg-rose-50"
                        >
                            {tr(locale, 'تسجيل الخروج', 'Logout')}
                        </Link>
                    </div>
                </aside>
                <div className="py-2">
                    <FlashMessage />
                    {children}
                </div>
            </div>
        </div>
    );
}
