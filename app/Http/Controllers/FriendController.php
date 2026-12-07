<?php

namespace App\Http\Controllers;

use App\Events\FriendAdded;
use App\Models\User;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    public function store(Request $request, User $user)
    {
        if ($request->user()->isNot($user)) {
            $request->user()->friends()->syncWithoutDetaching([$user->id]);

            FriendAdded::dispatch($request->user(), $user);
        }

        return back();
    }

    public function destroy(Request $request, User $user)
    {
        $request->user()->friends()->detach($user->id);
        $user->friends()->detach($request->user()->id);

        return back();
    }
}
