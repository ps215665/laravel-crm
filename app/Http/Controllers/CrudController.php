<?php

namespace App\Http\Controllers;

use App\Services\LeadService;
use App\Services\ContactService;
use App\Services\CompanyService;
use App\Services\DealService;
use App\Services\TaskService;
use App\Services\AiService;
use App\Models\Lead;
use Illuminate\Http\Request;

class CrudController extends Controller
{
    public function __construct(
        private LeadService $leadService,
        private ContactService $contactService,
        private CompanyService $companyService,
        private DealService $dealService,
        private TaskService $taskService,
        private AiService $aiService,
    ) {}

    // ─── Leads ──────────────────────────────────────────
    public function storeLead(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:new,contacted,qualified,proposal,won,lost',
            'value' => 'required|numeric|min:0',
            'source' => 'required|in:website,referral,cold_call,social_media,email,other',
            'assigned_to' => 'required|exists:users,id',
            'contact_id' => 'required|exists:contacts,id',
            'company_id' => 'required|exists:companies,id',
            'expected_close_date' => 'required|date',
        ], [
            'title.required' => 'Lead title is required.',
            'description.required' => 'Description is required.',
            'status.required' => 'Status is required.',
            'status.in' => 'Please select a valid status.',
            'value.required' => 'Value is required.',
            'value.numeric' => 'Value must be a valid number.',
            'value.min' => 'Value cannot be negative.',
            'source.required' => 'Source is required.',
            'source.in' => 'Please select a valid source.',
            'assigned_to.required' => 'Please assign this lead to a user.',
            'assigned_to.exists' => 'Selected user does not exist.',
            'contact_id.required' => 'Please select a contact.',
            'contact_id.exists' => 'Selected contact does not exist.',
            'company_id.required' => 'Please select a company.',
            'company_id.exists' => 'Selected company does not exist.',
            'expected_close_date.required' => 'Expected close date is required.',
            'expected_close_date.date' => 'Please enter a valid date.',
        ]);

        $this->leadService->createLead($data);
        return redirect()->back()->with('success', 'Lead created successfully');
    }

    public function updateLead(Request $request, int $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:new,contacted,qualified,proposal,won,lost',
            'value' => 'required|numeric|min:0',
            'source' => 'required|in:website,referral,cold_call,social_media,email,other',
            'assigned_to' => 'required|exists:users,id',
            'contact_id' => 'required|exists:contacts,id',
            'company_id' => 'required|exists:companies,id',
            'expected_close_date' => 'required|date',
        ], [
            'title.required' => 'Lead title is required.',
            'description.required' => 'Description is required.',
            'status.required' => 'Status is required.',
            'value.required' => 'Value is required.',
            'value.numeric' => 'Value must be a valid number.',
            'source.required' => 'Source is required.',
            'assigned_to.required' => 'Please assign this lead to a user.',
            'contact_id.required' => 'Please select a contact.',
            'company_id.required' => 'Please select a company.',
            'expected_close_date.required' => 'Expected close date is required.',
        ]);

        $this->leadService->updateLead($id, $data);
        return redirect()->back()->with('success', 'Lead updated successfully');
    }

    public function destroyLead(int $id)
    {
        $this->leadService->deleteLead($id);
        return redirect()->back()->with('success', 'Lead deleted successfully');
    }

    // ─── Contacts ───────────────────────────────────────
    public function storeContact(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'position' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'notes' => 'required|string',
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Phone number is required.',
            'position.required' => 'Position is required.',
            'company_id.required' => 'Please select a company.',
            'company_id.exists' => 'Selected company does not exist.',
            'city.required' => 'City is required.',
            'country.required' => 'Country is required.',
            'notes.required' => 'Notes are required.',
        ]);

        $this->contactService->createContact($data);
        return redirect()->back()->with('success', 'Contact created successfully');
    }

    public function updateContact(Request $request, int $id)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'position' => 'required|string|max:255',
            'company_id' => 'required|exists:companies,id',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'notes' => 'required|string',
        ], [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Phone number is required.',
            'position.required' => 'Position is required.',
            'company_id.required' => 'Please select a company.',
            'city.required' => 'City is required.',
            'country.required' => 'Country is required.',
            'notes.required' => 'Notes are required.',
        ]);

        $this->contactService->updateContact($id, $data);
        return redirect()->back()->with('success', 'Contact updated successfully');
    }

    public function destroyContact(int $id)
    {
        $this->contactService->deleteContact($id);
        return redirect()->back()->with('success', 'Contact deleted successfully');
    }

    // ─── Companies ──────────────────────────────────────
    public function storeCompany(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'website' => 'required|url|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'description' => 'required|string',
        ], [
            'name.required' => 'Company name is required.',
            'industry.required' => 'Industry is required.',
            'website.required' => 'Website is required.',
            'website.url' => 'Please enter a valid URL (must start with http:// or https://).',
            'phone.required' => 'Phone number is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'city.required' => 'City is required.',
            'state.required' => 'State is required.',
            'country.required' => 'Country is required.',
            'description.required' => 'Description is required.',
        ]);

        $this->companyService->createCompany($data);
        return redirect()->back()->with('success', 'Company created successfully');
    }

    public function updateCompany(Request $request, int $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'website' => 'required|url|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'description' => 'required|string',
        ], [
            'name.required' => 'Company name is required.',
            'industry.required' => 'Industry is required.',
            'website.required' => 'Website is required.',
            'website.url' => 'Please enter a valid URL.',
            'phone.required' => 'Phone number is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'city.required' => 'City is required.',
            'state.required' => 'State is required.',
            'country.required' => 'Country is required.',
            'description.required' => 'Description is required.',
        ]);

        $this->companyService->updateCompany($id, $data);
        return redirect()->back()->with('success', 'Company updated successfully');
    }

    public function destroyCompany(int $id)
    {
        $this->companyService->deleteCompany($id);
        return redirect()->back()->with('success', 'Company deleted successfully');
    }

    // ─── Deals ──────────────────────────────────────────
    public function storeDeal(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'value' => 'required|numeric|min:0',
            'stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost',
            'probability' => 'required|integer|min:0|max:100',
            'expected_close_date' => 'required|date',
            'contact_id' => 'required|exists:contacts,id',
            'company_id' => 'required|exists:companies,id',
            'assigned_to' => 'required|exists:users,id',
        ], [
            'title.required' => 'Deal title is required.',
            'description.required' => 'Description is required.',
            'value.required' => 'Value is required.',
            'value.numeric' => 'Value must be a valid number.',
            'value.min' => 'Value cannot be negative.',
            'stage.required' => 'Stage is required.',
            'stage.in' => 'Please select a valid stage.',
            'probability.required' => 'Probability is required.',
            'probability.integer' => 'Probability must be a whole number.',
            'probability.min' => 'Probability cannot be less than 0%.',
            'probability.max' => 'Probability cannot exceed 100%.',
            'expected_close_date.required' => 'Close date is required.',
            'expected_close_date.date' => 'Please enter a valid date.',
            'contact_id.required' => 'Please select a contact.',
            'contact_id.exists' => 'Selected contact does not exist.',
            'company_id.required' => 'Please select a company.',
            'company_id.exists' => 'Selected company does not exist.',
            'assigned_to.required' => 'Please assign this deal to a user.',
            'assigned_to.exists' => 'Selected user does not exist.',
        ]);

        $this->dealService->createDeal($data);
        return redirect()->back()->with('success', 'Deal created successfully');
    }

    public function updateDeal(Request $request, int $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'value' => 'required|numeric|min:0',
            'stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost',
            'probability' => 'required|integer|min:0|max:100',
            'expected_close_date' => 'required|date',
            'contact_id' => 'required|exists:contacts,id',
            'company_id' => 'required|exists:companies,id',
            'assigned_to' => 'required|exists:users,id',
        ], [
            'title.required' => 'Deal title is required.',
            'description.required' => 'Description is required.',
            'value.required' => 'Value is required.',
            'stage.required' => 'Stage is required.',
            'probability.required' => 'Probability is required.',
            'expected_close_date.required' => 'Close date is required.',
            'contact_id.required' => 'Please select a contact.',
            'company_id.required' => 'Please select a company.',
            'assigned_to.required' => 'Please assign this deal to a user.',
        ]);

        $this->dealService->updateDeal($id, $data);
        return redirect()->back()->with('success', 'Deal updated successfully');
    }

    public function destroyDeal(int $id)
    {
        $this->dealService->deleteDeal($id);
        return redirect()->back()->with('success', 'Deal deleted successfully');
    }

    // ─── Tasks ──────────────────────────────────────────
    public function storeTask(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'required|date',
            'assigned_to' => 'required|exists:users,id',
        ], [
            'title.required' => 'Task title is required.',
            'description.required' => 'Description is required.',
            'status.required' => 'Status is required.',
            'status.in' => 'Please select a valid status.',
            'priority.required' => 'Priority is required.',
            'priority.in' => 'Please select a valid priority.',
            'due_date.required' => 'Due date is required.',
            'due_date.date' => 'Please enter a valid date.',
            'assigned_to.required' => 'Please assign this task to a user.',
            'assigned_to.exists' => 'Selected user does not exist.',
        ]);

        $data['created_by'] = $request->user()->id;
        $this->taskService->createTask($data);
        return redirect()->back()->with('success', 'Task created successfully');
    }

    public function updateTask(Request $request, int $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'required|date',
            'assigned_to' => 'required|exists:users,id',
        ], [
            'title.required' => 'Task title is required.',
            'description.required' => 'Description is required.',
            'status.required' => 'Status is required.',
            'priority.required' => 'Priority is required.',
            'due_date.required' => 'Due date is required.',
            'assigned_to.required' => 'Please assign this task to a user.',
        ]);

        $this->taskService->updateTask($id, $data);
        return redirect()->back()->with('success', 'Task updated successfully');
    }

    public function destroyTask(int $id)
    {
        $this->taskService->deleteTask($id);
        return redirect()->back()->with('success', 'Task deleted successfully');
    }

    public function completeTask(int $id)
    {
        $task = \App\Models\Task::findOrFail($id);
        $this->taskService->completeTask($task);
        return redirect()->back()->with('success', 'Task completed');
    }
}
