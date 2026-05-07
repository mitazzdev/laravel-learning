<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientProjectRequest;
use App\Http\Requests\UpdateClientProjectRequest;
use App\Models\ClientProject;
use Illuminate\Http\JsonResponse;

class ClientProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = ClientProject::query()
            ->latest()
            ->get();

        return response()->json([
            'data' => $projects,
        ]);
    }

    public function store(StoreClientProjectRequest $request): JsonResponse
    {
        $project = ClientProject::create($request->validated());

        return response()->json([
            'data' => $project,
        ], 201);
    }

    public function show(ClientProject $clientProject): JsonResponse
    {
        return response()->json([
            'data' => $clientProject,
        ]);
    }

    public function update(UpdateClientProjectRequest $request, ClientProject $clientProject): JsonResponse
    {
        $clientProject->update($request->validated());

        return response()->json([
            'data' => $clientProject->fresh(),
        ]);
    }

    public function destroy(ClientProject $clientProject): JsonResponse
    {
        $clientProject->delete();

        return response()->json(status: 204);
    }
}
