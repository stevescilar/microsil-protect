<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupportTicket;

class SupportController extends Controller
{
    public function create()
    {
        return view('pages.support');
    }

    public function store(Request $request)
    {
        SupportTicket::create($request->all());

        return back()->with('success', 'Ticket submitted successfully');
    }
}
