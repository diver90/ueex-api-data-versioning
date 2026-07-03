<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class GetCompanyVersionsController extends Controller
{
    /**
     * Handle GET /api/company/{edrpou}/versions - get company versions.
     *
     * @param string $edrpou
     *
     * @return JsonResponse
     *
     * @throws ValidationException|\Throwable
     */
    public function __invoke(string $edrpou): JsonResponse
    {
        if (! $company = Company::where('edrpou', $edrpou)->first()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Company not found',
            ], 404);
        };

        $company->load('versions');

        return response()->json(
            $company->versions()->get([
                'version_number',
                'name',
                'edrpou',
                'address',
                'created_at',
            ])
        );
    }
}
