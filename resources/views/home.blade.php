@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- HERO HEADLINE --}}
    <div class="grid md:grid-cols-2 gap-6 mb-10">
        @foreach($headline as $item)
        <a href="#" class="relative group">
            <img src="{{ asset('storage/'.$item->thumbnail) }}"
                 class="w-full h-72 object-cover rounded-xl">

            <div class="absolute bottom-0 left-0 right-0
                        bg-gradient-to-t from-black/80 to-transparent
                        p-4 rounded-b-xl">

                <h2 class="text-white text-xl font-bold group-hover:text-red-400">
                    {{ $item->title }}
                </h2>
            </div>
        </a>
        @endforeach
    </div>

    {{-- LATEST NEWS --}}
    <div class="grid md:grid-cols-3 gap-6">
        @foreach($latest as $news)
        <div class="bg-white rounded-xl shadow hover:shadow-xl transition">

            <img src="{{ asset('storage/'.$news->thumbnail) }}"
                 class="h-48 w-full object-cover rounded-t-xl">

            <div class="p-4">
                <h3 class="font-semibold text-lg">
                    {{ $news->title }}
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    {{ Str::limit($news->excerpt, 100) }}
                </p>
            </div>

        </div>
        @endforeach
    </div>

</div>

@endsection