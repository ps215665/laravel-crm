import { Link, usePage, router } from '@inertiajs/react';
import {
    HomeIcon, UsersIcon, BuildingOfficeIcon,
    CurrencyDollarIcon, ClipboardDocumentListIcon,
    UserGroupIcon, ArrowRightOnRectangleIcon,
    Bars3Icon, XMarkIcon, SparklesIcon,
} from '@heroicons/react/24/outline';
import { useState } from 'react';

const navigation = [
    { name: 'Dashboard', href: '/', icon: HomeIcon },
    { name: 'Leads', href: '/leads', icon: SparklesIcon },
    { name: 'Contacts', href: '/contacts', icon: UsersIcon },
    { name: 'Companies', href: '/companies', icon: BuildingOfficeIcon },
    { name: 'Deals', href: '/deals', icon: CurrencyDollarIcon },
    { name: 'Tasks', href: '/tasks', icon: ClipboardDocumentListIcon },
];

export default function Layout({ children, title }) {
    const { auth } = usePage().props;
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const currentPath = window.location.pathname;

    return (
        <div className="min-h-screen bg-[#0f172a]">
            {/* Mobile sidebar overlay */}
            {sidebarOpen && (
                <div className="fixed inset-0 z-40 lg:hidden">
                    <div className="fixed inset-0 bg-black/60" onClick={() => setSidebarOpen(false)} />
                    <div className="fixed inset-y-0 left-0 w-72 bg-[#0f172a] border-r border-slate-700/50 p-6 z-50">
                        <SidebarContent currentPath={currentPath} user={auth?.user} onClose={() => setSidebarOpen(false)} />
                    </div>
                </div>
            )}

            {/* Desktop sidebar */}
            <aside className="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-72 lg:flex-col">
                <div className="flex flex-col flex-grow bg-[#0f172a] border-r border-slate-700/50 p-6 overflow-y-auto">
                    <SidebarContent currentPath={currentPath} user={auth?.user} />
                </div>
            </aside>

            {/* Main content */}
            <div className="lg:pl-72">
                {/* Top bar */}
                <header className="sticky top-0 z-30 bg-[#0f172a]/80 backdrop-blur-xl border-b border-slate-700/50">
                    <div className="flex items-center justify-between h-16 px-6">
                        <div className="flex items-center gap-4">
                            <button onClick={() => setSidebarOpen(true)} className="lg:hidden text-slate-400 hover:text-white">
                                <Bars3Icon className="w-6 h-6" />
                            </button>
                            <h1 className="text-xl font-semibold text-white">{title}</h1>
                        </div>
                        <div className="flex items-center gap-4">
                            <div className="flex items-center gap-3">
                                <div className="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm">
                                    {auth?.user?.name?.charAt(0) || 'U'}
                                </div>
                                <div className="hidden sm:block">
                                    <p className="text-sm font-medium text-white">{auth?.user?.name}</p>
                                    <p className="text-xs text-slate-400">{auth?.user?.roles?.[0] || 'User'}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                {/* Page content */}
                <main className="p-6">
                    {children}
                </main>
            </div>
        </div>
    );
}

function SidebarContent({ currentPath, user, onClose }) {
    return (
        <>
            <div className="flex items-center justify-between mb-10">
                <Link href="/" className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center glow">
                        <SparklesIcon className="w-6 h-6 text-white" />
                    </div>
                    <div>
                        <h2 className="text-lg font-bold gradient-text">CRM Pro</h2>
                        <p className="text-[10px] text-slate-500 uppercase tracking-widest">Sales Platform</p>
                    </div>
                </Link>
                {onClose && (
                    <button onClick={onClose} className="lg:hidden text-slate-400">
                        <XMarkIcon className="w-6 h-6" />
                    </button>
                )}
            </div>

            <nav className="flex-1 space-y-1">
                <p className="text-[10px] uppercase tracking-wider text-slate-500 font-semibold mb-3 px-3">Main Menu</p>
                {navigation.map((item) => {
                    const isActive = currentPath === item.href;
                    return (
                        <Link
                            key={item.name}
                            href={item.href}
                            className={`flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 ${isActive
                                ? 'bg-indigo-500/15 text-indigo-400 shadow-lg shadow-indigo-500/10'
                                : 'text-slate-400 hover:text-white hover:bg-slate-800/50'
                                }`}
                        >
                            <item.icon className={`w-5 h-5 ${isActive ? 'text-indigo-400' : ''}`} />
                            {item.name}
                            {isActive && <div className="ml-auto w-1.5 h-1.5 rounded-full bg-indigo-400 pulse-dot" />}
                        </Link>
                    );
                })}
            </nav>

            <div className="mt-auto pt-6 border-t border-slate-700/50">
                <div className="glass-card p-4 mb-4">
                    <p className="text-xs text-slate-400 mb-1">Logged in as</p>
                    <p className="text-sm font-semibold text-white">{user?.name}</p>
                    <p className="text-xs text-indigo-400 capitalize">{user?.roles?.[0]}</p>
                </div>
                <button
                    onClick={() => router.post('/logout')}
                    className="flex items-center gap-2 w-full px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:text-red-400 hover:bg-red-500/10 transition-all"
                >
                    <ArrowRightOnRectangleIcon className="w-5 h-5" />
                    Sign Out
                </button>
            </div>
        </>
    );
}
