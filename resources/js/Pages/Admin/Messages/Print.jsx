import { Head } from '@inertiajs/react';
import { useEffect } from 'react';

export default function MessagePrint({ item }) {
    useEffect(() => {
        window.print();
    }, []);

    return (
        <div className="mx-auto max-w-3xl bg-white p-8 text-slate-900">
            <Head title={`Message #${item.id}`} />

            <h1 className="text-2xl font-black">Contact Message</h1>
            <p className="mt-1 text-sm text-slate-500">Message #{item.id}</p>

            <div className="mt-6 grid gap-3 text-sm md:grid-cols-2">
                <p><strong>Name:</strong> {item.name}</p>
                <p><strong>Email:</strong> {item.email}</p>
                <p><strong>Phone:</strong> {item.phone || '-'}</p>
                <p><strong>Subject:</strong> {item.subject || '-'}</p>
                <p><strong>Locale:</strong> {item.locale || '-'}</p>
                <p><strong>Received:</strong> {item.created_at}</p>
                <p><strong>IP:</strong> {item.ip_address || '-'}</p>
            </div>

            <div className="mt-6 rounded-xl border border-slate-200 p-4">
                <h2 className="text-lg font-bold">Message</h2>
                <p className="mt-3 whitespace-pre-wrap text-sm leading-7">{item.message}</p>
            </div>
        </div>
    );
}