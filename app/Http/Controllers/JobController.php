<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function create()
    {
        abort_unless(auth()->user()->can('jobs.create'), 403);
        return view('jobs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('jobs.create'), 403);
        return redirect()->route('dashboard')->with('success', 'Loker berhasil dibuat.');
    }
}

