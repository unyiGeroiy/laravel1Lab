<?php

namespace App\Http\Controllers;

use App\Models\Season;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Season $season)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $season->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        return redirect()->route('seasons.show', $season);
    }
}
