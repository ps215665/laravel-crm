import { Head } from '@inertiajs/react';
import Layout from '../Layouts/Layout';
import {
    Chart as ChartJS,
    CategoryScale, LinearScale, BarElement, LineElement,
    PointElement, Title, Tooltip, Legend, Filler, ArcElement,
} from 'chart.js';
import { Bar, Line, Doughnut } from 'react-chartjs-2';
import {
    ArrowTrendingUpIcon, UserGroupIcon, CurrencyDollarIcon,
    ClipboardDocumentListIcon, ExclamationTriangleIcon,
    BuildingOfficeIcon,
} from '@heroicons/react/24/outline';

ChartJS.register(CategoryScale, LinearScale, BarElement, LineElement, PointElement, Title, Tooltip, Legend, Filler, ArcElement);

export default function Dashboard({ stats, leadsByStatus, salesFunnel, monthlyRevenue, topPerformers, recentActivity }) {
    const s = stats || {};

    const kpiCards = [
        { label: 'Total Leads', value: s.total_leads ?? 0, icon: UserGroupIcon, color: 'from-blue-500 to-cyan-500' },
        { label: 'Active Deals', value: `$${Number(s.active_deals_value || 0).toLocaleString()}`, icon: CurrencyDollarIcon, color: 'from-emerald-500 to-teal-500' },
        { label: 'Revenue Won', value: `$${Number(s.won_deals_value || 0).toLocaleString()}`, icon: ArrowTrendingUpIcon, color: 'from-violet-500 to-purple-500' },
        { label: 'Conversion Rate', value: `${s.conversion_rate ?? 0}%`, icon: ClipboardDocumentListIcon, color: 'from-amber-500 to-orange-500' },
        { label: 'Open Tasks', value: s.open_tasks ?? 0, icon: ClipboardDocumentListIcon, color: 'from-pink-500 to-rose-500' },
        { label: 'Overdue Tasks', value: s.overdue_tasks ?? 0, icon: ExclamationTriangleIcon, color: 'from-red-500 to-red-700', alert: (s.overdue_tasks ?? 0) > 0 },
    ];

    // Sales Funnel chart — fully from server data
    const funnelData = {
        labels: (salesFunnel || []).map(s => s.label),
        datasets: [{
            label: 'Deals',
            data: (salesFunnel || []).map(s => s.count),
            backgroundColor: ['#6366f1', '#8b5cf6', '#06b6d4', '#f59e0b', '#10b981', '#ef4444'],
            borderRadius: 8,
            borderSkipped: false,
        }],
    };

    // Monthly Revenue chart — fully from server data
    const revenueData = {
        labels: (monthlyRevenue || []).map(m => m.label),
        datasets: [{
            label: 'Revenue',
            data: (monthlyRevenue || []).map(m => m.revenue),
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            fill: true, tension: 0.4,
            pointBackgroundColor: '#6366f1',
            pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 4,
        }],
    };

    // Lead Status doughnut — fully from server data
    const statusObj = leadsByStatus || {};
    const statusColors = { new: '#3b82f6', contacted: '#f59e0b', qualified: '#8b5cf6', proposal: '#06b6d4', won: '#10b981', lost: '#ef4444' };
    const leadStatusData = {
        labels: Object.keys(statusObj).map(s => s.charAt(0).toUpperCase() + s.slice(1)),
        datasets: [{
            data: Object.values(statusObj),
            backgroundColor: Object.keys(statusObj).map(s => statusColors[s] || '#6b7280'),
            borderWidth: 0,
        }],
    };

    const chartOptions = {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1e293b', titleColor: '#f8fafc', bodyColor: '#94a3b8', borderColor: '#334155', borderWidth: 1, cornerRadius: 8, padding: 12 } },
        scales: { x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 11 } } }, y: { grid: { color: 'rgba(148, 163, 184, 0.08)' }, ticks: { color: '#64748b', font: { size: 11 } } } },
    };

    return (
        <Layout title="Dashboard">
            <Head title="Dashboard" />

            {/* KPI Cards — all dynamic from server */}
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
                {kpiCards.map((card) => (
                    <div key={card.label} className="glass-card p-5 group hover:scale-[1.02] transition-all duration-300">
                        <div className="flex items-center justify-between mb-3">
                            <div className={`w-10 h-10 rounded-xl bg-gradient-to-br ${card.color} flex items-center justify-center shadow-lg`}>
                                <card.icon className="w-5 h-5 text-white" />
                            </div>
                            {card.alert && (
                                <span className="text-xs font-medium text-red-400 bg-red-500/10 px-2 py-0.5 rounded-full animate-pulse">
                                    ⚠ Alert
                                </span>
                            )}
                        </div>
                        <p className="text-2xl font-bold text-white">{card.value}</p>
                        <p className="text-xs text-slate-400 mt-1">{card.label}</p>
                    </div>
                ))}
            </div>

            {/* Charts Row — all dynamic from server */}
            <div className="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                <div className="glass-card p-6">
                    <h3 className="text-lg font-semibold text-white mb-4">Sales Funnel</h3>
                    <div className="h-64">
                        {(salesFunnel || []).length > 0 ? <Bar data={funnelData} options={chartOptions} /> : <p className="text-slate-500 text-center pt-20">No deal data yet</p>}
                    </div>
                </div>
                <div className="glass-card p-6">
                    <h3 className="text-lg font-semibold text-white mb-4">Monthly Revenue</h3>
                    <div className="h-64">
                        {(monthlyRevenue || []).length > 0 ? <Line data={revenueData} options={chartOptions} /> : <p className="text-slate-500 text-center pt-20">No revenue data yet</p>}
                    </div>
                </div>
                <div className="glass-card p-6">
                    <h3 className="text-lg font-semibold text-white mb-4">Leads by Status</h3>
                    <div className="h-64 flex items-center justify-center">
                        {Object.keys(statusObj).length > 0 ? (
                            <Doughnut data={leadStatusData} options={{
                                responsive: true, maintainAspectRatio: false,
                                plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 16, usePointStyle: true, pointStyleWidth: 8 } } },
                                cutout: '65%',
                            }} />
                        ) : <p className="text-slate-500">No lead data yet</p>}
                    </div>
                </div>
            </div>

            {/* Bottom Row — all dynamic from server */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div className="glass-card p-6">
                    <h3 className="text-lg font-semibold text-white mb-4">🏆 Top Performers</h3>
                    <div className="space-y-3">
                        {(topPerformers || []).length === 0 && <p className="text-sm text-slate-500 text-center py-6">No performance data yet</p>}
                        {(topPerformers || []).map((rep, idx) => (
                            <div key={rep.id} className="flex items-center justify-between p-3 rounded-xl bg-slate-800/50 hover:bg-slate-800 transition-colors">
                                <div className="flex items-center gap-3">
                                    <div className={`w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold ${idx === 0 ? 'bg-yellow-500/20 text-yellow-400' :
                                            idx === 1 ? 'bg-slate-400/20 text-slate-300' :
                                                idx === 2 ? 'bg-amber-700/20 text-amber-600' : 'bg-slate-600/20 text-slate-500'
                                        }`}>
                                        {idx + 1}
                                    </div>
                                    <div>
                                        <p className="text-sm font-medium text-white">{rep.name}</p>
                                        <p className="text-xs text-slate-400">{rep.deals_won} deals won</p>
                                    </div>
                                </div>
                                <p className="text-sm font-semibold text-emerald-400">
                                    ${Number(rep.total_revenue).toLocaleString()}
                                </p>
                            </div>
                        ))}
                    </div>
                </div>

                <div className="glass-card p-6">
                    <h3 className="text-lg font-semibold text-white mb-4">📋 Recent Activity</h3>
                    <div className="space-y-3 max-h-80 overflow-y-auto">
                        {(recentActivity || []).map((activity) => (
                            <div key={activity.id} className="flex items-start gap-3 p-3 rounded-xl bg-slate-800/50">
                                <div className="w-2 h-2 rounded-full bg-indigo-400 mt-2 pulse-dot flex-shrink-0" />
                                <div className="flex-1 min-w-0">
                                    <p className="text-sm text-slate-300 truncate">{activity.description}</p>
                                    <div className="flex items-center gap-2 mt-1">
                                        <span className="text-xs text-indigo-400">{activity.causer}</span>
                                        <span className="text-xs text-slate-500">•</span>
                                        <span className="text-xs text-slate-500">{activity.created_at}</span>
                                    </div>
                                </div>
                            </div>
                        ))}
                        {(recentActivity || []).length === 0 && (
                            <p className="text-sm text-slate-500 text-center py-6">No recent activity</p>
                        )}
                    </div>
                </div>
            </div>
        </Layout>
    );
}
