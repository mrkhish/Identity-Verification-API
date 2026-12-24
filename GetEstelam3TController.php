<?php

namespace App\Http\Controllers;

use App\Exceptions\SabteahvalException;
use App\Http\Requests\EstelamRequest;
use App\Services\Sabteahval\GetEstelam3TService;
use Illuminate\Http\JsonResponse;

class GetEstelam3TController extends Controller
{
    public function __invoke(EstelamRequest $request, GetEstelam3TService $service): JsonResponse
    {
        try {
            $result = $service->fetchFromArray($request->validated());
        } catch (SabteahvalException $e) {
            return response()->json([
                'ok'          => false,
                'status_code' => $e->getStatusCode(),
                'message'     => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'ok'               => true,
            'result'           => $result->result,
            'message'          => $result->message,
            'is_deceased'      => $result->isDeceased(),
            'death_status'     => $result->deathStatus,
            'death_date'       => $result->deathDate,
            'exceptions'       => $result->exceptions(),
            'conversation_id'  => $result->conversationId,
            'signature'        => $result->signature,
            'person'           => [
                'nin'                => $result->nin,
                'name'               => $result->nameDecoded(),
                'family'             => $result->familyDecoded(),
                'father_name'        => $result->fatherNameDecoded(),
                'birth_date'         => $result->birthDate,
                'gender'             => $result->gender,
                'shenasname_no'      => $result->shenasnameNo(),
                'shenasname_serial'  => $result->shenasnameSerial(),
                'office_name'        => $result->officeNameDecoded(),
                'office_code'        => $result->officeCode(),
            ],
        ]);
    }
}
