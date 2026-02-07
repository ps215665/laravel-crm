<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Services\LeadService;
use App\Services\ContactService;
use App\Services\CompanyService;
use App\Services\DealService;
use App\Services\TaskService;
use App\Models\User;
use App\Models\Company;
use App\Models\Contact;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService,
        private LeadService $leadService,
        private ContactService $contactService,
        private CompanyService $companyService,
        private DealService $dealService,
        private TaskService $taskService,
    ) {}

    private function formOptions(): array
    {
        return [
            'users' => User::select('id', 'name')->get(),
            'companies' => Company::select('id', 'name')->get(),
            'contacts' => Contact::select('id', 'first_name', 'last_name')->get()->map(fn($c) => [
                'id' => $c->id, 'name' => "{$c->first_name} {$c->last_name}",
            ]),
        ];
    }

    public function dashboard(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => $this->dashboardService->getStats(),
            'leadsByStatus' => $this->dashboardService->getLeadsByStatus(),
            'salesFunnel' => $this->dashboardService->getSalesFunnel(),
            'monthlyRevenue' => $this->dashboardService->getMonthlyRevenue(),
            'topPerformers' => $this->dashboardService->getTopPerformers(),
            'recentActivity' => $this->dashboardService->getRecentActivity(),
        ]);
    }

    public function leads(Request $request): Response
    {
        return Inertia::render('Leads', array_merge([
            'leads' => $this->leadService->getAllLeads($request->input('per_page', 50)),
            'pipeline' => $this->leadService->getPipelineStats(),
        ], $this->formOptions()));
    }

    public function contacts(Request $request): Response
    {
        return Inertia::render('Contacts', array_merge([
            'contacts' => $this->contactService->getAllContacts($request->input('per_page', 50)),
        ], $this->formOptions()));
    }

    public function companies(Request $request): Response
    {
        return Inertia::render('Companies', [
            'companies' => $this->companyService->getAllCompanies($request->input('per_page', 50)),
        ]);
    }

    public function deals(Request $request): Response
    {
        return Inertia::render('Deals', array_merge([
            'deals' => $this->dealService->getAllDeals($request->input('per_page', 50)),
            'pipeline' => $this->dealService->getPipelineStats(),
        ], $this->formOptions()));
    }

    public function tasks(Request $request): Response
    {
        return Inertia::render('Tasks', array_merge([
            'tasks' => $this->taskService->getAllTasks($request->input('per_page', 50)),
        ], $this->formOptions()));
    }

    public function login(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function register(): Response
    {
        return Inertia::render('Auth/Register');
    }
}
