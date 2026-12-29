<?php

// Tujuan file: kelola pengguna (UC-59).

namespace App\Http\Controllers\Admin;

use App\Enums\UserStatus;
use App\Exceptions\BusinessException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReasonRequest;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function __construct(private AuditLogService $audit)
    {
    }

    /** Daftar pengguna. Peran "seller" berarti pelanggan yang memiliki toko. */
    public function index(Request $request): View
    {
        $users = User::with('store')->withCount('orders')
            ->when($request->query('role'), fn ($q, $role) => $role === 'seller' ? $q->has('store') : $q->where('role', $role))
            ->when(UserStatus::tryFrom((string) $request->query('status')), fn ($q, $status) => $q->where('status', $status))
            ->when($request->query('q'), fn ($q, $key) => $q->where(fn ($w) => $w->where('name', 'like', "%{$key}%")->orWhere('email', 'like', "%{$key}%")))
            ->latest('id')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /** Detail pengguna. */
    public function show(User $user): View
    {
        return view('admin.users.show', ['user' => $user->load(['store', 'addresses'])->loadCount(['orders', 'reviews']), 'orders' => $user->orders()->with('store')->latest()->limit(8)->get()]);
    }

    /** Tangguhkan akun. */
    public function suspend(ReasonRequest $request, User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            throw new BusinessException('Akun admin tidak dapat ditangguhkan.');
        }
        $user->forceFill(['status' => UserStatus::SUSPENDED, 'suspend_reason' => $request->validated('reason')])->save();
        $this->audit->record('user.suspended', $user, ['status' => 'active'], ['status' => 'suspended', 'reason' => $request->validated('reason')]);

        return back()->with('success', 'Akun ditangguhkan.');
    }

    /** Aktifkan kembali akun. */
    public function activate(User $user): RedirectResponse
    {
        $user->forceFill(['status' => UserStatus::ACTIVE, 'suspend_reason' => null])->save();
        $this->audit->record('user.activated', $user, ['status' => 'suspended'], ['status' => 'active']);

        return back()->with('success', 'Akun diaktifkan.');
    }
}
