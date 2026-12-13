<?php

namespace App\Http\Controllers;

use App\Events\QuoteRequested;
use App\Http\Requests\QuoteRequestForm;
use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Demande de devis : traiteur, petits fours, grandes quantités. */
class QuoteController extends Controller
{
    public function create(): View
    {
        return view('pages.quote');
    }

    public function store(QuoteRequestForm $request): RedirectResponse
    {
        QuoteRequested::dispatch(QuoteRequest::create($request->safe()->except('website')));

        return back()->with('status', 'Merci ! Nous vous recontactons très vite sur WhatsApp.');
    }
}
