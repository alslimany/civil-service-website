import ApplicationLogo from '@/Components/ApplicationLogo';
import { Head, Link, usePage } from '@inertiajs/react';
import { useEffect } from 'react';

export default function GuestLayout({ children }) {
    const { app } = usePage().props;
    const isArabic = app.locale === 'ar';
    const headerText = isArabic ? 'البوابة الرسمية' : 'Official Portal';
    const pageTitle = isArabic ? 'المصادقة' : 'Authentication';

    useEffect(() => {
        document.documentElement.lang = app.locale;
        document.documentElement.dir = app.direction;
    }, [app.direction, app.locale]);

    return (
        <div className="flex min-h-screen items-center justify-center bg-[color:var(--brand-900)] px-4 py-8">
            <Head title={pageTitle} />
            <div className="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(212,181,117,0.18),transparent_26%),linear-gradient(135deg,rgba(23,51,39,1),rgba(33,73,54,0.96))]" />
            <div className="relative w-full max-w-md">
                <Link href={route('home', { locale: app.locale })} className="mb-6 flex items-center justify-center gap-4 text-white">
                    <ApplicationLogo className="h-16 w-16 rounded-full bg-white/10 p-1" />
                    <div>
                        <p className="text-xs uppercase tracking-[0.24em] text-amber-200">{headerText}</p>
                        <p className="text-lg font-bold">{app.name[app.locale]}</p>
                    </div>
                </Link>

                <div className="overflow-hidden rounded-[2rem] border border-white/15 bg-white px-6 py-8 shadow-2xl shadow-slate-950/30 sm:px-8">
                    {children}
                </div>
            </div>
        </div>
    );
}
