import { Head, useForm } from '@inertiajs/react';
import Layout from '../Layouts/Layout';
import { useState } from 'react';
import Modal, { FormField, TextInput, SelectInput, TextArea, SubmitButton, DangerButton } from '../Components/Modal';
import { MagnifyingGlassIcon, PlusIcon, PencilSquareIcon, TrashIcon } from '@heroicons/react/24/outline';

const stageColors = {
    prospecting: 'bg-blue-500/20 text-blue-400 border-blue-500/30',
    qualification: 'bg-purple-500/20 text-purple-400 border-purple-500/30',
    proposal: 'bg-cyan-500/20 text-cyan-400 border-cyan-500/30',
    negotiation: 'bg-amber-500/20 text-amber-400 border-amber-500/30',
    closed_won: 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
    closed_lost: 'bg-red-500/20 text-red-400 border-red-500/30',
};

const defaultDeal = {
    title: '', description: '', value: '', stage: 'prospecting', probability: '',
    expected_close_date: '', contact_id: '', company_id: '', assigned_to: '',
};

export default function Deals({ deals, pipeline, users, companies, contacts }) {
    const [search, setSearch] = useState('');
    const [showModal, setShowModal] = useState(false);
    const [editing, setEditing] = useState(null);
    const [deleting, setDeleting] = useState(null);

    const form = useForm(defaultDeal);
    const deleteForm = useForm({});

    const openCreate = () => { setEditing(null); form.reset(); form.clearErrors(); setShowModal(true); };
    const openEdit = (d) => {
        setEditing(d);
        form.setData({
            title: d.title || '', description: d.description || '', value: d.value || '',
            stage: d.stage || 'prospecting', probability: d.probability || '',
            expected_close_date: d.expected_close_date || '', contact_id: d.contact_id || '',
            company_id: d.company_id || '', assigned_to: d.assigned_to || d.assigned_user?.id || '',
        });
        form.clearErrors();
        setShowModal(true);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (editing) {
            form.put(`/deals/${editing.id}`, { preserveScroll: true, onSuccess: () => setShowModal(false) });
        } else {
            form.post('/deals', { preserveScroll: true, onSuccess: () => { setShowModal(false); form.reset(); } });
        }
    };

    const handleDelete = () => {
        deleteForm.delete(`/deals/${deleting.id}`, { preserveScroll: true, onSuccess: () => setDeleting(null) });
    };

    const list = (deals.data || []).filter(d =>
        !search || d.title?.toLowerCase().includes(search.toLowerCase())
    );

    return (
        <Layout title="Deals">
            <Head title="Deals" />

            {/* Pipeline Stats */}
            <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
                {pipeline && Object.entries(pipeline).map(([stage, data]) => (
                    <div key={stage} className="glass-card p-4 text-center hover:scale-[1.02] transition-transform">
                        <p className="text-2xl font-bold text-white">{data.count}</p>
                        <p className="text-xs text-slate-400 capitalize mt-1">{stage.replace('_', ' ')}</p>
                        <p className="text-xs text-emerald-400 font-medium">${Number(data.total_value || 0).toLocaleString()}</p>
                    </div>
                ))}
            </div>

            <div className="glass-card p-4 mb-6">
                <div className="flex flex-wrap items-center gap-3">
                    <div className="flex-1 min-w-[200px] relative">
                        <MagnifyingGlassIcon className="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input type="text" value={search} onChange={e => setSearch(e.target.value)}
                            placeholder="Search deals..."
                            className="w-full pl-10 pr-4 py-2.5 bg-slate-800/50 border border-slate-700/50 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 text-sm" />
                    </div>
                    <button onClick={openCreate} className="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl text-sm font-medium shadow-lg shadow-indigo-500/25 hover:scale-[1.02] transition-transform">
                        <PlusIcon className="w-4 h-4" /> New Deal
                    </button>
                </div>
            </div>

            <div className="glass-card overflow-hidden">
                <div className="overflow-x-auto">
                    <table className="w-full">
                        <thead>
                            <tr className="border-b border-slate-700/50">
                                {['Deal', 'Stage', 'Value', 'Probability', 'Close Date', 'Assigned', 'Actions'].map(h => (
                                    <th key={h} className="text-left px-6 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">{h}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-700/30">
                            {list.map(deal => (
                                <tr key={deal.id} className="hover:bg-slate-800/30 transition-colors">
                                    <td className="px-6 py-4">
                                        <p className="text-sm font-medium text-white">{deal.title}</p>
                                        <p className="text-xs text-slate-500">{deal.company?.name}</p>
                                    </td>
                                    <td className="px-6 py-4">
                                        <span className={`inline-flex px-2.5 py-1 rounded-full text-xs font-medium border ${stageColors[deal.stage] || 'bg-slate-700 text-slate-300'}`}>
                                            {deal.stage?.replace('_', ' ')}
                                        </span>
                                    </td>
                                    <td className="px-6 py-4 text-sm font-medium text-white">${Number(deal.value).toLocaleString()}</td>
                                    <td className="px-6 py-4">
                                        <div className="flex items-center gap-2">
                                            <div className="w-16 h-1.5 bg-slate-700 rounded-full overflow-hidden">
                                                <div className="h-full rounded-full bg-indigo-500" style={{ width: `${deal.probability}%` }} />
                                            </div>
                                            <span className="text-xs text-slate-400">{deal.probability}%</span>
                                        </div>
                                    </td>
                                    <td className="px-6 py-4 text-sm text-slate-400">{deal.expected_close_date || '—'}</td>
                                    <td className="px-6 py-4 text-xs text-slate-400">{deal.assigned_user?.name || 'Unassigned'}</td>
                                    <td className="px-6 py-4">
                                        <div className="flex items-center gap-1">
                                            <button onClick={() => openEdit(deal)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-indigo-400 transition-colors">
                                                <PencilSquareIcon className="w-4 h-4" />
                                            </button>
                                            <button onClick={() => setDeleting(deal)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-red-400 transition-colors">
                                                <TrashIcon className="w-4 h-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
                {list.length === 0 && <div className="text-center py-12 text-slate-500">No deals found</div>}
            </div>

            {/* Create/Edit Modal */}
            <Modal show={showModal} onClose={() => setShowModal(false)} title={editing ? 'Edit Deal' : 'New Deal'} maxWidth="xl">
                <form onSubmit={handleSubmit} className="space-y-4">
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <FormField label="Title *" error={form.errors.title}>
                            <TextInput value={form.data.title} onChange={e => form.setData('title', e.target.value)} placeholder="Deal title" required />
                        </FormField>
                        <FormField label="Value ($) *" error={form.errors.value}>
                            <TextInput type="number" value={form.data.value} onChange={e => form.setData('value', e.target.value)} placeholder="0.00" required />
                        </FormField>
                        <FormField label="Stage *" error={form.errors.stage}>
                            <SelectInput value={form.data.stage} onChange={e => form.setData('stage', e.target.value)} required
                                options={['prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost'].map(s => ({ value: s, label: s.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) }))} />
                        </FormField>
                        <FormField label="Probability (%) *" error={form.errors.probability}>
                            <TextInput type="number" min="0" max="100" value={form.data.probability} onChange={e => form.setData('probability', e.target.value)} placeholder="50" required />
                        </FormField>
                        <FormField label="Close Date *" error={form.errors.expected_close_date}>
                            <TextInput type="date" value={form.data.expected_close_date} onChange={e => form.setData('expected_close_date', e.target.value)} required />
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
                    </div>
                    <FormField label="Description *" error={form.errors.description}>
                        <TextArea value={form.data.description} onChange={e => form.setData('description', e.target.value)} placeholder="Deal details..." required />
                    </FormField>
                    <SubmitButton processing={form.processing} label={editing ? 'Update Deal' : 'Create Deal'} />
                </form>
            </Modal>

            {/* Delete */}
            <Modal show={!!deleting} onClose={() => setDeleting(null)} title="Delete Deal" maxWidth="sm">
                <p className="text-sm text-slate-300 mb-4">Delete <strong className="text-white">{deleting?.title}</strong>?</p>
                <div className="flex gap-3 justify-end">
                    <button onClick={() => setDeleting(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white transition-colors">Cancel</button>
                    <DangerButton onClick={handleDelete} processing={deleteForm.processing} />
                </div>
            </Modal>
        </Layout>
    );
}
