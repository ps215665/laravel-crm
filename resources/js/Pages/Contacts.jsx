import { Head, useForm } from '@inertiajs/react';
import Layout from '../Layouts/Layout';
import { useState } from 'react';
import Modal, { FormField, TextInput, SelectInput, TextArea, SubmitButton, DangerButton } from '../Components/Modal';
import { MagnifyingGlassIcon, PlusIcon, PencilSquareIcon, TrashIcon, EnvelopeIcon, PhoneIcon } from '@heroicons/react/24/outline';

const defaultContact = {
    first_name: '', last_name: '', email: '', phone: '', mobile: '',
    position: '', company_id: '', address: '', city: '', country: '', notes: '',
};

export default function Contacts({ contacts, companies }) {
    const [search, setSearch] = useState('');
    const [showModal, setShowModal] = useState(false);
    const [editing, setEditing] = useState(null);
    const [deleting, setDeleting] = useState(null);

    const form = useForm(defaultContact);
    const deleteForm = useForm({});

    const openCreate = () => { setEditing(null); form.reset(); form.clearErrors(); setShowModal(true); };
    const openEdit = (c) => {
        setEditing(c);
        form.setData({
            first_name: c.first_name || '', last_name: c.last_name || '', email: c.email || '',
            phone: c.phone || '', mobile: c.mobile || '', position: c.position || '',
            company_id: c.company_id || '', address: c.address || '',
            city: c.city || '', country: c.country || '', notes: c.notes || '',
        });
        form.clearErrors();
        setShowModal(true);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (editing) {
            form.put(`/contacts/${editing.id}`, { preserveScroll: true, onSuccess: () => setShowModal(false) });
        } else {
            form.post('/contacts', { preserveScroll: true, onSuccess: () => { setShowModal(false); form.reset(); } });
        }
    };

    const handleDelete = () => {
        deleteForm.delete(`/contacts/${deleting.id}`, { preserveScroll: true, onSuccess: () => setDeleting(null) });
    };

    const list = (contacts.data || []).filter(c =>
        !search || `${c.first_name} ${c.last_name} ${c.email}`.toLowerCase().includes(search.toLowerCase())
    );

    return (
        <Layout title="Contacts">
            <Head title="Contacts" />

            <div className="glass-card p-4 mb-6">
                <div className="flex flex-wrap items-center gap-3">
                    <div className="flex-1 min-w-[200px] relative">
                        <MagnifyingGlassIcon className="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input type="text" value={search} onChange={e => setSearch(e.target.value)}
                            placeholder="Search contacts..."
                            className="w-full pl-10 pr-4 py-2.5 bg-slate-800/50 border border-slate-700/50 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 text-sm" />
                    </div>
                    <button onClick={openCreate} className="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl text-sm font-medium shadow-lg shadow-indigo-500/25 hover:scale-[1.02] transition-transform">
                        <PlusIcon className="w-4 h-4" /> New Contact
                    </button>
                </div>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                {list.map(contact => (
                    <div key={contact.id} className="glass-card p-5 hover:scale-[1.01] transition-all group">
                        <div className="flex items-start gap-4">
                            <div className="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                                {contact.first_name?.charAt(0)}{contact.last_name?.charAt(0)}
                            </div>
                            <div className="flex-1 min-w-0">
                                <h3 className="text-sm font-semibold text-white truncate">{contact.first_name} {contact.last_name}</h3>
                                <p className="text-xs text-indigo-400">{contact.position}</p>
                                <p className="text-xs text-slate-500 mt-0.5">{contact.company?.name}</p>
                                <div className="flex items-center gap-3 mt-3">
                                    {contact.email && (
                                        <span className="flex items-center gap-1 text-xs text-slate-400">
                                            <EnvelopeIcon className="w-3.5 h-3.5" />
                                            <span className="truncate max-w-[120px]">{contact.email}</span>
                                        </span>
                                    )}
                                    {contact.phone && (
                                        <span className="flex items-center gap-1 text-xs text-slate-400">
                                            <PhoneIcon className="w-3.5 h-3.5" />{contact.phone}
                                        </span>
                                    )}
                                </div>
                            </div>
                            <div className="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button onClick={() => openEdit(contact)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-indigo-400 transition-colors">
                                    <PencilSquareIcon className="w-4 h-4" />
                                </button>
                                <button onClick={() => setDeleting(contact)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-red-400 transition-colors">
                                    <TrashIcon className="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                ))}
            </div>
            {list.length === 0 && <div className="text-center py-12 text-slate-500">No contacts found</div>}

            {/* Create/Edit Modal */}
            <Modal show={showModal} onClose={() => setShowModal(false)} title={editing ? 'Edit Contact' : 'New Contact'} maxWidth="xl">
                <form onSubmit={handleSubmit} className="space-y-4">
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <FormField label="First Name *" error={form.errors.first_name}>
                            <TextInput value={form.data.first_name} onChange={e => form.setData('first_name', e.target.value)} placeholder="First name" required />
                        </FormField>
                        <FormField label="Last Name *" error={form.errors.last_name}>
                            <TextInput value={form.data.last_name} onChange={e => form.setData('last_name', e.target.value)} placeholder="Last name" required />
                        </FormField>
                        <FormField label="Email *" error={form.errors.email}>
                            <TextInput type="email" value={form.data.email} onChange={e => form.setData('email', e.target.value)} placeholder="email@example.com" required />
                        </FormField>
                        <FormField label="Phone *" error={form.errors.phone}>
                            <TextInput value={form.data.phone} onChange={e => form.setData('phone', e.target.value)} placeholder="+1 234 567 890" required />
                        </FormField>
                        <FormField label="Position *" error={form.errors.position}>
                            <TextInput value={form.data.position} onChange={e => form.setData('position', e.target.value)} placeholder="Job title" required />
                        </FormField>
                        <FormField label="Company *" error={form.errors.company_id}>
                            <SelectInput value={form.data.company_id} onChange={e => form.setData('company_id', e.target.value)} placeholder="Select company" required
                                options={(companies || []).map(c => ({ value: c.id, label: c.name }))} />
                        </FormField>
                        <FormField label="City *" error={form.errors.city}>
                            <TextInput value={form.data.city} onChange={e => form.setData('city', e.target.value)} placeholder="City" required />
                        </FormField>
                        <FormField label="Country *" error={form.errors.country}>
                            <TextInput value={form.data.country} onChange={e => form.setData('country', e.target.value)} placeholder="Country" required />
                        </FormField>
                    </div>
                    <FormField label="Notes *" error={form.errors.notes}>
                        <TextArea value={form.data.notes} onChange={e => form.setData('notes', e.target.value)} placeholder="Additional notes..." required />
                    </FormField>
                    <SubmitButton processing={form.processing} label={editing ? 'Update Contact' : 'Create Contact'} />
                </form>
            </Modal>

            {/* Delete */}
            <Modal show={!!deleting} onClose={() => setDeleting(null)} title="Delete Contact" maxWidth="sm">
                <p className="text-sm text-slate-300 mb-4">Delete <strong className="text-white">{deleting?.first_name} {deleting?.last_name}</strong>?</p>
                <div className="flex gap-3 justify-end">
                    <button onClick={() => setDeleting(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white transition-colors">Cancel</button>
                    <DangerButton onClick={handleDelete} processing={deleteForm.processing} />
                </div>
            </Modal>
        </Layout>
    );
}
