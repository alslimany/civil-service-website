import { Link, usePage } from '@inertiajs/react';
import { getAlternateLocale, localePath } from '../lib/site';

export default function LanguageSwitcher() {
    const page = usePage();
    const locale = page.props.app.locale;
    const targetLocale = getAlternateLocale(locale);
    const currentUrl = new URL(page.props.ziggy.location);
    const targetUrl = localePath(`${currentUrl.pathname}${currentUrl.search}`, targetLocale);

    return (
        <Link
            href={targetUrl}
            className="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold text-white backdrop-blur hover:bg-white/20"
        >
            {targetLocale === 'ar' ? 'العربية' : 'English'}
        </Link>
    );
}
