@extends('layouts.app')

@section('title', 'LIVE FAST, DIE LAST. — Cycling Apparel')

@section('content')
<section class="max-w-7xl mx-auto px-6 sm:px-10 pb-8">
    <div class="relative w-full aspect-16/10 max-h-[75vh] bg-lfdl-surface overflow-hidden group">
        {{-- Replace src with your exported Figma hero photo or night-ride video --}}
        <img 
            src="/images/gif.gif"
            alt="Live Fast, Die Last Night Ride" 
            class="w-full h-full object-cover object-center grayscale contrast-125 brightness-90 group-hover:scale-[1.01] transition duration-700"
        >

    </div>
</section>
@endsection
