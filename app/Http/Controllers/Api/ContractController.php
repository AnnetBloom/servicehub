<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContractRequest;
use App\Models\Contract;
use App\Http\Resources\ContractResource;

class ContractController extends Controller
{
    public function store(ContractRequest $request)
    {
        // Create the contract using the validated data
        $contract = Contract::create($request->validated());

        $contract->load('company');

        return new ContractResource($contract);
    }
}
