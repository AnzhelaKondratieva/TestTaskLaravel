<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class MovieController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        $movies = Movie::where('status', 'Show')->paginate(10);

        return view('frontend.movies.index', compact('movies'));
    }

    /**
     * @param $id
     * @return View
     */
    public function show($id): View
    {
        $movie = Movie::where('id', $id)->where('status', 'Show')->firstOrFail();

        $now = Carbon::now();
        $showTrailer = !($movie->watch_start && $movie->watch_end) || $now->between($movie->watch_start, $movie->watch_end);

        return view('frontend.movies.show', compact('movie', 'showTrailer'));
    }
}
