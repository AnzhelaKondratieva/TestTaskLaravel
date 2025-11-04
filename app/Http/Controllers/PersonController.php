<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        return view('admin.persons.index', [
            'persons' => Person::paginate(10)
        ]);
    }

    /**
     * @param Person $person
     * @return View
     */
    public function create(Person $person): View
    {
        $tags = Tag::all();

        return view('admin.persons.create', compact('tags'));
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:director,writer,actor,composer',
            'name_ua' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'photo' => 'nullable|image',
            'tags' => 'nullable|array',
        ]);

        if ($request->hasFile('photo')) {
            $validated['image'] = $request->file('photo')->store('persons', 'public');
        }

        $person = Person::create($validated);
        $person->tags()->sync($validated['tags'] ?? []);
        foreach ($person->tags as $tag) {
            $tag->recalculateUsageAttribute();
        }

        return redirect()->route('admin.persons.index');
    }

    /**
     * @param Person $person
     * @return View
     */
    public function edit(Person $person): View
    {
        $tags = Tag::all();
        return view('admin.persons.edit', compact('person', 'tags'));
    }

    /**
     * @param Request $request
     * @param Person $person
     * @return RedirectResponse
     */
    public function update(Request $request, Person $person): RedirectResponse
    {
        $validated = $request->validate([
            'role' => 'required|in:director,writer,actor,composer',
            'name_ua' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'photo' => 'nullable|image',
            'tags' => 'nullable|array',
        ]);

        if ($request->hasFile('photo')) {
            if ($person->photo && \Storage::disk('public')->exists($person->photo)) {
                \Storage::disk('public')->delete($person->photo);
            }
            $validated['image'] = $request->file('photo')->store('persons', 'public');
        }

        $person->update($validated);
        $person->tags()->sync($validated['tags'] ?? []);
        foreach ($person->tags as $tag) {
            $tag->recalculateUsageAttribute();
        }

        return redirect()->route('admin.persons.index');
    }

    /**
     * @param Person $person
     * @return RedirectResponse
     */
    public function destroy(Person $person): RedirectResponse
    {
        if ($person->image && \Storage::disk('public')->exists($person->image)) {
            \Storage::disk('public')->delete($person->image);
        }

        $tags = $person->tags;
        $person->tags()->detach();

        $person->delete();
        foreach ($tags as $tag) {
            $tag->recalculateUsageAttribute();
        }

        return redirect()->route('admin.persons.index');
    }

}
