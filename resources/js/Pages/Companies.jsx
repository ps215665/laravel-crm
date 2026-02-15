import { Head, useForm } from '@inertiajs/react';
import Layout from '../Layouts/Layout';
import { useState } from 'react';
import Modal, { FormField, TextInput, TextArea, SubmitButton, DangerButton } from '../Components/Modal';
import { MagnifyingGlassIcon, PlusIcon, PencilSquareIcon, TrashIcon, GlobeAltIcon } from '@heroicons/react/24/outline';

const defaultCompany = {
    name: '', industry: '', website: '', phone: '', email: '',
    address: '', city: '', state: '', country: '', zip_code: '', description: '',
};

export default function Companies({ companies }) {
    const [search, setSearch] = useState('');
    const [showModal, setShowModal] = useState(false);
    const [editing, setEditing] = useState(null);
    const [deleting, setDeleting] = useState(null);

    const form = useForm(defaultCompany);
    const deleteForm = useForm({});

    const openCreate = () => { setEditing(null); form.reset(); form.clearErrors(); setShowModal(true); };
    const openEdit = (c) => {
        setEditing(c);
        form.setData({
            name: c.name || '', industry: c.industry || '', website: c.website || '',
            phone: c.phone || '', email: c.email || '', address: c.address || '',
            city: c.city || '', state: c.state || '', country: c.country || '',
            zip_code: c.zip_code || '', description: c.description || '',
        });
        form.clearErrors();
        setShowModal(true);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (editing) {
            form.put(`/companies/${editing.id}`, { preserveScroll: true, onSuccess: () => setShowModal(false) });
        } else {
            form.post('/companies', { preserveScroll: true, onSuccess: () => { setShowModal(false); form.reset(); } });
        }
    };

    const handleDelete = () => {
        deleteForm.delete(`/companies/${deleting.id}`, { preserveScroll: true, onSuccess: () => setDeleting(null) });
    };

    const list = (companies.data || []).filter(c =>
        !search || c.name?.toLowerCase().includes(search.toLowerCase())
    );

    return (
        <Layout title="Companies">
            <Head title="Companies" />

            <div className="glass-card p-4 mb-6">
                <div className="flex flex-wrap items-center gap-3">
                    <div className="flex-1 min-w-[200px] relative">
                        <MagnifyingGlassIcon className="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input type="text" value={search} onChange={e => setSearch(e.target.value)}
                            placeholder="Search companies..."
                            className="w-full pl-10 pr-4 py-2.5 bg-slate-800/50 border border-slate-700/50 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 text-sm" />
                    </div>
                    <button onClick={openCreate} className="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl text-sm font-medium shadow-lg shadow-indigo-500/25 hover:scale-[1.02] transition-transform">
                        <PlusIcon className="w-4 h-4" /> New Company
                    </button>
                </div>
            </div>

            <div className="glass-card overflow-hidden">
                <div className="overflow-x-auto">
                    <table className="w-full">
                        <thead>
                            <tr className="border-b border-slate-700/50">
                                {['Company', 'Industry', 'Website', 'Phone', 'Location', 'Contacts', 'Actions'].map(h => (
                                    <th key={h} className="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">{h}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-700/30">
                            {list.map(company => (
                                <tr key={company.id} className="hover:bg-slate-800/30 transition-colors">
                                    <td className="px-6 py-4">
                                        <div className="flex items-center gap-3">
                                            <div className="w-9 h-9 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-sm font-bold">
                                                {company.name?.charAt(0)}
                                            </div>
                                            <span className="text-sm font-medium text-white">{company.name}</span>
                                        </div>
                                    </td>
                                    <td className="px-6 py-4">
                                        <span className="text-xs bg-indigo-500/10 text-indigo-400 px-2.5 py-1 rounded-full border border-indigo-500/20">{company.industry || '—'}</span>
                                    </td>
                                    <td className="px-6 py-4">
                                        {company.website ? (
                                            <a href={company.website} target="_blank" className="flex items-center gap-1 text-xs text-cyan-400 hover:text-cyan-300">
                                                <GlobeAltIcon className="w-3.5 h-3.5" /> Visit
                                            </a>
                                        ) : <span className="text-xs text-slate-600">—</span>}
                                    </td>
                                    <td className="px-6 py-4 text-sm text-slate-400">{company.phone || '—'}</td>
                                    <td className="px-6 py-4 text-sm text-slate-400">{[company.city, company.country].filter(Boolean).join(', ') || '—'}</td>
                                    <td className="px-6 py-4 text-sm font-medium text-white">{company.contacts_count ?? 0}</td>
                                    <td className="px-6 py-4">
                                        <div className="flex items-center gap-1">
                                            <button onClick={() => openEdit(company)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-indigo-400 transition-colors">
                                                <PencilSquareIcon className="w-4 h-4" />
                                            </button>
                                            <button onClick={() => setDeleting(company)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-red-400 transition-colors">
                                                <TrashIcon className="w-4 h-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                {list.length === 0 && <div className="text-center py-12 text-slate-500">No companies found</div>}
            </div>

            {/* Create/Edit Modal */}
            <Modal show={showModal} onClose={() => setShowModal(false)} title={editing ? 'Edit Company' : 'New Company'} maxWidth="xl">
                <form onSubmit={handleSubmit} className="space-y-4">
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <FormField label="Company Name *" error={form.errors.name}>
                            <TextInput value={form.data.name} onChange={e => form.setData('name', e.target.value)} placeholder="Company name" required />
                        </FormField>
                        <FormField label="Industry *" error={form.errors.industry}>
                            <TextInput value={form.data.industry} onChange={e => form.setData('industry', e.target.value)} placeholder="e.g. Technology" required />
                        </FormField>
                        <FormField label="Website *" error={form.errors.website}>
                            <TextInput type="url" value={form.data.website} onChange={e => form.setData('website', e.target.value)} placeholder="https://example.com" required />
                        </FormField>
                        <FormField label="Phone *" error={form.errors.phone}>
                            <TextInput value={form.data.phone} onChange={e => form.setData('phone', e.target.value)} placeholder="+1 234 567 890" required />
                        </FormField>
                        <FormField label="Email *" error={form.errors.email}>
                            <TextInput type="email" value={form.data.email} onChange={e => form.setData('email', e.target.value)} placeholder="info@company.com" required />
                        </FormField>
                        <FormField label="City *" error={form.errors.city}>
                            <TextInput value={form.data.city} onChange={e => form.setData('city', e.target.value)} placeholder="City" required />
                        </FormField>
                        <FormField label="State *" error={form.errors.state}>
                            <TextInput value={form.data.state} onChange={e => form.setData('state', e.target.value)} placeholder="State" required />
                        </FormField>
                        <FormField label="Country *" error={form.errors.country}>
                            <TextInput value={form.data.country} onChange={e => form.setData('country', e.target.value)} placeholder="Country" required />
                        </FormField>
                    </div>
                    <FormField label="Description *" error={form.errors.description}>
                        <TextArea value={form.data.description} onChange={e => form.setData('description', e.target.value)} placeholder="About this company..." required />
                    </FormField>
                    <SubmitButton processing={form.processing} label={editing ? 'Update Company' : 'Create Company'} />
                </form>
            </Modal>

            {/* Delete */}
            <Modal show={!!deleting} onClose={() => setDeleting(null)} title="Delete Company" maxWidth="sm">
                <p className="text-sm text-slate-300 mb-4">Delete <strong className="text-white">{deleting?.name}</strong>? This may affect related contacts and leads.</p>
                <div className="flex gap-3 justify-end">
                    <button onClick={() => setDeleting(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white transition-colors">Cancel</button>
                    <DangerButton onClick={handleDelete} processing={deleteForm.processing} />
                </div>
            </Modal>
        </Layout>
    );
}
