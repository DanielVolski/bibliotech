<?php

namespace App\Http\Controllers;

use App\Http\Filters\BaseQueryFilter;
use App\Http\Requests\Users\GetUserFormRequest;
use App\Http\Requests\Users\UserFormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function getAll(GetUserFormRequest $request): JsonResponse {
        $filters = $request->validated();

        $userQueryFilter = new BaseQueryFilter(User::query(), 20);

        $users = $userQueryFilter->apply($filters)->get();

        return response()->json($users, Response::HTTP_OK);
    }

    public function get(int $id): JsonResponse {
        $user = User::find($id);

        if (! $user) {
            return response()->json('', 404);
        }

        return response()->json($user);
    }

    public function create(UserFormRequest $request): JsonResponse {
        $validated = $request->validated();

        $validated['role'] = 'reader';

        $user = User::create($validated);

        return response()->json($user);
    }

    public function update(UserFormRequest $request, int $id): JsonResponse {
        $user = User::find($id);

        if ($user) {
            $user->update($request->validated());
            return response()->json($user);
        }

        return response()->json(
            ["message" => "User with $id was not found"],
            Response::HTTP_NOT_FOUND
        );
    }

    public function delete(int $id): Response {
        $user = User::find($id);

        if ($user) {
            $user->delete();
        }

        return response("", Response::HTTP_NO_CONTENT);
    }

    public function login(Request $request): JsonResponse {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string']
        ]);

        $user = User::where('email', '=', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }

    public function logout(Request $request): Response {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
