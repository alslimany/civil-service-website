import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import axios from 'axios';
import { Head, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import DeleteUserForm from './Partials/DeleteUserForm';
import UpdatePasswordForm from './Partials/UpdatePasswordForm';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm';

export default function Edit({ mustVerifyEmail, status }) {
    const { auth } = usePage().props;
    const [code, setCode] = useState('');
    const [qr, setQr] = useState('');
    const [secret, setSecret] = useState('');
    const [recoveryCodes, setRecoveryCodes] = useState([]);
    const [message, setMessage] = useState('');
    const [loading, setLoading] = useState(false);

    const user = auth?.user;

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
        setMessage('');
        try {
            await axios.post(route('two-factor.enable'));
            await loadTwoFactorData();
            setMessage('Two-factor authentication is enabled. Confirm with code from authenticator app.');
        } finally {
            setLoading(false);
        }
    };

    const confirmTwoFactor = async () => {
        if (!code.trim()) {
            return;
        }

        setLoading(true);
        setMessage('');
        try {
            await axios.post(route('two-factor.confirm'), { code });
            await loadTwoFactorData();
            setCode('');
            setMessage('Two-factor authentication confirmed.');
        } finally {
            setLoading(false);
        }
    };

    const regenerateRecoveryCodes = async () => {
        setLoading(true);
        try {
            await axios.post(route('two-factor.regenerate-recovery-codes'));
            const recoveryResponse = await axios.get(route('two-factor.recovery-codes'));
            setRecoveryCodes(Array.isArray(recoveryResponse.data) ? recoveryResponse.data : []);
        } finally {
            setLoading(false);
        }
    };

    const disableTwoFactor = async () => {
        setLoading(true);
        setMessage('');
        try {
            await axios.delete(route('two-factor.disable'));
            setQr('');
            setSecret('');
            setRecoveryCodes([]);
            setMessage('Two-factor authentication disabled.');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        if (user?.two_factor_enabled) {
            loadTwoFactorData();
        }
    }, [user?.two_factor_enabled]);

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Profile
                </h2>
            }
        >
            <Head title="Profile" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                    <div className="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                        <UpdateProfileInformationForm
                            mustVerifyEmail={mustVerifyEmail}
                            status={status}
                            className="max-w-xl"
                        />
                    </div>

                    <div className="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                        <UpdatePasswordForm className="max-w-xl" />
                    </div>

                    <div className="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                        <section className="max-w-xl space-y-4">
                            <header>
                                <h2 className="text-lg font-medium text-gray-900 dark:text-gray-100">Two-Factor Authentication</h2>
                                <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    Configure two-factor authentication to secure your account. Access to admin requires a configured 2FA setup.
                                </p>
                            </header>

                            {message ? <p className="text-sm font-medium text-green-600">{message}</p> : null}

                            {!user?.two_factor_enabled ? (
                                <button type="button" onClick={enableTwoFactor} disabled={loading} className="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white">
                                    Enable 2FA
                                </button>
                            ) : (
                                <div className="space-y-4">
                                    {qr ? <div className="rounded-lg border border-gray-200 p-3" dangerouslySetInnerHTML={{ __html: qr }} /> : null}
                                    {secret ? <p className="text-sm text-gray-700 dark:text-gray-200">Secret: <strong>{secret}</strong></p> : null}

                                    {!user?.two_factor_confirmed_at ? (
                                        <div className="space-y-2">
                                            <input
                                                type="text"
                                                value={code}
                                                onChange={(event) => setCode(event.target.value)}
                                                className="w-full rounded-md border-gray-300"
                                                placeholder="Enter authenticator code"
                                            />
                                            <button type="button" onClick={confirmTwoFactor} disabled={loading} className="rounded-md bg-gray-800 px-4 py-2 text-sm font-semibold text-white">
                                                Confirm 2FA
                                            </button>
                                        </div>
                                    ) : null}

                                    {recoveryCodes.length > 0 ? (
                                        <div className="rounded-md bg-gray-100 p-3 text-sm dark:bg-gray-900">
                                            <p className="mb-2 font-semibold">Recovery codes:</p>
                                            <ul className="space-y-1">
                                                {recoveryCodes.map((recoveryCode) => (
                                                    <li key={recoveryCode}>{recoveryCode}</li>
                                                ))}
                                            </ul>
                                        </div>
                                    ) : null}

                                    <div className="flex flex-wrap gap-2">
                                        <button type="button" onClick={regenerateRecoveryCodes} disabled={loading} className="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold">
                                            Regenerate recovery codes
                                        </button>
                                        <button type="button" onClick={disableTwoFactor} disabled={loading} className="rounded-md border border-red-300 px-4 py-2 text-sm font-semibold text-red-700">
                                            Disable 2FA
                                        </button>
                                    </div>
                                </div>
                            )}
                        </section>
                    </div>

                    <div className="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                        <DeleteUserForm className="max-w-xl" />
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
