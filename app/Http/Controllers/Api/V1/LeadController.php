<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeadRequest;
use App\Http\Requests\UpdateLeadRequest;
use App\Http\Resources\LeadResource;
use App\Http\Resources\LeadNoteResource;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Services\LeadService;
use App\Services\AiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LeadController extends Controller
{
    public function __construct(
        private LeadService $leadService,
        private AiService $aiService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->input('per_page', 15);

        if ($request->has('status')) {
            $leads = $this->leadService->getLeadsByStatus($request->status, $perPage);
        } elseif ($request->has('assigned_to')) {
            $leads = $this->leadService->getLeadsByUser($request->assigned_to, $perPage);
        } else {
            $leads = $this->leadService->getAllLeads($perPage);
        }

        return LeadResource::collection($leads);
    }

    public function store(StoreLeadRequest $request): JsonResponse
    {
        $lead = $this->leadService->createLead($request->validated());

        return response()->json([
            'message' => 'Lead created successfully',
            'data' => new LeadResource($lead),
        ], 201);
    }

    public function show(int $id): LeadResource
    {
        $lead = $this->leadService->getLeadById($id);
        return new LeadResource($lead);
    }

    public function update(UpdateLeadRequest $request, int $id): JsonResponse
    {
        $lead = $this->leadService->updateLead($id, $request->validated());

        return response()->json([
            'message' => 'Lead updated successfully',
            'data' => new LeadResource($lead),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->leadService->deleteLead($id);

        return response()->json(['message' => 'Lead deleted successfully']);
    }

    public function updateStatus(Request $request, Lead $lead): JsonResponse
    {
        $request->validate(['status' => 'required|in:new,contacted,qualified,proposal,won,lost']);

        try {
            $lead = $this->leadService->updateLeadStatus($lead, $request->status);
            return response()->json([
                'message' => 'Lead status updated',
                'data' => new LeadResource($lead),
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function assign(Request $request, Lead $lead): JsonResponse
    {
        $request->validate(['assigned_to' => 'required|exists:users,id']);

        $lead = $this->leadService->assignLead($lead, $request->assigned_to);

        return response()->json([
            'message' => 'Lead assigned successfully',
            'data' => new LeadResource($lead),
        ]);
    }

    public function addNote(Request $request, Lead $lead): JsonResponse
    {
        $request->validate(['content' => 'required|string']);

        $sentiment = $this->aiService->analyzeSentiment($request->content);

        $note = $lead->notes()->create([
            'user_id' => $request->user()->id,
            'content' => $request->content,
            'sentiment' => $sentiment,
        ]);

        // Update last contacted timestamp
        $lead->update(['last_contacted_at' => now()]);

        // Recalculate AI score
        $score = $this->aiService->calculateLeadScore($lead->fresh());
        $lead->update(['ai_score' => $score]);

        return response()->json([
            'message' => 'Note added successfully',
            'data' => new LeadNoteResource($note->load('user')),
        ], 201);
    }

    public function pipeline(): JsonResponse
    {
        $stats = $this->leadService->getPipelineStats();

        return response()->json(['data' => $stats]);
    }

    public function aiScore(Lead $lead): JsonResponse
    {
        $score = $this->aiService->calculateLeadScore($lead);
        $lead->update(['ai_score' => $score]);

        return response()->json([
            'lead_id' => $lead->id,
            'ai_score' => $score,
        ]);
    }

    public function aiFollowUpEmail(Lead $lead): JsonResponse
    {
        $email = $this->aiService->generateFollowUpEmail($lead);

        return response()->json(['data' => $email]);
    }

    public function aiSummary(Lead $lead): JsonResponse
    {
        $summary = $this->aiService->summarizeNotes($lead);

        return response()->json(['data' => ['summary' => $summary]]);
    }
}
