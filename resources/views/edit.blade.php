@extends('layout')

@section('content')
    <div class="max-w-md mx-auto bg-white p-8 border border-slate-200 rounded-xl shadow-sm">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">Edit Pokémon: {{ $pokemon->name }}</h2>

        <form action="/pokemon/{{ $pokemon->id }}" method="POST">
            @csrf 
            @method('PUT') <div class="mb-4">
                <label class="block text-slate-700 font-bold mb-2">Pokémon Name</label>
                <input type="text" name="name" value="{{ $pokemon->name }}" class="w-full border border-slate-300 px-3 py-2 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-slate-700 font-bold mb-2">Element Type</label>
                <input type="text" name="type" value="{{ $pokemon->type }}" class="w-full border border-slate-300 px-3 py-2 rounded-lg" required>
            </div>

            <div class="mb-6">
                <label class="block text-slate-700 font-bold mb-2">HP (Hit Points)</label>
                <input type="number" name="hp" value="{{ $pokemon->hp }}" class="w-full border border-slate-300 px-3 py-2 rounded-lg" required>
            </div>

            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 rounded-lg transition">
                Update Pokémon
            </button>
        </form>
    </div>
@endsection