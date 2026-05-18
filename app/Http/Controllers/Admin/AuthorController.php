<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::withCount('articles')->latest()->get();
        return view('admin.authors.index', compact('authors'));
    }

    public function create()
    {
        return view('admin.authors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'nullable|email|max:150',
            'bio'   => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:1024',
        ]);
        $data['slug'] = Str::slug($data['name']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('authors', 'public');
        }

        Author::create($data);
        return redirect()->route('admin.autores.index')->with('success', 'Autor creado.');
    }

    public function edit(Author $autore)
    {
        return view('admin.authors.edit', compact('autore'));
    }

    public function update(Request $request, Author $autore)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'nullable|email|max:150',
            'bio'       => 'nullable|string|max:500',
            'photo'     => 'nullable|image|max:1024',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('authors', 'public');
        }

        $autore->update($data);
        return redirect()->route('admin.autores.index')->with('success', 'Autor actualizado.');
    }

    public function destroy(Author $autore)
    {
        $autore->delete();
        return redirect()->route('admin.autores.index')->with('success', 'Autor eliminado.');
    }
}
