import { router, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import AdminLayout from '../../../Layouts/AdminLayout';
import Pagination from '../../../Components/Pagination';
import { tr } from '../../../lib/adminI18n';

export default function ActivityIndex({ items, filters }) {
    const { app } = usePage().props;
    const locale = app.locale;
    const [search, setSearch] = useState(filters?.search || '');
    const [logName, setLogName] = useState(filters?.log || '');
    const [event, setEvent] = useState(filters?.event || '');

    useEffect(() => {
        const timer = setTimeout(() => {
            router.get(
                route('admin.activity.index'),
                { search, log: logName, event },
                { preserveState: true, preserveScroll: true, replace: true },
            );
        }, 300);

        return () => clearTimeout(timer);
    }, [search, logName, event]);

    return (
        <AdminLayout title={tr(locale, 'سجل النشاط', 'Activity log')}>
            <div className="surface p-6 text-slate-900">
                <div className="flex flex-col gap-3 lg:flex-row">
                    <input
                        value={search}
                        onChange={(event) => setSearch(event.target.value)}
                        className="input mt-0 w-full"
                        placeholder={tr(locale, 'ابحث في الوصف أو التفاصيل', 'Search description or details')}
                    />
                    <input
                        value={logName}
                        onChange={(event) => setLogName(event.target.value)}
                        className="input mt-0 w-full lg:w-64"
                        placeholder={tr(locale, 'نوع السجل', 'Log name')}
                    />
                    <input
                        value={event}
                        onChange={(event) => setEvent(event.target.value)}
                        className="input mt-0 w-full lg:w-64"
                        placeholder={tr(locale, 'نوع الحدث', 'Event')}
                    />
                </div>

                <div className="mt-6 overflow-x-auto">
                    <table className="min-w-full text-left text-sm">
                        <thead>
                            <tr className="border-b border-slate-200 text-slate-500">
                                <th className="py-3">{tr(locale, 'الوصف', 'Description')}</th>
                                <th className="py-3">{tr(locale, 'المستخدم', 'User')}</th>
                                <th className="py-3">{tr(locale, 'السجل', 'Log')}</th>
                                <th className="py-3">{tr(locale, 'الحدث', 'Event')}</th>
                                <th className="py-3">{tr(locale, 'المرجع', 'Subject')}</th>
                                <th className="py-3">{tr(locale, 'الوقت', 'Time')}</th>
                            </tr>
                        </thead>
                        <tbody>
                            {items.data.map((item) => (
                                <tr key={item.id} className="border-b border-slate-100 align-top">
                                    <td className="py-3">
                                        <p className="font-semibold">{item.description}</p>
                                        <pre className="mt-2 max-w-xl overflow-auto rounded-lg bg-slate-50 p-2 text-xs text-slate-600">
                                            {JSON.stringify(item.properties, null, 2)}
                                        </pre>
                                    </td>
                                    <td className="py-3">{item.causer_name || item.causer_email || '-'}</td>
                                    <td className="py-3">{item.log_name || '-'}</td>
                                    <td className="py-3">{item.event || '-'}</td>
                                    <td className="py-3">{item.subject_type ? `${item.subject_type}#${item.subject_id || '-'}` : '-'}</td>
                                    <td className="py-3">{item.created_at || '-'}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <Pagination meta={items} />
            </div>
        </AdminLayout>
    );
}