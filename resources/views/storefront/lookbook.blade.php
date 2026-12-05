@extends('layouts.app')

@section('title', 'LOOKBOOK — LIVE FAST, DIE LAST.')

@section('content')
<div class="w-full border-t border-lfdl-white/40" x-data="{ uploadOpen: false, lightboxImg: null }">
    <section class="max-w-6xl mx-auto px-6 sm:px-10 pt-8 pb-16 font-mono">

        {{-- Admin-Only Upload Bar --}}
        @auth
            @if(auth()->user()->isAdmin())
                <div class="mb-6 flex justify-end">
                    <button type="button"
                            @click="uploadOpen = !uploadOpen"
                            class="px-4 py-2 border border-lfdl-white text-[11px] font-bold tracking-[0.15em] uppercase text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition cursor-pointer">
                        <span x-text="uploadOpen ? 'CANCEL' : '+ UPLOAD PHOTO'">+ UPLOAD PHOTO</span>
                    </button>
                </div>

                <form x-show="uploadOpen"
                      x-transition
                      action="{{ route('lookbook.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="mb-8 p-6 border border-lfdl-white/60 bg-lfdl-surface flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4">
                    @csrf
                    <div class="w-full sm:w-auto">
                        <label class="block text-[11px] font-bold tracking-[0.12em] uppercase mb-2">
                            LOOKBOOK PHOTO (3:4 PORTRAIT RECOMMENDED)
                        </label>
                        <input type="file" name="image" accept="image/*" required
                               class="block w-full text-xs text-lfdl-muted file:mr-4 file:py-2 file:px-4 file:border file:border-lfdl-white file:bg-transparent file:text-lfdl-white file:text-xs file:font-mono file:uppercase hover:file:bg-lfdl-white hover:file:text-lfdl-black">
                    </div>

                    <button type="submit"
                            class="px-6 py-2 bg-lfdl-white text-lfdl-black text-xs font-bold tracking-[0.15em] uppercase hover:opacity-85 transition cursor-pointer shrink-0">
                        PUBLISH TO LOOKBOOK
                    </button>
                </form>
            @endif
        @endauth

        {{-- 4-Column Editorial Lookbook Grid --}}
        @if($photos->isEmpty())
            <div class="border border-lfdl-border py-20 text-center text-xs tracking-widest uppercase text-lfdl-muted">
                NO LOOKBOOK PHOTOS UPLOADED YET.
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach($photos as $photo)
                    @php
                        $imgUrl = \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($photo->image);
                    @endphp
                    <div class="relative group aspect-3/4 bg-lfdl-surface overflow-hidden">
                        <button type="button"
                                @click="lightboxImg = '{{ $imgUrl }}'"
                                class="w-full h-full block cursor-zoom-in">
                            <img src="{{ $imgUrl }}"
                                 alt="LFDL Lookbook"
                                 class="w-full h-full object-cover object-center group-hover:scale-[1.03] transition duration-500">
                        </button>

                        {{-- Admin Delete Action on Hover --}}
                        @auth
                            @if(auth()->user()->isAdmin())
                                <form action="{{ route('lookbook.destroy', $photo->lookbook_id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Remove this photo from Lookbook?')"
                                      class="absolute top-2.5 right-2.5 opacity-0 group-hover:opacity-100 transition">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-lfdl-black/85 border border-lfdl-white/70 px-2 py-1 text-[10px] font-bold tracking-widest uppercase text-lfdl-white hover:bg-lfdl-white hover:text-lfdl-black transition cursor-pointer">
                                        DELETE
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Fullscreen Lightbox Preview --}}
    <div x-show="lightboxImg"
         x-transition.opacity
         @click="lightboxImg = null"
         @keydown.escape.window="lightboxImg = null"
         x-cloak
         class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-6 cursor-zoom-out">
        <img :src="lightboxImg" alt="Lookbook Full View" class="max-h-[90vh] max-w-[90vw] object-contain">
    </div>
</div>
@endsection
