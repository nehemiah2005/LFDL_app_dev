@extends('layouts.app')

@section('title', 'COMMENTS — LIVE FAST, DIE LAST.')

@section('content')
<div class="w-full border-t border-lfdl-white/40">
    <section class="max-w-5xl mx-auto px-6 sm:px-10 pt-8 pb-16 font-mono">
        <h1 class="text-xl sm:text-2xl font-bold tracking-[0.06em] text-lfdl-white mb-7">
            Community
        </h1>

        {{-- Featured Post --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start pb-8 border-b border-lfdl-white/40">
            <div class="md:col-span-7">
                <div class="w-full aspect-16/10 bg-lfdl-surface overflow-hidden">
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($post->image) }}"
                         alt="Community Post"
                         class="w-full h-full object-cover object-center">
                </div>
            </div>

            <div class="md:col-span-5 text-xs leading-relaxed tracking-[0.04em] text-lfdl-white whitespace-pre-line">{{ $post->caption }}</div>
        </div>

        {{-- Comments Section --}}
        <div class="pt-5">
            <h2 class="text-[11px] font-bold tracking-[0.08em] text-lfdl-white mb-6">
                Comments
            </h2>

            {{-- Add Comment Input (Signed-in Users) --}}
            @auth
                <form action="{{ route('community.comments.store', $post->post_id) }}" method="POST" class="mb-8 flex gap-3">
                    @csrf
                    <input type="text"
                           name="body"
                           required
                           placeholder="Write a comment..."
                           class="flex-1 h-9 px-3 bg-transparent border border-lfdl-white/60 text-xs text-lfdl-white focus:border-lfdl-white focus:outline-none">
                    <button type="submit"
                            class="px-4 h-9 border border-lfdl-white text-[11px] font-bold tracking-[0.12em] uppercase text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition cursor-pointer">
                        POST
                    </button>
                </form>
            @else
                <p class="mb-8 text-[11px] text-lfdl-muted">
                    <a href="{{ route('login') }}" class="underline text-lfdl-white">Sign in</a> to leave a comment.
                </p>
            @endauth

            {{-- Comment Thread List --}}
            <div class="space-y-6">
                @forelse($post->comments as $comment)
                    <div class="space-y-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-lfdl-white inline-block shrink-0"></span>
                            <span class="text-[11px] font-bold tracking-[0.04em] text-lfdl-white">
                                {{ $comment->author->name ?? 'Rider' }}
                            </span>
                        </div>

                        <p class="text-xs leading-relaxed tracking-[0.03em] text-lfdl-white/95 wrap-break-words">
                            {{ $comment->body }}
                        </p>

                        <div class="flex items-center gap-4 pt-0.5 text-lfdl-white/80">
                            <button type="button" aria-label="Like comment" class="hover:text-lfdl-white transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3H14zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3" />
                                </svg>
                            </button>
                            <button type="button" aria-label="Dislike comment" class="hover:text-lfdl-white transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 15v4a3 3 0 003 3l4-9V2H5.72a2 2 0 00-2 1.7l-1.38 9a2 2 0 002 2.3H10zm7-13h2.67A2.31 2.31 0 0122 4v7a2.31 2.31 0 01-2.33 2H17" />
                                </svg>
                            </button>
                            <span class="text-[10px] tracking-[0.06em] text-lfdl-muted">Reply</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-lfdl-muted">No comments yet. Be the first to reply.</p>
                @endforelse
            </div>

            {{-- Bottom-Right Back Link --}}
            <div class="mt-10 flex justify-end">
                <a href="{{ route('community') }}"
                   class="text-xs tracking-[0.06em] text-lfdl-white underline underline-offset-4 hover:text-lfdl-muted transition">
                    Back
                </a>
            </div>
        </div>
    </section>
</div>
@endsection