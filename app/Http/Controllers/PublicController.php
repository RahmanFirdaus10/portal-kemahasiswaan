<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\ClubEvent;
use App\Models\Post;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'news' => Post::where('type', 'berita')->latest('published_at')->take(3)->get(),
            'announcements' => Post::where('type', 'pengumuman')->latest('published_at')->take(4)->get(),
            'clubs' => Club::orderBy('name')->take(6)->get(),
            'events' => ClubEvent::with('club')->upcoming()->take(4)->get(),
        ]);
    }

    public function clubs(Request $request)
    {
        $search = $request->string('q')->trim()->toString();
        $category = $request->string('kategori')->toString();

        $clubs = Club::query()
            // LOWER() agar pencarian tidak peka huruf besar, di MySQL maupun PostgreSQL
            ->when($search !== '', fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower($search).'%']))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('public.clubs', compact('clubs', 'search', 'category'));
    }

    public function club(Club $club)
    {
        $events = $club->events()->upcoming()->get();

        return view('public.club', compact('club', 'events'));
    }

    public function events(Request $request)
    {
        $clubId = $request->integer('ukm');

        $events = ClubEvent::with('club')
            ->upcoming()
            ->when($clubId, fn ($q) => $q->where('club_id', $clubId))
            ->paginate(10)
            ->withQueryString();

        $clubs = Club::orderBy('name')->get();

        return view('public.events', compact('events', 'clubs', 'clubId'));
    }

    public function post(Post $post)
    {
        return view('public.post', compact('post'));
    }
}
