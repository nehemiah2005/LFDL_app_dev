@extends('layouts.app')

@section('title', 'COMMUNITY — LIVE FAST, DIE LAST.')

@section('content')
<div class="w-full border-t border-lfdl-white/40" x-data="{ newPostOpen: false }">
    <section class="max-w-5xl mx-auto px-6 sm:px-10 pt-8 pb-20 font-mono">
        {{-- Header Row --}}
        <div class="flex items-center justify-between mb-7">
            <h1 class="text-xl sm:text-2xl font-bold tracking-[0.06em] text-lfdl-white">
                Community
            </h1>

            @auth
                @if(auth()->user()->isAdmin())
                    <button type="button"
                            @click="newPostOpen = !newPostOpen"
                            class="px-4 py-2 border border-lfdl-white text-[11px] font-bold tracking-[0.15em] uppercase text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition cursor-pointer">
                        <span x-text="newPostOpen ? 'CANCEL' : '+ ADD POST'">+ ADD POST</span>
                    </button>
                @endif
            @endauth
        </div>

        {{-- Admin-Only New Post Drawer --}}
        @auth
            @if(auth()->user()->isAdmin())
                <form x-show="newPostOpen"
                      x-transition
                      action="{{ route('community.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="mb-10 p-6 border border-lfdl-white/60 bg-lfdl-surface space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold tracking-[0.12em] uppercase mb-1.5">POST PHOTO</label>
                        <input type="file" name="image" accept="image/*" required
                               class="block w-full text-xs text-lfdl-muted file:mr-4 file:py-2 file:px-4 file:border file:border-lfdl-white file:bg-transparent file:text-lfdl-white file:text-xs file:font-mono file:uppercase hover:file:bg-lfdl-white hover:file:text-lfdl-black">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold tracking-[0.12em] uppercase mb-1.5">CAPTION</label>
                        <textarea name="caption" rows="4" required placeholder="Happy #internationalsinglespeedday..."
                                  class="w-full p-3 bg-transparent border border-lfdl-white/70 text-xs text-lfdl-white focus:outline-none"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2 bg-lfdl-white text-lfdl-black text-xs font-bold tracking-[0.15em] uppercase hover:opacity-85 transition">
                            PUBLISH POST
                        </button>
                    </div>
                </form>
            @endif
        @endauth

        {{-- Community Posts Feed --}}
        <div class="space-y-12">
            @forelse($posts as $post)
                <article class="grid grid-cols-1 md:grid-cols-12 gap-6 items-stretch">
                    {{-- Left Image + Heart Icon Underneath --}}
                    <div class="md:col-span-7">
                        <div class="w-full aspect-16/10 bg-lfdl-surface overflow-hidden">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($post->image) }}"
                                 alt="Community Post"
                                 class="w-full h-full object-cover object-center">
                        </div>

                        <div class="mt-2.5 flex justify-center">
                            <form action="{{ route('community.like', $post->post_id) }}" method="POST">
                                @csrf
                                <button type="submit" aria-label="Like post" class="inline-flex items-center gap-1.5 text-lfdl-white hover:text-lfdl-muted transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                    @if($post->likes_count > 0)
                                        <span class="text-[10px]">{{ $post->likes_count }}</span>
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Right Caption + See Comments Link --}}
                    <div class="md:col-span-5 flex flex-col justify-between pb-6">
                        <div class="text-xs leading-relaxed tracking-[0.04em] text-lfdl-white whitespace-pre-line">{{ $post->caption }}</div>

                        <div class="mt-6">
                            <a href="{{ route('community.comments', $post->post_id) }}"
                               class="text-[11px] tracking-[0.06em] text-lfdl-white underline underline-offset-4 hover:text-lfdl-muted transition">
                                See Comments{{ $post->comments_count > 0 ? " ({$post->comments_count})" : '' }}
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="border border-lfdl-border py-16 text-center text-xs tracking-widest uppercase text-lfdl-muted">
                    NO COMMUNITY POSTS YET.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection