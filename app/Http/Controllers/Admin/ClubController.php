<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClubController extends Controller
{
    public function index()
    {
        return view('admin.clubs.index', ['clubs' => Club::withCount('events')->orderBy('name')->paginate(10)]);
    }

    public function create()
    {
        return view('admin.clubs.form', ['club' => new Club]);
    }

    public function store(Request $request)
    {
        Club::create($this->validated($request, new Club));

        return redirect()->route('admin.clubs.index')->with('status', 'UKM ditambahkan.');
    }

    public function edit(Club $club)
    {
        return view('admin.clubs.form', compact('club'));
    }

    public function update(Request $request, Club $club)
    {
        $club->update($this->validated($request, $club));

        return redirect()->route('admin.clubs.index')->with('status', 'UKM diperbarui.');
    }

    public function destroy(Club $club)
    {
        $club->delete();

        return back()->with('status', 'UKM dihapus.');
    }

    private function validated(Request $request, Club $club): array
    {
        // Slug dibuat otomatis dari nama, lalu dicek keunikannya
        $request->merge(['slug' => Str::slug((string) $request->input('name'))]);

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', Rule::unique('clubs', 'slug')->ignore($club->id)],
            'category' => ['required', Rule::in(Club::CATEGORIES)],
            'description' => ['required', 'string'],
            'leader' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:255'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'logo_url' => ['nullable', 'url:http,https', 'max:500'],
        ], ['slug.unique' => 'Nama UKM sudah dipakai.']);
    }
}
