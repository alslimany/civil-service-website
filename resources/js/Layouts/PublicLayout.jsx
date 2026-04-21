import { Head, Link, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import FlashMessage from '../Components/FlashMessage';
import LanguageSwitcher from '../Components/LanguageSwitcher';

const navItems = [
    { key: 'home', label: { ar: 'الرئيسية', en: 'Home' }, route: 'home' },
    { key: 'about', label: { ar: 'عن الوزارة', en: 'About' }, route: 'about' },
    { key: 'laws', label: { ar: 'اللوائح والقوانين', en: 'Laws' }, route: 'laws.index' },
    { key: 'services', label: { ar: 'الخدمات', en: 'Services' }, route: 'services.index' },
    { key: 'posts', label: { ar: 'الأخبار', en: 'Posts' }, route: 'posts.index' },
    { key: 'gallery', label: { ar: 'المعرض', en: 'Gallery' }, route: 'gallery.index' },
    { key: 'magazines', label: { ar: 'المجلة الإلكترونية', en: 'E-Magazine' }, route: 'magazines.index' },
    { key: 'contact', label: { ar: 'اتصل بنا', en: 'Contact' }, route: 'contact.create' },
];

function SocialIcon({ network }) {
    const key = String(network || '').toLowerCase();

    if (key === 'facebook') {
        return (
            <svg viewBox="0 0 24 24" aria-hidden="true" className="h-4 w-4" fill="currentColor">
                <path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.6 1.6-1.6h1.7V4.8c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.4V11H8v3h2.9v8h2.6Z" />
            </svg>
        );
    }

    if (key === 'twitter' || key === 'x') {
        return (
            <svg viewBox="0 0 24 24" aria-hidden="true" className="h-4 w-4" fill="currentColor">
                <path d="M18.9 3H22l-6.8 7.7L23.2 21h-6.3l-4.9-6.4L6.3 21H3.2l7.3-8.4L.8 3h6.4l4.4 5.8L18.9 3Zm-1.1 16.1h1.7L6.2 4.8H4.4l13.4 14.3Z" />
            </svg>
        );
    }

    if (key === 'instagram') {
        return (
            <svg viewBox="0 0 24 24" aria-hidden="true" className="h-4 w-4" fill="currentColor">
                <path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2Zm0 2A3.5 3.5 0 0 0 4 7.5v9A3.5 3.5 0 0 0 7.5 20h9a3.5 3.5 0 0 0 3.5-3.5v-9A3.5 3.5 0 0 0 16.5 4h-9Zm9.8 1.5a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" />
            </svg>
        );
    }

    if (key === 'youtube') {
        return (
            <svg viewBox="0 0 24 24" aria-hidden="true" className="h-4 w-4" fill="currentColor">
                <path d="M21.6 7.2a2.8 2.8 0 0 0-2-2c-1.8-.5-7.6-.5-7.6-.5s-5.8 0-7.6.5a2.8 2.8 0 0 0-2 2A29 29 0 0 0 2 12a29 29 0 0 0 .4 4.8 2.8 2.8 0 0 0 2 2c1.8.5 7.6.5 7.6.5s5.8 0 7.6-.5a2.8 2.8 0 0 0 2-2A29 29 0 0 0 22 12a29 29 0 0 0-.4-4.8ZM10 15.5v-7l6 3.5-6 3.5Z" />
            </svg>
        );
    }

    if (key === 'linkedin') {
        return (
            <svg viewBox="0 0 24 24" aria-hidden="true" className="h-4 w-4" fill="currentColor">
                <path d="M4.8 3.5a1.8 1.8 0 1 1 0 3.6 1.8 1.8 0 0 1 0-3.6ZM3.5 8.8h2.6V21H3.5V8.8Zm6.2 0h2.5v1.7h.1c.4-.8 1.5-2 3.2-2 3.4 0 4 2.2 4 5.1V21h-2.6v-6.5c0-1.6 0-3.5-2.1-3.5s-2.4 1.7-2.4 3.4V21H9.7V8.8Z" />
            </svg>
        );
    }

    return (
        <svg viewBox="0 0 24 24" aria-hidden="true" className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2">
            <circle cx="12" cy="12" r="9" />
            <path d="M8 12h8" />
            <path d="M12 8v8" />
        </svg>
    );
}

export default function PublicLayout({ children, seo = {}, transparentHeader = false, fullWidth = false }) {
    const { app, auth } = usePage().props;
    const [open, setOpen] = useState(false);
    const socialLinks = Object.entries(app.socialLinks || {});

    useEffect(() => {
        document.documentElement.lang = app.locale;
        document.documentElement.dir = app.direction;
    }, [app.direction, app.locale]);

    const locale = app.locale;

    return (
        <>
            <Head>
                <title>{seo.title || (locale === 'ar' ? 'وزارة الخدمة المدنية' : 'Ministry of Civil Service')}</title>
                {seo.description ? <meta name="description" content={seo.description} /> : null}
            </Head>

            <div className="min-h-screen" dir={app.direction}>
                <header
                    className={`${
                        transparentHeader
                            ? 'fixed inset-x-0 top-0 z-50 bg-black/15 backdrop-blur-md'
                            : 'fixed inset-x-0 top-0 z-50 overflow-hidden bg-[color:var(--brand-900)] shadow-lg shadow-black/10'
                    } text-white`}
                >
                    {!transparentHeader ? (
                        <div className="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(212,181,117,0.2),transparent_26%),linear-gradient(135deg,rgba(23,51,39,1),rgba(33,73,54,0.96))]" />
                    ) : null}
                    <div className="shell relative py-5">
                        <div className="flex flex-wrap items-center justify-between gap-4">
                            <Link href={route('home', { locale })} className="flex items-center gap-4">
                                <img
                                    src="/brand/logo.png"
                                    alt="Ministry logo"
                                    className={`h-14 w-14 rounded-full p-1 ${transparentHeader ? 'bg-black/20 backdrop-blur' : 'bg-white/10'}`}
                                />
                                <div>
                                    <p className="text-lg font-bold">{app.name[locale]}</p>
                                </div>
                            </Link>
                            <div className="hidden items-center gap-3 lg:flex">
                                <LanguageSwitcher />
                                {auth.user ? (
                                    <Link href={route('admin.dashboard')} className="btn-secondary border-white/20 bg-white/10 text-white hover:bg-white/15">
                                        {locale === 'ar' ? 'لوحة التحكم' : 'Admin'}
                                    </Link>
                                ) : (
                                    <span></span>
                                )}
                            </div>
                            <button
                                type="button"
                                className="rounded-full border border-white/20 px-4 py-2 text-sm font-semibold lg:hidden"
                                onClick={() => setOpen((value) => !value)}
                            >
                                {locale === 'ar' ? 'القائمة' : 'Menu'}
                            </button>
                        </div>
                        <nav className={`${open ? 'mt-5 flex' : 'hidden'} flex-col gap-3 lg:mt-6 lg:flex lg:flex-row lg:flex-wrap lg:gap-2`}>
                            {navItems.map((item) => (
                                <Link
                                    key={item.key}
                                    href={route(item.route, { locale })}
                                    className="rounded-full px-4 py-2 text-sm font-medium text-white/85 hover:bg-white/10 hover:text-white"
                                >
                                    {item.label[locale]}
                                </Link>
                            ))}
                            <div className="lg:hidden">
                                <LanguageSwitcher />
                            </div>
                        </nav>
                    </div>
                </header>

                <main className={fullWidth ? '' : 'shell pt-32 pb-8 sm:pb-10'}>
                    {!fullWidth ? <FlashMessage /> : null}
                    {fullWidth ? (
                        <>
                            <div className="shell pt-28">
                                <FlashMessage />
                            </div>
                            {children}
                        </>
                    ) : (
                        children
                    )}
                </main>

                <footer className="mt-12 border-t border-slate-200 bg-white/80 py-10">
                    <div className="shell grid gap-8 md:grid-cols-3">
                        <div>
                            <h3 className="text-lg font-bold">{app.name[locale]}</h3>
                            <p className="mt-3 max-w-sm text-sm leading-7 text-slate-600">
                                {locale === 'ar'
                                    ? 'بوابة رقمية حديثة لعرض الأخبار والخدمات والتشريعات الخاصة بوزارة الخدمة المدنية.'
                                    : 'A modern digital portal for ministry news, services, and official legislation.'}
                            </p>
                        </div>
                        <div>
                            <h4 className="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">
                                {locale === 'ar' ? 'روابط سريعة' : 'Quick Links'}
                            </h4>
                            <div className="mt-4 grid gap-2">
                                {navItems.slice(0, 4).map((item) => (
                                    <Link key={item.key} href={route(item.route, { locale })} className="text-sm text-slate-700 hover:text-[color:var(--brand-800)]">
                                        {item.label[locale]}
                                    </Link>
                                ))}
                            </div>
                        </div>
                        <div>
                            <h4 className="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">
                                {locale === 'ar' ? 'تواصل' : 'Contact'}
                            </h4>
                            <p className="mt-4 text-sm text-slate-700">{app.contactEmail}</p>
                            {socialLinks.length ? (
                                <div className="mt-4 flex flex-wrap gap-2">
                                    {socialLinks.map(([network, url]) => (
                                        <a
                                            key={network}
                                            href={url}
                                            target="_blank"
                                            rel="noreferrer"
                                            aria-label={network}
                                            title={network}
                                            className="rounded-full border border-slate-300 p-2 text-slate-700 hover:border-[color:var(--brand-700)] hover:text-[color:var(--brand-800)]"
                                        >
                                            <SocialIcon network={network} />
                                            <span className="sr-only">{network}</span>
                                        </a>
                                    ))}
                                </div>
                            ) : null}
                        </div>
                    </div>
                </footer>
            </div>
        </>
    );
}
