<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pokemon;
use Illuminate\Support\Facades\Redirect;

class PokemonController extends Controller
{
    public function index() {
        $pokemons = Pokemon::all();

        return view('pokedex', [
            'pokemons' => $pokemons
        ]);
    }

    public function create() {
        return view('create');
    }

    public function store(Request $request) {
        // create new pokemon in db using form data
        Pokemon::create([
            'name' => $request->name,
            'type' => $request->type,
            'hp' => $request->hp
        ]);

        // redirect user to home page
        return redirect('/');
    }

    public function destroy($id) {
        // find specific data by its id
        $pokemon = Pokemon::find($id);

        // delete the data
        $pokemon->delete();

        // go back to home page
        return redirect('/');
    }

    public function edit($id) {
        $pokemon = Pokemon::find($id);
        return view('edit', ['pokemon' => $pokemon]);
    }

    public function update(Request $request, $id) {
        $pokemon = Pokemon::find($id);

        // update the db row
        $pokemon->update([
            'name' => $request->name,
            'type' => $request->type,
            'hp' => $request->hp
        ]);

        return redirect('/');
    }
}
