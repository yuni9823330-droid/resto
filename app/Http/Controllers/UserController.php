<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $users = User::query()->select(['id', 'name', 'username', 'email', 'role', 'is_active', 'created_at']);

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('role_badge', function ($row) {
                    $map = [
                        'admin' => '<span class="badge bg-danger">Admin</span>',
                        'kasir' => '<span class="badge bg-primary">Kasir</span>',
                        'koki' => '<span class="badge bg-warning text-dark">Koki</span>',
                        'pelayan' => '<span class="badge bg-info text-dark">Pelayan</span>',
                    ];

                    return $map[$row->role] ?? '<span class="badge bg-secondary">'.$row->role.'</span>';
                })
                ->addColumn('status_badge', fn ($row) => $row->is_active
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Nonaktif</span>'
                )
                ->addColumn('actions', function ($row) {
                    return '
                        <a href="'.route('admin.users.edit', $row->id).'" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    ';
                })
                ->rawColumns(['role_badge', 'status_badge', 'actions'])
                ->make(true);
        }

        return view('admin.users.index');
    }

    public function create()
    {
        $roles = User::ROLES;

        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        User::create([
            'is_active' => true,
            ...$request->validated(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = User::ROLES;

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        // Jangan update password jika tidak diisi
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Cegah admin menonaktifkan atau mengubah role diri sendiri
        if ($user->id === auth()->id()) {
            $data['is_active'] = true;
            $data['role'] = auth()->user()->role;
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }
}
