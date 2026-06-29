import Checkbox from '@/Components/Checkbox';
import InputError from '@/Components/InputError';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, Link, useForm, usePage } from '@inertiajs/react';

export default function Login({ status, canResetPassword }) {
    const { app } = usePage().props;
    const isArabic = app.locale === 'ar';
    const text = isArabic
        ? {
              title: 'تسجيل الدخول',
              subtitle: 'أدخل بيانات حسابك للوصول إلى لوحة التحكم.',
              email: 'البريد الإلكتروني',
              password: 'كلمة المرور',
              rememberMe: 'تذكرني',
              forgotPassword: 'هل نسيت كلمة المرور؟',
              submit: 'تسجيل الدخول',
              backHome: 'العودة إلى الموقع',
          }
        : {
              title: 'Log in',
              subtitle: 'Enter your account credentials to access the admin dashboard.',
              email: 'Email',
              password: 'Password',
              rememberMe: 'Remember me',
              forgotPassword: 'Forgot your password?',
              submit: 'Log in',
              backHome: 'Back to website',
          };

    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const submit = (e) => {
        e.preventDefault();

        post(route('login'), {
            onFinish: () => reset('password'),
        });
    };

    return (
        <GuestLayout>
            <Head title={text.title} />

            <div className="mb-8">
                <h1 className="text-2xl font-bold text-slate-950 sm:text-3xl">{text.title}</h1>
                <p className="mt-2 text-sm leading-7 text-slate-600">{text.subtitle}</p>
            </div>

            {status ? (
                <div className="mb-6 rounded-2xl border border-accent-200 bg-accent-100 px-4 py-3 text-sm font-medium text-brand-900">
                    {status}
                </div>
            ) : null}

            <form onSubmit={submit} className="space-y-5">
                <div>
                    <label htmlFor="email" className="label">
                        {text.email}
                    </label>
                    <TextInput
                        id="email"
                        type="email"
                        name="email"
                        value={data.email}
                        className="mt-2"
                        autoComplete="username"
                        isFocused={true}
                        onChange={(e) => setData('email', e.target.value)}
                    />
                    <InputError message={errors.email} className="mt-2" />
                </div>

                <div>
                    <label htmlFor="password" className="label">
                        {text.password}
                    </label>
                    <TextInput
                        id="password"
                        type="password"
                        name="password"
                        value={data.password}
                        className="mt-2"
                        autoComplete="current-password"
                        onChange={(e) => setData('password', e.target.value)}
                    />
                    <InputError message={errors.password} className="mt-2" />
                </div>

                <div className="flex flex-wrap items-center justify-between gap-4 pt-1">
                    <label className="flex items-center gap-2">
                        <Checkbox
                            name="remember"
                            checked={data.remember}
                            onChange={(e) => setData('remember', e.target.checked)}
                        />
                        <span className="text-sm text-slate-600">{text.rememberMe}</span>
                    </label>

                    {canResetPassword ? (
                        <Link href={route('password.request')} className="text-sm font-semibold text-brand-700 hover:text-brand-900">
                            {text.forgotPassword}
                        </Link>
                    ) : null}
                </div>

                <div className="flex flex-col gap-4 pt-2">
                    <button type="submit" disabled={processing} className="btn-primary w-full disabled:opacity-60">
                        {text.submit}
                    </button>

                    <Link
                        href={route('home', { locale: app.locale })}
                        className="inline-flex items-center justify-center text-sm font-semibold text-slate-500 hover:text-brand-900"
                    >
                        {text.backHome}
                    </Link>
                </div>
            </form>
        </GuestLayout>
    );
}
