import { Link } from '@inertiajs/react';
import { pagination } from '../lib/site';

export default function Pagination({ meta }) {
    const links = pagination(meta);

    if (links.length <= 3) {
        return null;
    }

    return (
        <nav className="mt-8 flex flex-wrap gap-2" aria-label="Pagination">
            {links.map((link) =>
                link.url ? (
                    <Link
                        key={`${link.label}-${link.url}`}
                        href={link.url}
                        className={`rounded-full px-4 py-2 text-sm ${
                            link.active
                                ? 'bg-[color:var(--brand-800)] text-white'
                                : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50'
                        }`}
                        dangerouslySetInnerHTML={{ __html: link.label }}
                    />
                ) : (
                    <span
                        key={`${link.label}-disabled`}
                        className="rounded-full border border-slate-200 bg-slate-100 px-4 py-2 text-sm text-slate-400"
                        dangerouslySetInnerHTML={{ __html: link.label }}
                    />
                ),
            )}
        </nav>
    );
}
