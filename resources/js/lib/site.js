export const isRtl = (locale) => locale === 'ar';

export const getAlternateLocale = (locale) => (locale === 'ar' ? 'en' : 'ar');

export const localePath = (pathname, locale) => {
    const segments = pathname.split('/').filter(Boolean);

    if (segments[0] === 'ar' || segments[0] === 'en') {
        segments[0] = locale;
        return `/${segments.join('/')}`;
    }

    return `${pathname}${pathname.includes('?') ? '&' : '?'}lang=${locale}`;
};

export const formatDate = (value, locale = 'en') => {
    if (!value) {
        return '';
    }

    return new Intl.DateTimeFormat(locale === 'ar' ? 'ar-LY' : 'en-GB', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    }).format(new Date(value));
};

export const pagination = (meta = {}) => {
    if (!meta.links) {
        return [];
    }

    return meta.links.map((link) => ({
        label: link.label.replace('&laquo;', '«').replace('&raquo;', '»'),
        url: link.url,
        active: link.active,
    }));
};
