<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpsertCompanyRequest;
use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpsertCompanyController extends Controller
{
    /**
     * Handle POST /api/company - create or update a company, versioning its data.
     *
     * @param UpsertCompanyRequest $request
     *
     * @return JsonResponse
     *
     * @throws ValidationException|\Throwable
     */
    public function __invoke(UpsertCompanyRequest $request): JsonResponse
    {
        $data = $request->validated();

        $company = Company::where('edrpou', $data['edrpou'])->first();

        if (! $company) {
            [$company, $version] = DB::transaction(function () use ($data) {
                $company = Company::create($data);

                return [$company, $company->recordVersion()];
            });

            return response()->json([
                'status' => 'created',
                'company_id' => $company->id,
                'version' => $version->version_number,
            ]);
        }

        if (! $company->hasChangedAttributes($data)) {
            return response()->json([
                'status' => 'duplicate',
                'company_id' => $company->id,
                'version' => $company->latestVersionNumber(),
            ]);
        }

        $version = DB::transaction(function () use ($company, $data) {
            $company->update($data);

            return $company->recordVersion();
        });

        return response()->json([
            'status' => 'updated',
            'company_id' => $company->id,
            'version' => $version->version_number,
        ]);
    }
}
