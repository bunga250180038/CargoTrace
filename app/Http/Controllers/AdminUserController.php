<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /**
     * Menampilkan seluruh akun pengguna.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $pengguna = $query->latest()->paginate(10)->withQueryString();

        $totalPengguna = User::count();
        $totalAdmin = User::where('role', 'ADMIN')->count();
        $totalOperator = User::where('role', 'OPERATOR')->count();
        $totalCustomer = User::where('role', 'CUSTOMER')->count();

        return view('admin.pengguna.index', compact(
            'pengguna',
            'totalPengguna',
            'totalAdmin',
            'totalOperator',
            'totalCustomer'
        ));
    }

    /**
     * Menampilkan formulir tambah pengguna.
     */
    public function create()
    {
        return view('admin.pengguna.create');
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['ADMIN', 'OPERATOR', 'CUSTOMER'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        $this->catatAktivitas(
            'CREATE_USER',
            $user,
            'Administrator menambahkan pengguna ' . $user->name,
            null,
            $user->only(['name', 'email', 'role'])
        );

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit pengguna.
     */
    public function edit(User $pengguna)
    {
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, User $pengguna)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($pengguna->id),
            ],
            'role' => ['required', Rule::in(['ADMIN', 'OPERATOR', 'CUSTOMER'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $dataLama = $pengguna->only(['name', 'email', 'role']);

        $pengguna->name = $validated['name'];
        $pengguna->email = $validated['email'];
        $pengguna->role = $validated['role'];

        if (!empty($validated['password'])) {
            $pengguna->password = Hash::make($validated['password']);
        }

        $pengguna->save();

        $this->catatAktivitas(
            'UPDATE_USER',
            $pengguna,
            'Administrator memperbarui pengguna ' . $pengguna->name,
            $dataLama,
            $pengguna->only(['name', 'email', 'role'])
        );

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        $dataLama = $pengguna->only(['name', 'email', 'role']);

        $this->catatAktivitas(
            'DELETE_USER',
            $pengguna,
            'Administrator menghapus pengguna ' . $pengguna->name,
            $dataLama,
            null
        );

        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * Menyimpan catatan aktivitas administrator.
     */
    private function catatAktivitas(
        string $aksi,
        User $target,
        string $deskripsi,
        ?array $dataLama = null,
        ?array $dataBaru = null
    ): void {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $aksi,
            'entity_type' => User::class,
            'entity_id' => $target->id,
            'description' => $deskripsi,
            'old_values' => $dataLama,
            'new_values' => $dataBaru,
            'ip_address' => request()->ip(),
        ]);
    }
}
