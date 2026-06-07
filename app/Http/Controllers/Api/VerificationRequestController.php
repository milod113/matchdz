<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewVerificationRequest;
use App\Http\Requests\StoreVerificationRequest;
use App\Http\Resources\VerificationRequestResource;
use App\Models\VerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VerificationRequestController extends Controller
{
    public function store(StoreVerificationRequest $request): JsonResponse
    {
        $verificationRequest = VerificationRequest::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        $request->user()->update([
            'verification_status' => 'pending',
            'verification_badge' => null,
        ]);

        $verificationRequest->load('user');

        return response()->json([
            'message' => 'Demande de vérification soumise avec succès.',
            'data' => VerificationRequestResource::make($verificationRequest)->resolve(),
        ], 201);
    }

    public function mine(Request $request): JsonResponse
    {
        $requests = $request->user()
            ->verificationRequests()
            ->latest()
            ->get();

        return response()->json([
            'data' => VerificationRequestResource::collection($requests),
        ]);
    }

    public function index(): JsonResponse
    {
        $requests = VerificationRequest::with(['user', 'reviewer'])
            ->latest()
            ->paginate(20);

        return response()->json(VerificationRequestResource::collection($requests)->response()->getData(true));
    }

    public function review(ReviewVerificationRequest $request, VerificationRequest $verificationRequest): JsonResponse
    {
        $verificationRequest->update([
            'status' => $request->status,
            'review_note' => $request->input('review_note'),
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $verificationRequest->user()->update([
            'is_verified_player' => $request->status === 'approved',
            'verification_status' => $request->status,
            'verification_badge' => $request->status === 'approved' ? 'verified_player' : null,
            'verified_at' => $request->status === 'approved' ? now() : null,
        ]);

        $verificationRequest->load(['user', 'reviewer']);

        return response()->json([
            'message' => 'Demande de vérification traitée avec succès.',
            'data' => VerificationRequestResource::make($verificationRequest)->resolve(),
        ]);
    }
}
