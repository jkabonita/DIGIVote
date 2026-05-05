<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\College;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = User::query()->with('college');
        
        // Search functionality
        if (request()->has('search') && !empty(request('search'))) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        
        // Filter by role
        if (request()->has('role') && !empty(request('role'))) {
            $query->where('role', request('role'));
        }
        
        // Filter by college
        if (request()->has('college') && !empty(request('college'))) {
            $query->where('college_id', request('college'));
        }
        
        // Filter by voting status
        if (request()->has('voted') && request('voted') !== '') {
            if (request('voted') === '1') {
                // Has voted
                $query->whereHas('votes');
            } elseif (request('voted') === '0') {
                // Hasn't voted
                $query->whereDoesntHave('votes');
            }
        }
        
        // Sorting
        $sortBy = request('sort_by', 'id');
        $sortOrder = request('sort_order', 'desc');
        
        $allowedSorts = ['id', 'username', 'name', 'email', 'student_id', 'role', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderByDesc('id');
        }
        
        $users = $query->paginate(50)->withQueryString();
        
        // Get colleges for filter dropdown
        $colleges = College::query()->orderBy('name')->get();
        
        return view('admin.users.index', compact('users', 'colleges'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $colleges = College::query()->orderBy('name')->get();
        return view('admin.users.create', compact('colleges'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['is_default_admin'] = (bool)($data['is_default_admin'] ?? false);

        User::query()->create($data);
        return redirect()->route('admin.users.index')->with('status', 'User created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('college');
        
        // Get user's votes grouped by election
        $votes = \App\Models\Vote::query()
            ->where('user_id', $user->id)
            ->with(['election', 'position', 'candidate.partyList', 'candidate.college'])
            ->orderByDesc('timestamp')
            ->get()
            ->groupBy('election_id');
        
        return view('admin.users.show', compact('user', 'votes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $colleges = College::query()->orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'colleges'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        if ($user->is_default_admin && $user->id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validated();
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($user->is_default_admin) {
            $data['role'] = 'admin';
        }

        $user->update($data);
        return redirect()->route('admin.users.index')->with('status', 'User updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->is_default_admin) {
            abort(403);
        }
        if ($user->id === auth()->id()) {
            abort(403);
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('status', 'User deleted.');
    }
}
