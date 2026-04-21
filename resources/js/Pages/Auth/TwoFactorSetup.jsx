import InputError from '@/Components/InputError';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import axios from 'axios';
import { Head, router, usePage } from '@inertiajs/react';
import { useMemo, useState } from 'react';

export default function TwoFactorSetup({ status, error, auth }) {
    const { app } = usePage().props;
    const isArabic = app.locale === 'ar';
    const text = isArabic
        ? {
              title: 'تفعيل المصادقة الثنائية',
              subtitle: 'يجب تفعيل المصادقة الثنائية للمتابعة واستخدام الموقع.',
              setupStart: 'اضغط الزر أدناه لبدء الإعداد. سنعرض رمز QR لربط تطبيق المصادقة.',
              enableButton: 'تفعيل 2FA',
              setupKey: 'مفتاح الإعداد:',
              recoveryCodes: 'رموز الاسترداد',
              authCodeLabel: 'رمز المصادقة',
              authCodePlaceholder: 'أدخل الرمز المكون من 6 أرقام',
              confirmButton: 'تأكيد والمتابعة',
              enabledMessage:
                  'تم تفعيل المصادقة الثنائية. امسح رمز QR ثم أدخل الرمز من تطبيق المصادقة.',
              enableFailed: 'تعذر تفعيل المصادقة الثنائية. يرجى المحاولة مرة أخرى.',
              codeRequired: 'يرجى إدخال الرمز من تطبيق المصادقة.',
              codeInvalid: 'الرمز غير صحيح. يرجى المحاولة مرة أخرى.',
          }
        : {
              title: 'Enable Two-Factor Authentication',
              subtitle: 'You must enable two-factor authentication to continue using the website.',
              setupStart: 'Click the button below to start setup. We will show you a QR code to pair your authenticator app.',
              enableButton: 'Enable 2FA',
              setupKey: 'Setup key:',
              recoveryCodes: 'Recovery codes',
              authCodeLabel: 'Authentication code',
              authCodePlaceholder: 'Enter 6-digit code',
              confirmButton: 'Confirm and Continue',
              enabledMessage:
                  'Two-factor authentication is enabled. Scan the QR code, then enter the code from your app.',
              enableFailed: 'Could not enable two-factor authentication. Please try again.',
              codeRequired: 'Please enter the code from your authenticator app.',
              codeInvalid: 'The code is invalid. Please try again.',
          };

    const [code, setCode] = useState('');
    const [qr, setQr] = useState('');
    const [secret, setSecret] = useState('');
    const [recoveryCodes, setRecoveryCodes] = useState([]);
    const [serverError, setServerError] = useState('');
    const [successMessage, setSuccessMessage] = useState('');
    const [loading, setLoading] = useState(false);

    const isEnabled = useMemo(() => {
        return Boolean(auth?.user?.two_factor_enabled) || qr !== '' || secret !== '';
    }, [auth?.user?.two_factor_enabled, qr, secret]);

    const loadTwoFactorData = async () => {
        const [qrResponse, secretResponse, recoveryResponse] = await Promise.all([
            axios.get(route('two-factor.qr-code')),
            axios.get(route('two-factor.secret-key')),
            axios.get(route('two-factor.recovery-codes')),
        ]);

        setQr(qrResponse.data.svg || '');
        setSecret(secretResponse.data.secretKey || '');
        setRecoveryCodes(Array.isArray(recoveryResponse.data) ? recoveryResponse.data : []);
    };

    const enableTwoFactor = async () => {
        setLoading(true);
        setServerError('');
        setSuccessMessage('');

        try {
            await axios.post(route('two-factor.enable'));
            await loadTwoFactorData();
            setSuccessMessage(text.enabledMessage);
        } catch (requestError) {
            setServerError(requestError.response?.data?.message || text.enableFailed);
        } finally {
            setLoading(false);
        }
    };

    const confirmTwoFactor = async (event) => {
        event.preventDefault();

        if (!code.trim()) {
            setServerError(text.codeRequired);
            return;
        }

        setLoading(true);
        setServerError('');
        setSuccessMessage('');

        try {
            await axios.post(route('two-factor.confirm'), { code });
            router.visit(route('dashboard'));
        } catch (requestError) {
            setServerError(requestError.response?.data?.message || text.codeInvalid);
        } finally {
            setLoading(false);
        }
    };

    return (
        <GuestLayout>
            <Head title={text.title} />

            <div className="space-y-6">
                <header className="space-y-2 text-center">
                    <h1 className="text-2xl font-bold text-slate-900">{text.title}</h1>
                    <p className="text-sm text-slate-600">{text.subtitle}</p>
                </header>

                {status ? <p className="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{status}</p> : null}
                {error ? <p className="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">{error}</p> : null}
                {successMessage ? <p className="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{successMessage}</p> : null}
                {serverError ? <InputError message={serverError} className="mt-0" /> : null}

                {!isEnabled ? (
                    <div className="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                        <p className="mb-4 text-sm text-slate-600">{text.setupStart}</p>

                        <PrimaryButton type="button" onClick={enableTwoFactor} disabled={loading}>
                            {text.enableButton}
                        </PrimaryButton>
                    </div>
                ) : (
                    <form onSubmit={confirmTwoFactor} className="space-y-4 rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                        {qr ? (
                            <div className="rounded-xl border border-slate-200 bg-white p-4" dangerouslySetInnerHTML={{ __html: qr }} />
                        ) : null}

                        {secret ? (
                            <p className="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs text-slate-600">
                                {text.setupKey} <span className="font-semibold text-slate-900">{secret}</span>
                            </p>
                        ) : null}

                        {recoveryCodes.length > 0 ? (
                            <div className="rounded-xl border border-slate-200 bg-white px-3 py-3 text-xs text-slate-600">
                                <p className="mb-2 font-semibold text-slate-900">{text.recoveryCodes}</p>
                                <ul className="space-y-1">
                                    {recoveryCodes.map((recoveryCode) => (
                                        <li key={recoveryCode}>{recoveryCode}</li>
                                    ))}
                                </ul>
                            </div>
                        ) : null}

                        <div>
                            <label htmlFor="code" className="mb-1 block text-sm font-medium text-slate-700">
                                {text.authCodeLabel}
                            </label>
                            <TextInput
                                id="code"
                                type="text"
                                inputMode="numeric"
                                value={code}
                                className="w-full"
                                autoFocus={true}
                                onChange={(event) => setCode(event.target.value)}
                                placeholder={text.authCodePlaceholder}
                            />
                        </div>

                        <PrimaryButton disabled={loading}>{text.confirmButton}</PrimaryButton>
                    </form>
                )}
            </div>
        </GuestLayout>
    );
}
