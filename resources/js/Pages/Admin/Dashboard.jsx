import { Link, usePage } from '@inertiajs/react';
import AdminLayout from '../../Layouts/AdminLayout';
import { tr } from '../../lib/adminI18n';

export default function Dashboard({ stats, recentMessages }) {
    const { app, auth } = usePage().props;
    const locale = app.locale;
    const can = auth?.can || {};

    const cards = [];

    if (can.managePosts) {
        cards.push([tr(locale, 'الأخبار', 'Posts'), stats.posts, 'admin.posts.index']);
    }

    if (can.manageWebsite) {
        cards.push([tr(locale, 'القوانين', 'Laws'), stats.laws, 'admin.laws.index']);
        cards.push([tr(locale, 'المعرض', 'Gallery'), stats.gallery, 'admin.gallery.index']);
        cards.push([tr(locale, 'المجلات', 'Magazines'), stats.magazines, 'admin.magazines.index']);
        cards.push([tr(locale, 'الخدمات', 'Services'), stats.services, 'admin.services.index']);
    }

    if (can.viewMessages) {
        cards.push([tr(locale, 'الرسائل', 'Messages'), stats.messages, 'admin.messages.index']);
    }

    return (
        <AdminLayout title={tr(locale, 'لوحة التحكم', 'Dashboard')}>
            <div className="grid gap-6">
                <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    {cards.map(([label, value, routeName]) => (
                        <Link key={label} href={route(routeName)} className="surface p-6 text-slate-900">
                            <p className="text-sm uppercase tracking-[0.24em] text-slate-500">{label}</p>
                            <p className="mt-4 text-4xl font-black">{value}</p>
                        </Link>
                    ))}
                </div>
                <div className="surface p-6 text-slate-900">
                    <div className="flex items-center justify-between gap-4">
                        <h2 className="text-2xl font-bold">{tr(locale, 'أحدث رسائل التواصل خلال 7 أيام', 'Recent contact messages (last 7 days)')}</h2>
                        {can.viewMessages ? (
                            <Link href={route('admin.messages.index')} className="text-sm font-semibold text-emerald-700">
                                {tr(locale, 'عرض جميع الرسائل', 'View all messages')}
                            </Link>
                        ) : null}
                    </div>
                    <div className="mt-6 overflow-x-auto">
                        <table className="min-w-full text-left text-sm">
                            <thead>
                                <tr className="border-b border-slate-200 text-slate-500">
                                    <th className="py-3">{tr(locale, 'الاسم', 'Name')}</th>
                                    <th className="py-3">{tr(locale, 'البريد الإلكتروني', 'Email')}</th>
                                    <th className="py-3">{tr(locale, 'الموضوع', 'Subject')}</th>
                                    <th className="py-3">{tr(locale, 'تاريخ الاستلام', 'Received')}</th>
                                </tr>
                            </thead>
                            <tbody>
                                {recentMessages.map((message) => (
                                    <tr key={message.id} className="border-b border-slate-100">
                                        <td className="py-3">{message.name}</td>
                                        <td className="py-3">{message.email}</td>
                                        <td className="py-3">{message.subject}</td>
                                        <td className="py-3">{message.created_at}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
