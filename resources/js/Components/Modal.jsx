import { Fragment } from 'react';
import { XMarkIcon } from '@heroicons/react/24/outline';

export default function Modal({ show, onClose, title, children, maxWidth = 'lg' }) {
    if (!show) return null;

    const widthClass = {
        sm: 'max-w-sm',
        md: 'max-w-md',
        lg: 'max-w-lg',
        xl: 'max-w-xl',
        '2xl': 'max-w-2xl',
    }[maxWidth] || 'max-w-lg';

    return (
        <div className="fixed inset-0 z-50 overflow-y-auto">
            <div className="flex min-h-screen items-center justify-center p-4">
                {/* Backdrop */}
                <div className="fixed inset-0 bg-black/70 backdrop-blur-sm" onClick={onClose} />

                {/* Modal */}
                <div className={`relative w-full ${widthClass} glass-card p-0 shadow-2xl shadow-indigo-500/10 transform transition-all`}>
                    {/* Header */}
                    <div className="flex items-center justify-between px-6 py-4 border-b border-slate-700/50">
                        <h3 className="text-lg font-semibold text-white">{title}</h3>
                        <button onClick={onClose} className="text-slate-400 hover:text-white transition-colors">
                            <XMarkIcon className="w-5 h-5" />
                        </button>
                    </div>

                    {/* Body */}
                    <div className="px-6 py-5">
                        {children}
                    </div>
                </div>
            </div>
        </div>
    );
}

export function FormField({ label, error, children }) {
    // Auto-inject hasError prop into child input components
    const enhanced = (() => {
        try {
            if (typeof children === 'function') return children({ hasError: !!error });
            if (children && typeof children === 'object' && children.props !== undefined) {
                return { ...children, props: { ...children.props, hasError: !!error } };
            }
            return children;
        } catch { return children; }
    })();

    return (
        <div>
            <label className="block text-sm font-medium text-slate-300 mb-1.5">{label}</label>
            {enhanced}
            {error && (
                <p className="text-red-400 text-xs mt-1.5 flex items-center gap-1">
                    <svg className="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fillRule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clipRule="evenodd" /></svg>
                    {error}
                </p>
            )}
        </div>
    );
}

export function TextInput({ value, onChange, type = 'text', placeholder, hasError, ...props }) {
    return (
        <input
            type={type}
            value={value || ''}
            onChange={onChange}
            placeholder={placeholder}
            className={`w-full px-3 py-2.5 bg-slate-800/50 border rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 text-sm transition-all ${hasError ? 'border-red-500/70 ring-1 ring-red-500/30 focus:ring-red-500/50' : 'border-slate-700/50 focus:ring-indigo-500/50'
                }`}
            {...props}
        />
    );
}

export function SelectInput({ value, onChange, options, placeholder, hasError, ...props }) {
    return (
        <select
            value={value || ''}
            onChange={onChange}
            className={`w-full px-3 py-2.5 bg-slate-800/50 border rounded-xl text-white text-sm focus:ring-2 transition-all ${hasError ? 'border-red-500/70 ring-1 ring-red-500/30 focus:ring-red-500/50' : 'border-slate-700/50 focus:ring-indigo-500/50'
                }`}
            {...props}
        >
            {placeholder && <option value="">{placeholder}</option>}
            {options.map(opt => (
                <option key={opt.value} value={opt.value}>{opt.label}</option>
            ))}
        </select>
    );
}

export function TextArea({ value, onChange, placeholder, rows = 3, ...props }) {
    return (
        <textarea
            value={value || ''}
            onChange={onChange}
            placeholder={placeholder}
            rows={rows}
            className="w-full px-3 py-2.5 bg-slate-800/50 border border-slate-700/50 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 text-sm transition-all resize-none"
            {...props}
        />
    );
}

export function SubmitButton({ processing, label = 'Save', processingLabel = 'Saving...' }) {
    return (
        <button
            type="submit"
            disabled={processing}
            className="w-full py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all transform hover:scale-[1.01] disabled:opacity-50 shadow-lg shadow-indigo-500/25 text-sm"
        >
            {processing ? processingLabel : label}
        </button>
    );
}

export function DangerButton({ onClick, processing, label = 'Delete' }) {
    return (
        <button
            type="button"
            onClick={onClick}
            disabled={processing}
            className="px-4 py-2 bg-red-500/20 text-red-400 rounded-xl hover:bg-red-500/30 transition-all text-sm font-medium border border-red-500/30 disabled:opacity-50"
        >
            {processing ? 'Deleting...' : label}
        </button>
    );
}
