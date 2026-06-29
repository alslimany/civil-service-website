export default function ApplicationLogo({ variant = 'icon', ...props }) {
    const src = variant === 'logo' ? '/img/logo.svg' : '/img/icon.svg';
    const alt = 'Ministry of Civil Service';

    return <img {...props} src={src} alt={alt} />;
}
