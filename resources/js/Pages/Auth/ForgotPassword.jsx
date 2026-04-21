import InputError from '@/Components/InputError';
import PrimaryButton from '@/Components/PrimaryButton';
import TextInput from '@/Components/TextInput';
import GuestLayout from '@/Layouts/GuestLayout';
import { Head, useForm, usePage } from '@inertiajs/react';

export default function ForgotPassword({ status }) {
    const { app } = usePage().props;
    const isArabic = app.locale === 'ar';
    const text = isArabic
        ? {
              title: 'إعادة تعيين كلمة المرور',
              description:
                  'هل نسيت كلمة المرور؟ لا مشكلة. أدخل بريدك الإلكتروني وسنرسل لك رابطًا لإعادة تعيين كلمة المرور.',
              submit: 'إرسال رابط إعادة التعيين',
          }
        : {
              title: 'Forgot Password',
              description:
                  'Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.',
              submit: 'Email Password Reset Link',
          };

    const { data, setData, post, processing, errors } = useForm({
        email: '',
    });

    const submit = (e) => {
        e.preventDefault();

        post(route('password.email'));
    };

    return (
        <GuestLayout>
            <Head title={text.title} />

            <div className="mb-4 text-sm text-gray-600 dark:text-gray-400">
                {text.description}
            </div>

            {status && (
                <div className="mb-4 text-sm font-medium text-green-600 dark:text-green-400">
                    {status}
                </div>
            )}

            <form onSubmit={submit}>
                <TextInput
                    id="email"
                    type="email"
                    name="email"
                    value={data.email}
                    className="mt-1 block w-full"
                    isFocused={true}
                    onChange={(e) => setData('email', e.target.value)}
                />

                <InputError message={errors.email} className="mt-2" />

                <div className="mt-4 flex items-center justify-end">
                    <PrimaryButton className="ms-4" disabled={processing}>
                        {text.submit}
                    </PrimaryButton>
                </div>
            </form>
        </GuestLayout>
    );
}
