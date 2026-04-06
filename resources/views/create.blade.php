@extends('layout')

@section('content')
    <div class="max-w-md mx-auto bg-white p-8 border border-slate-200 rounded-xl shadow-sm">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">Catch a New Pokémon</h2>

        <form action="/pokemon" method="POST">
            @csrf 

            <div class="mb-4">
                <label class="block text-slate-700 font-bold mb-2">Pokémon Name</label>
                <input type="text" name="name" class="w-full border border-slate-300 px-3 py-2 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-slate-700 font-bold mb-2">Element Type</label>
                <input type="text" name="type" class="w-full border border-slate-300 px-3 py-2 rounded-lg" required>
            </div>

            <div class="mb-6">
                <label class="block text-slate-700 font-bold mb-2">HP (Hit Points)</label>
                <input type="number" name="hp" class="w-full border border-slate-300 px-3 py-2 rounded-lg" required>
            </div>

            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-lg transition">
                Save to Pokédex
            </button>
        </form>
    </div>
@endsection