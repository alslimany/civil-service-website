export default function SectionHeading({ eyebrow, title, description, align = 'start' }) {
    const alignment = align === 'center' ? 'text-center mx-auto' : '';

    return (
        <div className={`mb-8 max-w-3xl ${alignment}`}>
            {eyebrow ? <div className="eyebrow">{eyebrow}</div> : null}
            <h2 className="mt-4 text-3xl font-bold sm:text-4xl">{title}</h2>
            {description ? <p className="mt-3 text-base leading-8 text-slate-600">{description}</p> : null}
        </div>
    );
}
