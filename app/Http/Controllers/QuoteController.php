<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuoteRequest;
class QuoteController extends Controller
{
    public function create()
    {
        return view('pages.quote');
    }

    public function store(Request $request)
    {
        $quote = QuoteRequest::create($request->all());

        return redirect()->away(
            "https://wa.me/254705549257?text=" .
            urlencode("New Quote Request from {$quote->name}, Phone: {$quote->phone}")
        );
    }
}
