<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDealRequest;
use App\Http\Resources\DealResource;
use App\Services\DealService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DealController extends Controller
{
    public function __construct(private DealService $dealService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->input('per_page', 15);
        return DealResource::collection($this->dealService->getAllDeals($perPage));
    }

    public function store(StoreDealRequest $request): JsonResponse
    {
        $deal = $this->dealService->createDeal($request->validated());

        return response()->json([
            'message' => 'Deal created successfully',
            'data' => new DealResource($deal),
        ], 201);
    }

    public function show(int $id): DealResource
    {
        return new DealResource($this->dealService->getDealById($id));
    }

    public function update(StoreDealRequest $request, int $id): JsonResponse
    {
        $deal = $this->dealService->updateDeal($id, $request->validated());

        return response()->json([
            'message' => 'Deal updated successfully',
            'data' => new DealResource($deal),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->dealService->deleteDeal($id);
        return response()->json(['message' => 'Deal deleted successfully']);
    }

    public function pipeline(): JsonResponse
    {
        return response()->json(['data' => $this->dealService->getPipelineStats()]);
    }

    public function revenue(Request $request): JsonResponse
    {
        $year = $request->input('year', date('Y'));
        return response()->json(['data' => $this->dealService->getRevenueByMonth((int) $year)]);
    }
}
