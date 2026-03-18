<?php
namespace App\Http\Controllers;

use App\Models\Articol;
use Illuminate\Http\Request;

class ArticolController extends Controller
{
    public function index() {
        $articole = Articol::all();
        return view('articole.index', compact('articole'));
    }

    /**
     * Afișează un singur articol
     */
    public function show($id) {
        $articol = Articol::find($id);
        if (!$articol) {
            abort(404, 'Articolul nu a fost gasit');
        }
        return view('articole.show', ['articol' => $articol]);
    }

    public function create() {
        return view('articole.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'titlu' => ['required', 'string', 'min:5', 'max:255'],
            'continut' => ['required', 'string']
        ]);

        // Create article manually to avoid mass assignment issues
        $articol = new Articol();
        $articol->titlu = $validated['titlu'];
        $articol->continut = $validated['continut'];
        $articol->save();
        
        return redirect()
            ->route('articole.index')
            ->with('success', 'Articol creat cu succes!');
    }

    public function edit($id) {
        $articol = Articol::find($id);
        if (!$articol) {
            abort(404, 'Articolul nu a fost gasit');
        }
        return view('articole.edit', ['articol' => $articol]);
    }

    public function update(Request $request, $id) {
        $articol = Articol::find($id);
        if (!$articol) {
            abort(404);
        }
        
        $validated = $request->validate([
            'titlu' => ['required', 'string', 'min:5', 'max:255'],
            'continut' => ['required', 'string']
        ]);

        $articol->titlu = $validated['titlu'];
        $articol->continut = $validated['continut'];
        $articol->save();

        return redirect()
            ->route('articole.index')
            ->with('success', 'Articol actualizat cu succes!');
    }

    public function destroy($id) {
        $articol = Articol::find($id);
        if (!$articol) {
            abort(404);
        }
        $articol->delete();
        return redirect()
            ->route('articole.index')
            ->with('success', 'Articol sters cu succes!');
    }
}