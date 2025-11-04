<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Person;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        return view('admin.movies.index', [
            'movies' => Movie::orderBy('release_year', 'desc')->paginate(10)
        ]);
    }

    /**
     * @param Movie $movie
     * @return View
     */
    public function create(Movie $movie): View
    {
        $tags = Tag::all();
        $directors = Person::where('role', 'director')->get();
        $actors = Person::where('role', 'actor')->get();
        $writers = Person::where('role', 'writer')->get();
        $composers = Person::where('role', 'composer')->get();

        return view('admin.movies.create', compact('tags', 'directors', 'actors', 'writers', 'composers'));
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required',
            'title_ua' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ua' => 'nullable|string',
            'description_en' => 'nullable|string',
            'poster' => 'nullable|image',
            'screenshots.*' => 'nullable|image',
            'youtube_trailer_id' => 'nullable|string|max:255',
            'release_year' => 'nullable|integer',
            'tags' => 'nullable|array',
            'directors' => 'nullable|array',
            'actors' => 'nullable|array',
            'writers' => 'nullable|array',
            'composers' => 'nullable|array',
            'watch_start' => 'nullable|date',
            'watch_end' => 'nullable|date|after_or_equal:watch_start',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        if ($request->hasFile('screenshots')) {
            $screenshots = [];
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshots[] = $screenshot->store('screenshots', 'public');
            }
            $validated['screenshots'] = $screenshots;
        }

        $movie = Movie::create([
            'status' => $validated['status'],
            'title_ua' => $validated['title_ua'],
            'title_en' => $validated['title_en'],
            'description_ua' => $validated['description_ua'] ?? null,
            'description_en' => $validated['description_en'] ?? null,
            'poster' => $validated['poster'] ?? null,
            'screenshots' => $validated['screenshots'] ?? [],
            'youtube_trailer_id' => $validated['youtube_trailer_id'] ?? null,
            'release_year' => $validated['release_year'] ?? null,
            'watch_start' => $validated['watch_start'] ?? null,
            'watch_end' => $validated['watch_end'] ?? null,
        ]);

        if (!empty($validated['tags'])) {
            $movie->tags()->attach($validated['tags']);
        }
        foreach ($movie->tags as $tag) {
            $tag->recalculateUsageAttribute();
        }

        $roles = [
            'director' => $validated['directors'] ?? [],
            'actor' => $validated['actors'] ?? [],
            'writer' => $validated['writers'] ?? [],
            'composer' => $validated['composers'] ?? [],
        ];

        foreach ($roles as $role => $ids) {
            foreach ($ids as $personId) {
                $movie->persons()->attach($personId, ['role' => $role]);
            }
        }

        return redirect()->route('admin.movies.index');
    }

    /**
     * @param Movie $movie
     * @return View
     */
    public function edit(Movie $movie): View
    {
        $tags = Tag::all();
        $directors = Person::where('role', 'director')->get();
        $actors = Person::where('role', 'actor')->get();
        $writers = Person::where('role', 'writer')->get();
        $composers = Person::where('role', 'composer')->get();

        return view('admin.movies.edit', compact(
            'movie', 'tags', 'directors', 'actors', 'writers', 'composers'
        ));
    }

    /**
     * @param Request $request
     * @param Movie $movie
     * @return RedirectResponse
     */
    public function update(Request $request, Movie $movie): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required',
            'title_ua' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ua' => 'nullable|string',
            'description_en' => 'nullable|string',
            'poster' => 'nullable|image',
            'screenshots.*' => 'nullable|image',
            'youtube_trailer_id' => 'nullable|string|max:255',
            'release_year' => 'nullable|integer',
            'tags' => 'nullable|array',
            'directors' => 'nullable|array',
            'actors' => 'nullable|array',
            'writers' => 'nullable|array',
            'composers' => 'nullable|array',
            'watch_start' => 'nullable|date',
            'watch_end' => 'nullable|date|after_or_equal:watch_end',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        if ($request->hasFile('screenshots')) {
            $screenshots = [];
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshots[] = $screenshot->store('screenshots', 'public');
            }
            $validated['screenshots'] = $screenshots;
        }

        $movie->update($validated);
        $movie->tags()->sync($validated['tags'] ?? []);
        foreach ($movie->tags as $tag) {
            $tag->recalculateUsageAttribute();
        }
        $movie->persons()->detach();

        $roles = [
            'director' => $validated['directors'] ?? [],
            'actor' => $validated['actors'] ?? [],
            'writer' => $validated['writers'] ?? [],
            'composer' => $validated['composers'] ?? [],
        ];
        foreach ($roles as $role => $ids) {
            foreach ($ids as $personId) {
                $movie->persons()->attach($personId, ['role' => $role]);
            }
        }

        return redirect()->route('admin.movies.index');
    }

    /**
     * @param Movie $movie
     * @return RedirectResponse
     */
    public function destroy(Movie $movie): RedirectResponse
    {
        if ($movie->poster && \Storage::disk('public')->exists($movie->poster)) {
            \Storage::disk('public')->delete($movie->poster);
        }

        if ($movie->screenshots) {
            foreach ($movie->screenshots as $file) {
                if (\Storage::disk('public')->exists($file)) {
                    \Storage::disk('public')->delete($file);
                }
            }
        }
        $tags = $movie->tags;

        $movie->tags()->detach();
        $movie->persons()->detach();
        $movie->delete();

        foreach ($tags as $tag) {
            $tag->recalculateUsageAttribute();
        }

        return redirect()->route('admin.movies.index');
    }
}
