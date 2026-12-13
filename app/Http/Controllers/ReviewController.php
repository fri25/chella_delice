<?php

namespace App\Http\Controllers;

use App\Enums\ReviewStatus;
use App\Http\Requests\ReviewForm;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('pages.reviews', [
            'reviews' => Review::published()->paginate(20),
            'average' => round((float) Review::where('status', ReviewStatus::Approved)->avg('rating'), 1),
        ]);
    }

    /** Les avis sont publiés après validation dans le back-office. */
    public function store(ReviewForm $request): RedirectResponse
    {
        Review::create([...$request->safe()->except('website'), 'status' => ReviewStatus::Pending]);

        return back()->with('status', 'Merci pour votre avis ! Il sera publié après validation.');
    }
}
