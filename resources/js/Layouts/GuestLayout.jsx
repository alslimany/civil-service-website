import ApplicationLogo from '@/Components/ApplicationLogo';
import { Head, Link, usePage } from '@inertiajs/react';
import { useEffect } from 'react';

export default function GuestLayout({ children }) {
    const { app } = usePage().props;
    const isArabic = app.locale === 'ar';
    const headerText = isArabic ? 'البوابة الرسمية' : 'Official Portal';
    const pageTitle = isArabic ? 'المصادقة' : 'Authentication';
    const portalText = isArabic
        ? 'بوابة إدارية آمنة لإدارة محتوى موقع وزارة الخدمة المدنية.'
        : 'Secure administrative portal for managing the Ministry of Civil Service website.';

    useEffect(() => {
        document.documentElement.lang = app.locale;
        document.documentElement.dir = app.direction;
    }, [app.direction, app.locale]);

    return (
        <div className="relative min-h-screen bg-brand-900">
            <Head title={pageTitle} />
            <div className="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(89,166,148,0.22),transparent_28%),linear-gradient(135deg,rgba(20,84,99,1),rgba(15,65,80,0.98))]" />
            <div className="absolute inset-0 home-hero-pattern opacity-[0.06]" />

            <div className="relative flex min-h-screen items-center justify-center px-4 py-10">
                <div className="w-full max-w-5xl overflow-hidden rounded-[2rem] border border-white/10 bg-white shadow-2xl shadow-black/25">
                    <div className="grid lg:grid-cols-5">
                        <aside className="relative hidden overflow-hidden bg-gradient-to-br from-brand-900 via-primary-700 to-accent2 lg:col-span-2 lg:flex lg:flex-col lg:justify-between lg:p-10">
                            <div className="absolute inset-0 home-hero-pattern opacity-[0.08]" />
                            <div className="relative">
                                <Link href={route('home', { locale: app.locale })}>
                                    <img src="/img/logo.svg" alt={app.name[app.locale]} className="h-14 w-auto brightness-0 invert" />
                                </Link>
                                <p className="mt-8 text-xs font-semibold uppercase tracking-[0.24em] text-accent-200">{headerText}</p>
                                <p className="mt-4 text-2xl font-bold leading-snug text-white">{app.name[app.locale]}</p>
                                <p className="mt-4 max-w-xs text-sm leading-7 text-white/75">{portalText}</p>
                            </div>
                            <div className="relative mt-10 flex items-center gap-3 text-white/70">
                                <ApplicationLogo className="h-10 w-10 brightness-0 invert opacity-80" />
                                <p className="text-xs leading-6">{isArabic ? 'وزارة الخدمة المدنية' : 'Ministry of Civil Service'}</p>
                            </div>
                        </aside>

                        <div className="relative lg:col-span-3">
                            <div className="auth-panel-accent lg:hidden" />
                            <div className="border-b border-slate-100 px-6 py-6 sm:px-8 lg:hidden">
                                <Link href={route('home', { locale: app.locale })} className="flex items-center gap-4">
                                    <ApplicationLogo className="h-12 w-12" />
                                    <div>
                                        <p className="text-xs font-semibold uppercase tracking-[0.2em] text-brand-700">{headerText}</p>
                                        <p className="text-base font-bold text-slate-900">{app.name[app.locale]}</p>
                                    </div>
                                </Link>
                            </div>

                            <div className="px-6 py-8 sm:px-8 sm:py-10">{children}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
