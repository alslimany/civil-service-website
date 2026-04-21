import { usePage } from '@inertiajs/react';

export default function FlashMessage() {
    const { flash } = usePage().props;

    if (!flash?.success && !flash?.error) {
        return null;
    }

    const tone = flash.success
        ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
        : 'border-rose-200 bg-rose-50 text-rose-800';

    return (
        <div className={`mb-6 rounded-2xl border px-4 py-3 text-sm ${tone}`}>
            {flash.success || flash.error}
        </div>
    );
}
