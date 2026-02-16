import { Head, useForm, router } from '@inertiajs/react';
import Layout from '../Layouts/Layout';
import { useState } from 'react';
import Modal, { FormField, TextInput, SelectInput, TextArea, SubmitButton, DangerButton } from '../Components/Modal';
import {
    MagnifyingGlassIcon, PlusIcon, PencilSquareIcon, TrashIcon,
    CheckCircleIcon, ClockIcon, ExclamationTriangleIcon,
} from '@heroicons/react/24/outline';

const priorityColors = {
    low: 'bg-slate-500/20 text-slate-400 border-slate-500/30',
    medium: 'bg-blue-500/20 text-blue-400 border-blue-500/30',
    high: 'bg-amber-500/20 text-amber-400 border-amber-500/30',
    urgent: 'bg-red-500/20 text-red-400 border-red-500/30',
};

const defaultTask = {
    title: '', description: '', status: 'pending', priority: 'medium',
    due_date: '', assigned_to: '',
};

export default function Tasks({ tasks, users }) {
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('');
    const [showModal, setShowModal] = useState(false);
    const [editing, setEditing] = useState(null);
    const [deleting, setDeleting] = useState(null);

    const form = useForm(defaultTask);
    const deleteForm = useForm({});

    const openCreate = () => { setEditing(null); form.reset(); form.clearErrors(); setShowModal(true); };
    const openEdit = (t) => {
        setEditing(t);
        form.setData({
            title: t.title || '', description: t.description || '',
            status: t.status || 'pending', priority: t.priority || 'medium',
            due_date: t.due_date ? t.due_date.split('T')[0] : '',
            assigned_to: t.assigned_to || t.assigned_user?.id || '',
        });
        form.clearErrors();
        setShowModal(true);
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (editing) {
            form.put(`/tasks/${editing.id}`, { preserveScroll: true, onSuccess: () => setShowModal(false) });
        } else {
            form.post('/tasks', { preserveScroll: true, onSuccess: () => { setShowModal(false); form.reset(); } });
        }
    };

    const handleDelete = () => {
        deleteForm.delete(`/tasks/${deleting.id}`, { preserveScroll: true, onSuccess: () => setDeleting(null) });
    };

    const handleComplete = (id) => {
        router.patch(`/tasks/${id}/complete`, {}, { preserveScroll: true });
    };

    const list = (tasks.data || []).filter(t => {
        const matchSearch = !search || t.title?.toLowerCase().includes(search.toLowerCase());
        const matchStatus = !statusFilter || t.status === statusFilter;
        return matchSearch && matchStatus;
    });

    const statusIcon = (status) => {
        if (status === 'completed') return CheckCircleIcon;
        return ClockIcon;
    };

    return (
        <Layout title="Tasks">
            <Head title="Tasks" />

            <div className="glass-card p-4 mb-6">
                <div className="flex flex-wrap items-center gap-3">
                    <div className="flex-1 min-w-[200px] relative">
                        <MagnifyingGlassIcon className="w-5 h-5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                        <input type="text" value={search} onChange={e => setSearch(e.target.value)}
                            placeholder="Search tasks..."
                            className="w-full pl-10 pr-4 py-2.5 bg-slate-800/50 border border-slate-700/50 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 text-sm" />
                    </div>
                    <select value={statusFilter} onChange={e => setStatusFilter(e.target.value)}
                        className="px-4 py-2.5 bg-slate-800/50 border border-slate-700/50 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500/50">
                        <option value="">All Statuses</option>
                        {['pending', 'in_progress', 'completed', 'cancelled'].map(s => (
                            <option key={s} value={s}>{s.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}</option>
                        ))}
                    </select>
                    <button onClick={openCreate} className="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl text-sm font-medium shadow-lg shadow-indigo-500/25 hover:scale-[1.02] transition-transform">
                        <PlusIcon className="w-4 h-4" /> New Task
                    </button>
                </div>
            </div>

            <div className="space-y-3">
                {list.map(task => {
                    const Icon = statusIcon(task.status);
                    const isOverdue = task.is_overdue;

                    return (
                        <div key={task.id} className={`glass-card p-5 hover:scale-[1.003] transition-all ${isOverdue ? 'border-l-4 border-red-500' : ''}`}>
                            <div className="flex items-center justify-between">
                                <div className="flex items-center gap-4 flex-1 min-w-0">
                                    <div className={`w-10 h-10 rounded-xl flex items-center justify-center ${task.status === 'completed' ? 'bg-emerald-500/20' : isOverdue ? 'bg-red-500/20' : 'bg-slate-700/50'
                                        }`}>
                                        <Icon className={`w-5 h-5 ${task.status === 'completed' ? 'text-emerald-400' : isOverdue ? 'text-red-400' : 'text-slate-400'
                                            }`} />
                                    </div>
                                    <div className="flex-1 min-w-0">
                                        <h3 className={`text-sm font-medium ${task.status === 'completed' ? 'text-slate-500 line-through' : 'text-white'}`}>{task.title}</h3>
                                        <div className="flex items-center gap-3 mt-1 flex-wrap">
                                            <span className={`text-xs px-2 py-0.5 rounded-full border ${priorityColors[task.priority] || ''}`}>{task.priority}</span>
                                            {task.due_date && (
                                                <span className={`text-xs ${isOverdue ? 'text-red-400' : 'text-slate-500'}`}>
                                                    Due: {new Date(task.due_date).toLocaleDateString()}
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                </div>
                                <div className="flex items-center gap-2 ml-4">
                                    {task.assigned_user && (
                                        <div className="flex items-center gap-2">
                                            <div className="w-6 h-6 rounded-full bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center text-white text-[10px] font-bold">
                                                {task.assigned_user.name?.charAt(0)}
                                            </div>
                                            <span className="text-xs text-slate-400 hidden sm:block">{task.assigned_user.name}</span>
                                        </div>
                                    )}
                                    {task.status !== 'completed' && (
                                        <button onClick={() => handleComplete(task.id)}
                                            className="px-3 py-1.5 bg-emerald-500/10 text-emerald-400 text-xs rounded-lg hover:bg-emerald-500/20 transition-colors border border-emerald-500/20">
                                            Complete
                                        </button>
                                    )}
                                    <button onClick={() => openEdit(task)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-indigo-400 transition-colors">
                                        <PencilSquareIcon className="w-4 h-4" />
                                    </button>
                                    <button onClick={() => setDeleting(task)} className="p-1.5 rounded-lg hover:bg-slate-700/50 text-slate-400 hover:text-red-400 transition-colors">
                                        <TrashIcon className="w-4 h-4" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    );
                })}
            </div>
            {list.length === 0 && <div className="text-center py-12 text-slate-500">No tasks found</div>}

            {/* Create/Edit Modal */}
            <Modal show={showModal} onClose={() => setShowModal(false)} title={editing ? 'Edit Task' : 'New Task'} maxWidth="lg">
                <form onSubmit={handleSubmit} className="space-y-4">
                    <FormField label="Title *" error={form.errors.title}>
                        <TextInput value={form.data.title} onChange={e => form.setData('title', e.target.value)} placeholder="Task title" required />
                    </FormField>
                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <FormField label="Status *" error={form.errors.status}>
                            <SelectInput value={form.data.status} onChange={e => form.setData('status', e.target.value)} required
                                options={['pending', 'in_progress', 'completed', 'cancelled'].map(s => ({ value: s, label: s.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) }))} />
                        </FormField>
                        <FormField label="Priority *" error={form.errors.priority}>
                            <SelectInput value={form.data.priority} onChange={e => form.setData('priority', e.target.value)} required
                                options={['low', 'medium', 'high', 'urgent'].map(s => ({ value: s, label: s.charAt(0).toUpperCase() + s.slice(1) }))} />
                        </FormField>
                        <FormField label="Due Date *" error={form.errors.due_date}>
                            <TextInput type="date" value={form.data.due_date} onChange={e => form.setData('due_date', e.target.value)} required />
                        </FormField>
                        <FormField label="Assigned To *" error={form.errors.assigned_to}>
                            <SelectInput value={form.data.assigned_to} onChange={e => form.setData('assigned_to', e.target.value)} placeholder="Select user" required
                                options={(users || []).map(u => ({ value: u.id, label: u.name }))} />
                        </FormField>
                    </div>
                    <FormField label="Description *" error={form.errors.description}>
                        <TextArea value={form.data.description} onChange={e => form.setData('description', e.target.value)} placeholder="Task details..." required />
                    </FormField>
                    <SubmitButton processing={form.processing} label={editing ? 'Update Task' : 'Create Task'} />
                </form>
            </Modal>

            {/* Delete */}
            <Modal show={!!deleting} onClose={() => setDeleting(null)} title="Delete Task" maxWidth="sm">
                <p className="text-sm text-slate-300 mb-4">Delete <strong className="text-white">{deleting?.title}</strong>?</p>
                <div className="flex gap-3 justify-end">
                    <button onClick={() => setDeleting(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white transition-colors">Cancel</button>
                    <DangerButton onClick={handleDelete} processing={deleteForm.processing} />
                </div>
            </Modal>
        </Layout>
    );
}
