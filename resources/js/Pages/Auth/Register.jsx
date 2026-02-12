import { Head, useForm, Link } from '@inertiajs/react';

export default function Register() {
    const { data, setData, post, processing, errors } = useForm({
        name: '', email: '', password: '', password_confirmation: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/register');
    };

    return (
        <>
            <Head title="Register" />
            <div className="min-h-screen bg-[#0f172a] flex items-center justify-center p-4">
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute top-1/4 -left-20 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl" />
                    <div className="absolute bottom-1/4 -right-20 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl" />
                </div>

                <div className="relative w-full max-w-md">
                    <div className="text-center mb-8">
                        <div className="inline-flex w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 items-center justify-center mb-4 glow">
                            <svg className="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h1 className="text-3xl font-bold gradient-text">Create Account</h1>
                        <p className="text-slate-400 mt-2">Join CRM Pro today</p>
                    </div>

                    <div className="glass-card p-8">
                        <form onSubmit={handleSubmit} className="space-y-4">
                            {[
                                { label: 'Name', field: 'name', type: 'text', placeholder: 'Your full name' },
                                { label: 'Email', field: 'email', type: 'email', placeholder: 'you@company.com' },
                                { label: 'Password', field: 'password', type: 'password', placeholder: '••••••••' },
                                { label: 'Confirm Password', field: 'password_confirmation', type: 'password', placeholder: '••••••••' },
                            ].map(({ label, field, type, placeholder }) => (
                                <div key={field}>
                                    <label className="block text-sm font-medium text-slate-300 mb-2">{label}</label>
                                    <input
                                        type={type}
                                        value={data[field]}
                                        onChange={e => setData(field, e.target.value)}
                                        className="w-full px-4 py-3 bg-slate-800/50 border border-slate-700/50 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition-all"
                                        placeholder={placeholder}
                                        required
                                    />
                                    {errors[field] && <p className="text-red-400 text-xs mt-1">{errors[field]}</p>}
                                </div>
                            ))}
                            <button
                                type="submit"
                                disabled={processing}
                                className="w-full py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all transform hover:scale-[1.02] disabled:opacity-50 shadow-lg shadow-indigo-500/25"
                            >
                                {processing ? 'Creating...' : 'Create Account'}
                            </button>
                        </form>
                        <div className="mt-6 pt-6 border-t border-slate-700/50 text-center">
                            <p className="text-sm text-slate-400">
                                Already have an account?{' '}
                                <Link href="/login" className="text-indigo-400 hover:text-indigo-300 font-medium">Sign in</Link>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
