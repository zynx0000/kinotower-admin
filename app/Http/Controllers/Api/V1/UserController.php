<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends ApiController
{
    public function show(Request $request, int $userId): JsonResponse
    {
        if ($response = $this->ensureOwnAccount($request, $userId)) {
            return $response;
        }

        $user = User::query()
            ->with('gender:id,name')
            ->withCount(['reviews', 'ratings'])
            ->find($userId);

        if (! $user) {
            return $this->notFound('User not found');
        }

        return response()->json([
            'id' => $user->id,
            'fio' => $user->fio,
            'email' => $user->email,
            'birthday' => $user->birthday?->format('Y-m-d'),
            'gender' => [
                'id' => $user->gender->id,
                'name' => $user->gender->name,
            ],
            'reviewCount' => (int) $user->reviews_count,
            'ratingCount' => (int) $user->ratings_count,
        ]);
    }

    public function update(Request $request, int $userId): JsonResponse
    {
        if ($response = $this->ensureOwnAccount($request, $userId)) {
            return $response;
        }

        $user = User::query()->find($userId);
        if (! $user) {
            return $this->notFound('User not found');
        }

        $data = $request->validate([
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'string', 'email', 'min:4', 'max:50', Rule::unique('users', 'email')->ignore($user->id)],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', 'exists:genders,id'],
        ]);

        $user->update($data);

        return response()->json(['status' => 'success']);
    }

    public function destroy(Request $request, int $userId): JsonResponse
    {
        if ($response = $this->ensureOwnAccount($request, $userId)) {
            return $response;
        }

        $user = User::query()->find($userId);
        if (! $user) {
            return $this->notFound('User not found');
        }

        $request->user()->currentAccessToken()?->delete();
        $user->delete();

        return response()->json(null, 204);
    }

    private function ensureOwnAccount(Request $request, int $userId): ?JsonResponse
    {
        if ((int) $request->user()->getAuthIdentifier() !== $userId) {
            return $this->notFound('User not found');
        }

        return null;
    }
}
