import { Head, useForm, router } from '@inertiajs/react';
import Layout from '../Layouts/Layout';
import { useState } from 'react';
import Modal, { FormField, TextInput, SelectInput, TextArea, SubmitButton, DangerButton } from '../Components/Modal';
import {
    MagnifyingGlassIcon, PlusIcon,
    PencilSquareIcon, TrashIcon,
} from '@heroicons/react/24/outline';

const statusColors = {
    new: 'badge-new', contacted: 'badge-contacted', qualified: 'badge-qualified',
    proposal: 'badge-proposal', won: 'badge-won', lost: 'badge-lost',
};

const defaultLead = {
    title: '', description: '', status: 'new', value: '', source: '',
    assigned_to: '', contact_id: '', company_id: '', expected_close_date: '',
};

export default function Leads({ leads, pipeline, users, companies, contacts }) {
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [showModal, setShowModal] = useState(false);
    const [editing, setEditing] = useState(null);
    const [deleting, setDeleting] = useState(null);

    const form = useForm(defaultLead);
    const deleteForm = useForm({});

    const openCreate = () => {
        setEditing(null);
        form.reset();
        form.clearErrors();
        setShowModal(true);
    };

    const openEdit = (lead) => {
        setEditing(lead);
        form.setData({
            title: lead.title || '',
            description: lead.description || '',
            status: lead.status || 'new',
            value: lead.value || '',
            source: lead.source || '',
            assigned_to: lead.assigned_to || lead.assigned_user?.id || '',
            contact_id: lead.contact_id || '',
            company_id: lead.company_id || '',
            expected_close_date: lead.expected_close_date || '',
        });
        form.clearErrors();
        setShowModal(true);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (editing) {
            form.put(`/leads/${editing.id}`, { preserveScroll: true, onSuccess: () => setShowModal(false) });
        } else {
            form.post('/leads', { preserveScroll: true, onSuccess: () => { setShowModal(false); form.reset(); } });
        }
    };

    const handleDelete = () => {
        deleteForm.delete(`/leads/${deleting.id}`, { preserveScroll: true, onSuccess: () => setDeleting(null) });
    };

    const filteredLeads = (leads.data || []).filter(lead => {
        const matchesSearch = !search || lead.title?.toLowerCase().includes(search.toLowerCase());
        const matchesStatus = !statusFilter || lead.status === statusFilter;
        return matchesSearch && matchesStatus;
    });

    return (
        <Layout title="Leads">
            <Head title="Leads" />

            {/* Pipeline Stats */}
            <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
                {pipeline && Object.entries(pipeline).map(([status, data]) => (
                    <div key={status} className="glass-card p-4 text-center hover:scale-[1.02] transition-transform">
                        <p className="text-2xl font-bold text-white">{data.count}</p>
                        <p className="text-xs text-slate-400 capitalize mt-1">{status.replace('_', ' ')}</p>
                        <p className="text-xs text-indigo-400 font-medium">${Number(data.total_value || 0).toLocaleString()}</p>
                    </div>
                ))}
            </div>

            {/* Filters */}
            <div className="glass-card p-4 mb-6">
                <div className="flex flex-wrap items-center gap-3">
                    <div className="flex-1 min-w-[200px] relative">
                        <MagnifyingGlassIcon className="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input type="text" value={search} onChange={e => setSearch(e.target.value)}
                            placeholder="Search leads..."
                            className="w-full pl-10 pr-4 py-2.5 bg-slate-800/50 border border-slate-700/50 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 text-sm" />
                    </div>
                    <select value={statusFilter} onChange={e => setStatusFilter(e.target.value)}
                        className="px-4 py-2.5 bg-slate-800/50 border border-slate-700/50 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500/50">
                        <option value="">All Statuses</option>
                        {['new', 'contacted', 'qualified', 'proposal', 'won', 'lost'].map(s => (
                            <option key={s} value={s}>{s.charAt(0).toUpperCase() + s.slice(1)}</option>
                        ))}
                    </select>
                    <button onClick={openCreate} className="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl text-sm font-medium hover:from-indigo-600 hover:to-purple-700 transition-all shadow-lg shadow-indigo-500/25">
                        <PlusIcon className="w-4 h-4" /> New Lead
                    </button>
                </div>
            </div>

            {/* Table */}
            <div className="glass-card overflow-hidden">
                <div className="overflow-x-auto">
                    <table className="w-full">
                        <thead>
                            <tr className="border-b border-slate-700/50">
                                {['Lead', 'Status', 'Value', 'Source', 'AI Score', 'Assigned', 'Actions'].map(h => (
                                    <th key={h} className="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">{h}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-700/30">
                            {filteredLeads.map(lead => (
                                <tr key={lead.id} className="hover:bg-slate-800/30 transition-colors">
                                    <td className="px-6 py-4">
                                        <p className="text-sm font-medium text-white">{lead.title}</p>
                                        <p className="text-xs text-slate-500 mt-0.5">{lead.company?.name}</p>
                                    </td>
                                    <td className="px-6 py-4">
                                        <span className={`inline-flex px-2.5 py-1 rounded-full text-xs font-medium ${statusColors[lead.status] || 'bg-slate-700 text-slate-300'}`}>
                                            {lead.status}
                                        </span>
                                    </td>
                                    <td className="px-6 py-4 text-sm text-white font-medium">${Number(lead.value).toLocaleString()}</td>
                                    <td className="px-6 py-4 text-sm text-slate-400 capitalize">{lead.source?.replace('_', ' ')}</td>
                                    <td className="px-6 py-4">
                                        <div className="flex items-center gap-2">
                                            <div className="w-16 h-1.5 bg-slate-700 rounded-full overflow-hidden">
                                                <div className={`h-full rounded-full ${lead.ai_score >= 70 ? 'bg-emerald-500' : lead.ai_score >= 40 ? 'bg-amber-500' : 'bg-red-500'}`}
                                                    style={{ width: `${lead.ai_score}%` }} />
                                            </div>
                                            <span className="text-xs text-slate-400">{lead.ai_score}</span>
                                        </div>
                                    </td>
                                    <td className="px-6 py-4 text-xs text-slate-400">{lead.assigned_user?.name || 'Unassigned'}</td>
                                    <td className="px-6 py-4">
                                        <div className="flex items-center gap-1">
                                            <button onClick={() => openEdit(lead)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-indigo-400 transition-colors">
                                                <PencilSquareIcon className="w-4 h-4" />
                                            </button>
                                            <button onClick={() => setDeleting(lead)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-red-400 transition-colors">
                                                <TrashIcon className="w-4 h-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                {filteredLeads.length === 0 && <div className="text-center py-12 text-slate-500">No leads found</div>}
            </div>

            {/* Create/Edit Modal */}
            <Modal show={showModal} onClose={() => setShowModal(false)} title={editing ? 'Edit Lead' : 'New Lead'} maxWidth="xl">
                <form onSubmit={handleSubmit} className="space-y-4">
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <FormField label="Title *" error={form.errors.title}>
                            <TextInput value={form.data.title} onChange={e => form.setData('title', e.target.value)} placeholder="Lead title" required />
                        </FormField>
                        <FormField label="Value ($) *" error={form.errors.value}>
                            <TextInput type="number" value={form.data.value} onChange={e => form.setData('value', e.target.value)} placeholder="0.00" required />
                        </FormField>
                        <FormField label="Status *" error={form.errors.status}>
                            <SelectInput value={form.data.status} onChange={e => form.setData('status', e.target.value)} required
                                options={['new', 'contacted', 'qualified', 'proposal', 'won', 'lost'].map(s => ({ value: s, label: s.charAt(0).toUpperCase() + s.slice(1) }))} />
                        </FormField>
                        <FormField label="Source *" error={form.errors.source}>
                            <SelectInput value={form.data.source} onChange={e => form.setData('source', e.target.value)} placeholder="Select source" required
                                options={['website', 'referral', 'cold_call', 'social_media', 'email', 'other'].map(s => ({ value: s, label: s.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) }))} />
                        </FormField>
                        <FormField label="Assigned To *" error={form.errors.assigned_to}>
                            <SelectInput value={form.data.assigned_to} onChange={e => form.setData('assigned_to', e.target.value)} placeholder="Select user" required
                                options={(users || []).map(u => ({ value: u.id, label: u.name }))} />
                        </FormField>
                        <FormField label="Company *" error={form.errors.company_id}>
                            <SelectInput value={form.data.company_id} onChange={e => form.setData('company_id', e.target.value)} placeholder="Select company" required
                                options={(companies || []).map(c => ({ value: c.id, label: c.name }))} />
                        </FormField>
                        <FormField label="Contact *" error={form.errors.contact_id}>
                            <SelectInput value={form.data.contact_id} onChange={e => form.setData('contact_id', e.target.value)} placeholder="Select contact" required
                                options={(contacts || []).map(c => ({ value: c.id, label: c.name }))} />
                        </FormField>
                        <FormField label="Expected Close *" error={form.errors.expected_close_date}>
                            <TextInput type="date" value={form.data.expected_close_date} onChange={e => form.setData('expected_close_date', e.target.value)} required />
                        </FormField>
                    </div>
                    <FormField label="Description *" error={form.errors.description}>
                        <TextArea value={form.data.description} onChange={e => form.setData('description', e.target.value)} placeholder="Describe this lead..." required />
                    </FormField>
                    <SubmitButton processing={form.processing} label={editing ? 'Update Lead' : 'Create Lead'} processingLabel="Saving..." />
                </form>
            </Modal>

            {/* Delete Confirm */}
            <Modal show={!!deleting} onClose={() => setDeleting(null)} title="Delete Lead" maxWidth="sm">
                <p className="text-sm text-slate-300 mb-4">Are you sure you want to delete <strong className="text-white">{deleting?.title}</strong>? This action cannot be undone.</p>
                <div className="flex gap-3 justify-end">
                    <button onClick={() => setDeleting(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white transition-colors">Cancel</button>
                    <DangerButton onClick={handleDelete} processing={deleteForm.processing} />
                </div>
            </Modal>
        </Layout>
    );
}
