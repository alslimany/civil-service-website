export default function Checkbox({ className = '', ...props }) {
    return (
        <input
            {...props}
            type="checkbox"
            className={
                'rounded border-slate-300 bg-white text-brand-900 shadow-sm focus:ring-accent focus:ring-offset-0 ' +
                className
            }
        />
    );
}
