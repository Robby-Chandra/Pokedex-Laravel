@extends('layout')

@section('content')
    <div class="text-center mb-10">
        <h2 class="text-3xl font-bold text-slate-700 mb-2">My Pokémon Collection</h2>
        <p class="text-slate-500 mb-4">Currently tracking {{ $pokemons->count() }} Pokémon in the database.</p>

        <a href="/pokemon/create" class="inline-block bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 px-6 rounded-full transition">
            + Add New Pokémon
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        @foreach($pokemons as $pokemon)
            <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm hover:shadow-md transition text-left">
                
                <h3 class="text-xl font-bold text-slate-800">{{ $pokemon->name }}</h3>
                
                <div class="mt-4 flex items-center justify-between text-sm">
                    <span class="inline-block bg-red-100 text-red-800 rounded-full px-3 py-1 font-bold">
                        {{ $pokemon->type }}
                    </span>
                    <span class="text-slate-500 font-medium">
                        HP: {{ $pokemon->hp }}
                    </span>
                </div>

                <div class="mt-4 flex items-center justify-end space-x-3 border-t pt-4">
                    
                    <a href="/pokemon/{{ $pokemon->id }}/edit" class="text-xs text-blue-500 hover:text-blue-700 font-bold uppercase tracking-wider">
                        Edit
                    </a>

                    <form action="/pokemon/{{ $pokemon->id }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-bold uppercase tracking-wider">
                            Release
                        </button>
                    </form>
                </div>

            </div>
        @endforeach

    </div>
@endsection