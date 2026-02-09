<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CompanyController extends Controller
{
    public function __construct(private CompanyService $companyService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->input('per_page', 15);

        if ($request->has('search')) {
            $companies = $this->companyService->searchCompanies($request->search, $perPage);
        } else {
            $companies = $this->companyService->getAllCompanies($perPage);
        }

        return CompanyResource::collection($companies);
    }

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $company = $this->companyService->createCompany($request->validated());

        return response()->json([
            'message' => 'Company created successfully',
            'data' => new CompanyResource($company),
        ], 201);
    }

    public function show(int $id): CompanyResource
    {
        return new CompanyResource($this->companyService->getCompanyById($id));
    }

    public function update(StoreCompanyRequest $request, int $id): JsonResponse
    {
        $company = $this->companyService->updateCompany($id, $request->validated());

        return response()->json([
            'message' => 'Company updated successfully',
            'data' => new CompanyResource($company),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->companyService->deleteCompany($id);
        return response()->json(['message' => 'Company deleted successfully']);
    }
}
