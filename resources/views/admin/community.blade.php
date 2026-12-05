@extends('layouts.admin')

@section('title', 'COMMUNITY — LFDL ADMIN')

@section('content')
<div x-data="{
        createModalOpen: {{ $errors->any() ? 'true' : 'false' }},
        previewUrl: null,
        handleFile(event) {
            const file = event.target.files[0];
            if (file) {
                this.previewUrl = URL.createObjectURL(file);
            }
        }
     }"
     class="min-h-screen bg-white text-black font-mono">

    {{-- Top Search & Date Filter Bar --}}
    <div class="px-8 py-5 border-b border-black/30 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="w-full sm:w-40"></div>

        <form action="{{ route('admin.community') }}" method="GET" class="w-full max-w-md relative">
            <input type="hidden" name="range" value="{{ request('range') }}">
            <svg class="w-4 h-4 text-black/60 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
            </svg>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search posts..."
                   class="w-full h-8 pl-9 pr-3 border border-black/60 rounded text-xs bg-white text-black focus:outline-none focus:border-black">
        </form>

        {{-- 7d | 30d | 90d Filter Pills --}}
        <div class="inline-flex items-center border border-black/60 rounded px-1.5 py-1 text-[11px] gap-1">
            @foreach(['7d', '30d', '90d'] as $period)
                <a href="{{ route('admin.community', array_merge(request()->query(), ['range' => request('range') === $period ? null : $period])) }}"
                   class="px-2 py-0.5 rounded transition {{ request('range') === $period ? 'bg-[#E5E5E5] border border-black/50 font-bold' : 'hover:bg-black/5' }}">
                    {{ $period }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Main Community Feed Section --}}
    <div class="px-8 py-7 max-w-6xl">
        {{-- Heading + "What's new? +" Trigger --}}
        <div class="flex items-center justify-between gap-4 mb-7">
            <h1 class="font-sans text-2xl font-bold tracking-tight text-black">
                Community
            </h1>

            <button type="button"
                    @click="createModalOpen = true"
                    class="w-48 sm:w-56 h-8 px-3 border border-black/70 rounded flex items-center justify-between text-[11px] text-black/70 hover:border-black hover:text-black transition cursor-pointer">
                <span>What's new?</span>
                <span class="text-base font-bold leading-none text-black">+</span>
            </button>
        </div>

        {{-- Community Posts List --}}
        <div class="space-y-10">
            @forelse($posts as $post)
                <article class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch pb-8 border-b border-black/15">
                    {{-- Left Image --}}
                    <div class="lg:col-span-7">
                        <div class="w-full aspect-16/10 bg-black/10 overflow-hidden">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($post->image) }}"
                                 alt="Community Post"
                                 class="w-full h-full object-cover object-center">
                        </div>
                    </div>

                    {{-- Right Caption & See Comments Link --}}
                    <div class="lg:col-span-5 flex flex-col justify-between py-1">
                        <div class="text-xs font-bold leading-relaxed tracking-[0.02em] text-black whitespace-pre-line">{{ $post->caption }}</div>

                        <div class="mt-6 flex items-center justify-between">
                            <a href="{{ route('community.comments', $post->post_id) }}"
                               class="text-[11px] underline underline-offset-4 text-black hover:opacity-70 transition">
                                See Comments{{ $post->comments_count > 0 ? " ({$post->comments_count})" : '' }}
                            </a>

                            <span class="text-[10px] text-black/50">
                                {{ $post->created_at?->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="border border-black/20 py-16 text-center text-xs uppercase tracking-widest text-black/50">
                    No community posts found. Click "What's new? +" to publish one.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Create Post Modal (Matches Second Figma Screenshot) --}}
    <div x-show="createModalOpen"
         x-transition.opacity
         @keydown.escape.window="createModalOpen = false"
         x-cloak
         class="fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4">

        <div @click.outside="createModalOpen = false"
             class="w-full max-w-3xl bg-[#E5E5E5] text-black shadow-2xl border border-black/40">

            {{-- Modal Header --}}
            <div class="px-6 py-4 border-b border-black/40 flex items-center justify-between">
                <h2 class="text-sm font-bold tracking-[0.04em]">
                    Create Post
                </h2>
                <button type="button"
                        @click="createModalOpen = false"
                        class="text-xs font-bold hover:opacity-60 cursor-pointer">
                    ✕
                </button>
            </div>

            @if ($errors->any())
                <div class="mx-6 mt-4 border border-red-600 bg-red-100 px-3 py-2 text-[11px] text-red-800">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Create Post Form --}}
            <form action="{{ route('admin.community.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="p-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-center">
                    {{-- Left Caption Textarea --}}
                    <div class="sm:col-span-10">
                        <textarea name="caption"
                                  rows="7"
                                  required
                                  placeholder="What's new?"
                                  class="w-full p-3.5 bg-transparent border border-black/60 text-xs text-black placeholder:text-black/60 focus:border-black focus:outline-none resize-none">{{ old('caption') }}</textarea>
                    </div>

                    {{-- Right Side Controls: ADD PICTURE & EDIT --}}
                    <div class="sm:col-span-2 flex sm:flex-col items-center justify-center gap-4 text-center">
                        <input x-ref="imageInput"
                               type="file"
                               name="image"
                               accept="image/*"
                               required
                               @change="handleFile($event)"
                               class="hidden">

                        <button type="button"
                                @click="$refs.imageInput.click()"
                                class="text-[10px] font-bold tracking-[0.08em] uppercase text-black hover:underline cursor-pointer">
                            ADD PICTURE
                        </button>

                        <button type="button"
                                @click="$refs.imageInput.click()"
                                class="text-[10px] font-bold tracking-[0.08em] uppercase text-black/80 hover:text-black hover:underline cursor-pointer">
                            EDIT
                        </button>
                    </div>
                </div>

                {{-- Selected Image Preview --}}
                <template x-if="previewUrl">
                    <div class="mt-4 flex items-center gap-3">
                        <img :src="previewUrl" alt="Preview" class="h-16 w-24 object-cover border border-black/40">
                        <span class="text-[10px] text-black/70">Image selected — click EDIT to replace</span>
                    </div>
                </template>

                {{-- Bottom-Right Solid Black Post Button --}}
                <div class="mt-6 flex justify-end">
                    <button type="submit"
                            class="bg-black text-white px-9 py-2.5 rounded text-xs font-bold tracking-[0.06em] hover:opacity-85 transition cursor-pointer">
                        Post
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection