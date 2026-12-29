<?php

namespace App\Http\Controllers\App;

use App\Consts\HttpCode;
use App\Http\Controllers\Controller;
use App\Http\Requests\App\UserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    /**
     * Visible user data
     *
     * @var array
     */
    private array $visibleData = ['id', 'name', 'email', 'active'];

    /**
     * Users list.
     *
     * @param Request $request The request data.
     */
    public function __invoke(Request $request): JsonResponse|View
    {
        $users = User::query()
            ->select(['id', 'name', 'email', 'active'])
            ->when($request->filled('name'), fn ($query) =>
                $query->where('name', 'like', '%' . $request->name . '%')
            )->when($request->filled('email'), fn ($query) =>
                $query->where('email', 'like', '%' . $request->email . '%')
            )->when($request->filled('active'), fn ($query) =>
                $query->where('active', $request->active)
            )->orderBy(
                $this->orderColumn($request, ['id', 'name'], 'id'),
                $this->orderDirection($request)
            )->paginate($this->perPage($request));

        return $request->expectsJson() ? response()->json($users) : view('app.users');
    }

    /**
     * The user data endpoint
     *
     * @param Request $request The request data
     * @param User $user The user record
     */
    public function edit(Request $request, User $user): JsonResponse|View
    {
        return $request->expectsJson()
            ? response()->json($user->only($this->visibleData))
            : view('app.users');
    }

    /**
     * Store the user request data
     *
     * @param UserRequest $request The validated request data
     */
    public function store(UserRequest $request): JsonResponse
    {
        $user = User::create([
            ...$request->validated(),
            'password' => str()->random(40),
        ]);

        return $this->redirect('app.users.edit', $user->id, HttpCode::Created);
    }

    /**
     * Updates the user record
     *
     * @param UserRequest $request The validated request data
     * @param User $user The user record
     */
    public function update(UserRequest $request, User $user): JsonResponse
    {
        $user->update($request->validated());

        return response()->json($user->only($this->visibleData));
    }

    /**
     * Deletes the user record
     *
     * @param User $user The user record
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return $this->redirect('app.users.index');
    }

    /**
     * Paginated access log for a user
     *
     * @param Request $request The request data
     * @param User $user The user record
     */
    public function accessLog(Request $request, User $user): JsonResponse
    {
        $logs = $user->accessLogs()
            ->select(['id', 'user_id', 'ip_address', 'accessed_at'])
            ->latest('accessed_at')
            ->paginate($this->perPage($request));

        return response()->json($logs);
    }
}
