<?php

namespace App\Services;

use App\Repositories\Interfaces\LeadRepositoryInterface;
use App\Models\Lead;
use Illuminate\Support\Facades\Cache;

class LeadService
{
    public function __construct(
        private LeadRepositoryInterface $leadRepository,
        private AiService $aiService
    ) {}

    public function getAllLeads(int $perPage = 15)
    {
        return $this->leadRepository->paginate($perPage);
    }

    public function getLeadById(int $id)
    {
        return Lead::with(['assignedUser', 'contact', 'company', 'notes.user', 'attachments', 'tasks', 'deals'])->findOrFail($id);
    }

    public function createLead(array $data): Lead
    {
        $lead = $this->leadRepository->create($data);

        // Calculate AI lead score
        $score = $this->aiService->calculateLeadScore($lead);
        $lead->update(['ai_score' => $score]);

        $this->clearLeadCache();

        return $lead->fresh(['assignedUser', 'contact', 'company']);
    }

    public function updateLead(int $id, array $data): Lead
    {
        $lead = $this->leadRepository->update($id, $data);

        // Recalculate AI score
        $score = $this->aiService->calculateLeadScore($lead);
        $lead->update(['ai_score' => $score]);

        $this->clearLeadCache();

        return $lead->fresh(['assignedUser', 'contact', 'company']);
    }

    public function deleteLead(int $id): bool
    {
        $result = $this->leadRepository->delete($id);
        $this->clearLeadCache();
        return $result;
    }

    public function updateLeadStatus(Lead $lead, string $newStatus): Lead
    {
        if (!$lead->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException("Cannot transition from {$lead->status} to {$newStatus}");
        }

        $lead->update(['status' => $newStatus]);

        if (in_array($newStatus, ['won', 'lost'])) {
            $lead->update(['last_contacted_at' => now()]);
        }

        $this->clearLeadCache();

        return $lead->fresh();
    }

    public function assignLead(Lead $lead, int $userId): Lead
    {
        $lead->update(['assigned_to' => $userId]);
        $this->clearLeadCache();
        return $lead->fresh(['assignedUser']);
    }

    public function getLeadsByStatus(string $status, int $perPage = 15)
    {
        return $this->leadRepository->getByStatus($status, $perPage);
    }

    public function getLeadsByUser(int $userId, int $perPage = 15)
    {
        return $this->leadRepository->getByAssignedUser($userId, $perPage);
    }

    public function getPipelineStats(): array
    {
        return Cache::remember('lead_pipeline_stats', 300, function () {
            return $this->leadRepository->getPipelineStats();
        });
    }

    private function clearLeadCache(): void
    {
        Cache::forget('lead_pipeline_stats');
        Cache::forget('dashboard_stats');
    }
}
