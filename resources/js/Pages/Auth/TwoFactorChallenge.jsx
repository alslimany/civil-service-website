import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, useForm, usePage } from '@inertiajs/react';
import { useState } from 'react';

export default function TwoFactorChallenge({ status }) {
    const { app } = usePage().props;
    const isArabic = app.locale === 'ar';
    const text = isArabic
        ? {
              title: 'التحقق بخطوتين',
              codeDescription:
                  'يرجى تأكيد الوصول إلى حسابك عبر إدخال رمز المصادقة من تطبيق المصادقة.',
              recoveryDescription:
                  'يرجى تأكيد الوصول إلى حسابك عبر إدخال أحد رموز الاسترداد الاحتياطية.',
              recoveryCodeLabel: 'رمز الاسترداد',
              authCodeLabel: 'رمز المصادقة',
              useAuthCode: 'استخدام رمز المصادقة',
              useRecoveryCode: 'استخدام رمز استرداد',
              submit: 'تسجيل الدخول',
          }
        : {
              title: 'Two-factor challenge',
              codeDescription:
                  'Please confirm access to your account by entering the authentication code from your authenticator app.',
              recoveryDescription:
                  'Please confirm access to your account by entering one of your emergency recovery codes.',
              recoveryCodeLabel: 'Recovery Code',
              authCodeLabel: 'Code',
              useAuthCode: 'Use an authentication code',
              useRecoveryCode: 'Use a recovery code',
              submit: 'Log in',
          };

    const [usingRecoveryCode, setUsingRecoveryCode] = useState(false);

    const { data, setData, post, processing, errors, reset } = useForm({
        code: '',
        recovery_code: '',
    });

    const submit = (event) => {
        event.preventDefault();

        post(route('two-factor.login.store'), {
            onFinish: () => reset('code', 'recovery_code'),
        });
    };

    return (
        <GuestLayout>
            <Head title={text.title} />

            {status ? <div className="mb-4 text-sm font-medium text-green-600">{status}</div> : null}

            <div className="mb-4 text-sm text-gray-600 dark:text-gray-400">
                {usingRecoveryCode
                    ? text.recoveryDescription
                    : text.codeDescription}
            </div>

            <form onSubmit={submit}>
                {usingRecoveryCode ? (
                    <div>
                        <InputLabel htmlFor="recovery_code" value={text.recoveryCodeLabel} />
                        <TextInput
                            id="recovery_code"
                            type="text"
                            name="recovery_code"
                            value={data.recovery_code}
                            className="mt-1 block w-full"
                            onChange={(event) => setData('recovery_code', event.target.value)}
                        />
                        <InputError message={errors.recovery_code} className="mt-2" />
                    </div>
                ) : (
                    <div>
                        <InputLabel htmlFor="code" value={text.authCodeLabel} />
                        <TextInput
                            id="code"
                            type="text"
                            inputMode="numeric"
                            name="code"
                            value={data.code}
                            className="mt-1 block w-full"
                            autoFocus={true}
                            onChange={(event) => setData('code', event.target.value)}
                        />
                        <InputError message={errors.code} className="mt-2" />
                    </div>
                )}

                <div className="mt-4 flex items-center justify-between gap-4">
                    <button
                        type="button"
                        className="text-sm text-gray-600 underline dark:text-gray-400"
                        onClick={() => setUsingRecoveryCode((value) => !value)}
                    >
                        {usingRecoveryCode ? text.useAuthCode : text.useRecoveryCode}
                    </button>

                    <PrimaryButton disabled={processing}>{text.submit}</PrimaryButton>
                </div>
            </form>
        </GuestLayout>
    );
}