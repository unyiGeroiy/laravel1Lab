<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeasonRequest;
use App\Models\Season;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Illuminate\Http\Request;

class SeasonController extends Controller
{
    public function index()
    {
        $seasons = Season::with('user')->orderBy('premiere_date')->get();

        return view('seasons.index', compact('seasons'));
    }

    public function create()
    {
        return view('seasons.form', ['season' => new Season]);
    }

    public function store(SeasonRequest $request)
    {
        $data = $request->validated();
        $data['image_path'] = $this->saveImage($request->file('image'));

        $request->user()->seasons()->create($data);

        return redirect()->route('seasons.index');
    }

    public function show(Request $request, Season $season)
    {
        $season->load('comments.user');

        $friendIds = $request->user() ? $request->user()->friends()->pluck('users.id') : collect();

        return view('seasons.show', compact('season', 'friendIds'));
    }

    public function edit(Season $season)
    {
        Gate::authorize('update-season', $season);

        return view('seasons.form', compact('season'));
    }

    public function update(SeasonRequest $request, Season $season)
    {
        Gate::authorize('update-season', $season);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteImage($season->image_path);
            $data['image_path'] = $this->saveImage($request->file('image'));
        }

        $season->update($data);

        return redirect()->route('seasons.index');
    }

    public function destroy(Season $season)
    {
        Gate::authorize('delete-season', $season);

        $season->delete();

        return redirect()->route('users.show', $season->user->username);
    }

    public function restore(Season $season)
    {
        $season->restore();

        return back();
    }

    public function forceDelete(Season $season)
    {
        $this->deleteImage($season->image_path);
        $season->forceDelete();

        return back();
    }

    private function saveImage(UploadedFile $file): string
    {
        $path = 'seasons/' . Str::uuid() . '.jpg';

        $image = ImageManager::gd()
            ->read($file->getRealPath())
            ->scaleDown(width: 600);

        Storage::disk('public')->put($path, (string) $image->toJpeg(85));

        return $path;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'seasons/')) {
            Storage::disk('public')->delete($path);
        }
    }
}