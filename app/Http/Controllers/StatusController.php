<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index()
    {
        $statuses = Status::with('user')
            ->latest()
            ->get();

        return view('dashboard', compact('statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|max:280'
        ]);

        Status::create([
            'user_id' => auth()->id(),
            'content' => $request->content
        ]);

        return back();
    }
}