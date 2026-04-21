import { Link, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { tr } from '../../../lib/adminI18n';

export default function MessageShow({ item }) {
    const { app } = usePage().props;
    const locale = app.locale;

    return (
        <AdminLayout title={tr(locale, 'تفاصيل الرسالة', 'Message details')}>
            <div className="surface p-6 text-slate-900">
                <div className="flex items-center justify-between">
                    <h1 className="text-2xl font-bold">{tr(locale, 'تفاصيل الرسالة', 'Message details')}</h1>
                    <div className="flex items-center gap-3">
                        <Link href={route('admin.messages.print', { contactMessage: item.id })} className="btn-primary">
                            {tr(locale, 'طباعة', 'Print')}
                        </Link>
                        <Link href={route('admin.messages.index')} className="btn-secondary">
                            {tr(locale, 'رجوع', 'Back')}
                        </Link>
                    </div>
                </div>

                <dl className="mt-6 grid gap-4 md:grid-cols-2">
                    <div>
                        <dt className="text-xs uppercase tracking-[0.2em] text-slate-500">{tr(locale, 'الاسم', 'Name')}</dt>
                        <dd className="mt-1 text-sm font-semibold">{item.name}</dd>
                    </div>
                    <div>
                        <dt className="text-xs uppercase tracking-[0.2em] text-slate-500">{tr(locale, 'البريد الإلكتروني', 'Email')}</dt>
                        <dd className="mt-1 text-sm font-semibold">{item.email}</dd>
                    </div>
                    <div>
                        <dt className="text-xs uppercase tracking-[0.2em] text-slate-500">{tr(locale, 'الهاتف', 'Phone')}</dt>
                        <dd className="mt-1 text-sm font-semibold">{item.phone || '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-xs uppercase tracking-[0.2em] text-slate-500">{tr(locale, 'الموضوع', 'Subject')}</dt>
                        <dd className="mt-1 text-sm font-semibold">{item.subject || '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-xs uppercase tracking-[0.2em] text-slate-500">Locale</dt>
                        <dd className="mt-1 text-sm font-semibold">{item.locale || '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-xs uppercase tracking-[0.2em] text-slate-500">{tr(locale, 'تاريخ الاستلام', 'Received')}</dt>
                        <dd className="mt-1 text-sm font-semibold">{item.created_at}</dd>
                    </div>
                    <div>
                        <dt className="text-xs uppercase tracking-[0.2em] text-slate-500">IP</dt>
                        <dd className="mt-1 text-sm font-semibold">{item.ip_address || '-'}</dd>
                    </div>
                    <div>
                        <dt className="text-xs uppercase tracking-[0.2em] text-slate-500">User Agent</dt>
                        <dd className="mt-1 break-all text-sm font-semibold">{item.user_agent || '-'}</dd>
                    </div>
                </dl>

                <div className="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p className="text-xs uppercase tracking-[0.2em] text-slate-500">{tr(locale, 'نص الرسالة', 'Message')}</p>
                    <p className="mt-3 whitespace-pre-wrap text-sm leading-7">{item.message}</p>
                </div>
            </div>
        </AdminLayout>
    );
}