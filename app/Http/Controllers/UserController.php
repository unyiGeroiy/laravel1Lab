<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('seasons')->orderBy('name')->get();

        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        $users = User::orderBy('name')->get();
        $index = $users->search(fn ($item) => $item->is($user));

        $prev = $users->get($index - 1);
        $next = $users->get($index + 1);

        $seasons = $user->seasons()->with('user')->orderBy('premiere_date')->get();

        $trashed = Gate::allows('view-trashed-seasons', $user)
            ? $user->seasons()->onlyTrashed()->latest('deleted_at')->get()
            : collect();

        return view('users.show', compact('user', 'prev', 'next', 'seasons', 'trashed'));
    }
}