<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can('posts.view'), 403);
        return view('posts.index');
    }

    public function create()
    {
        abort_unless(auth()->user()->can('posts.create'), 403);
        return view('posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('posts.create'), 403);
        // Simulasi simpan
        return redirect()->route('posts.index')->with('success', 'Post berhasil dibuat.');
    }

    public function edit($id)
    {
        abort_unless(auth()->user()->can('posts.edit'), 403);
        return view('posts.edit', ['id' => $id]);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        abort_unless(auth()->user()->can('posts.edit'), 403);
        return redirect()->route('posts.index')->with('success', 'Post berhasil diperbarui.');
    }

    public function destroy($id): RedirectResponse
    {
        abort_unless(auth()->user()->can('posts.delete'), 403);
        return redirect()->route('posts.index')->with('success', 'Post berhasil dihapus.');
    }
}

