export default function Lightbox({ item, onClose }) {
    if (!item) {
        return null;
    }

    return (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 p-4" role="dialog" aria-modal="true">
            <button
                type="button"
                className="absolute right-6 top-6 rounded-full border border-white/20 bg-white/10 px-3 py-2 text-sm font-semibold text-white"
                onClick={onClose}
            >
                Close
            </button>
            <div className="max-w-5xl overflow-hidden rounded-3xl bg-white">
                <img src={item.image_url} alt={item.title || item.caption || 'Gallery item'} className="max-h-[75vh] w-full object-cover" />
                <div className="p-6">
                    <h3 className="text-xl font-bold">{item.title}</h3>
                    {item.caption ? <p className="mt-2 text-slate-600">{item.caption}</p> : null}
                </div>
            </div>
        </div>
    );
}
