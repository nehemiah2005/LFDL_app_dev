@extends('layouts.admin')

@section('title', 'Lookbook')
@section('heading', 'Lookbook')

@section('content')
<div x-data="{ uploadOpen: {{ $errors->any() ? 'true' : 'false' }}, previewUrl: null }">
    <div class="mb-7 flex items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.lookbook') }}" class="relative w-full max-w-md">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search captions..."
                   class="h-10 w-full border border-black/40 px-4 text-xs focus:border-black focus:outline-none">
        </form>
        <button type="button" @click="uploadOpen = true"
                class="shrink-0 bg-black px-5 py-3 font-mono text-xs text-white hover:bg-white hover:text-black border border-black">
            + ADD IMAGE
        </button>
    </div>

    @if($errors->any())
        <div class="mb-5 border border-red-600 bg-red-100 px-4 py-3 font-mono text-xs text-red-800">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-4">
        @forelse($photos as $photo)
            <article class="group relative aspect-3/4 overflow-hidden bg-[#E5E5E5]">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.uploads'))->url($photo->image) }}" alt="{{ $photo->caption ?: 'LFDL Lookbook image' }}"
                     class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                @if($photo->caption)
                    <div class="absolute inset-x-0 bottom-0 bg-black/75 p-3 text-xs text-white">{{ $photo->caption }}</div>
                @endif
                <form method="POST" action="{{ route('admin.lookbook.destroy', $photo) }}"
                      onsubmit="return confirm('Remove this Lookbook image?')"
                      class="absolute right-3 top-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="border border-white bg-black/85 px-3 py-2 font-mono text-[10px] text-white hover:bg-white hover:text-black">
                        DELETE
                    </button>
                </form>
            </article>
        @empty
            <div class="col-span-full border border-black/20 py-20 text-center font-mono text-xs text-black/50">
                NO LOOKBOOK IMAGES YET.
            </div>
        @endforelse
    </div>

    <div x-cloak x-show="uploadOpen" x-transition
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-6"
         @keydown.escape.window="uploadOpen = false">
        <div @click.outside="uploadOpen = false" class="w-full max-w-xl border border-black/40 bg-[#E5E5E5] text-black">
            <div class="flex items-center justify-between border-b border-black/40 px-6 py-4">
                <h2 class="font-mono text-sm font-bold">ADD LOOKBOOK IMAGE</h2>
                <button type="button" @click="uploadOpen = false" class="font-mono text-xs">CLOSE</button>
            </div>

            <form method="POST" action="{{ route('admin.lookbook.store') }}" enctype="multipart/form-data" class="p-6">
                @csrf
                <label class="block font-mono text-xs font-bold">
                    IMAGE
                    <input type="file" name="image" accept="image/*" required
                           @change="previewUrl = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                           class="mt-2 block w-full border border-black/40 bg-white p-2 text-xs">
                </label>

                <template x-if="previewUrl">
                    <div class="mt-5 flex justify-center bg-black/10 p-4">
                        <img :src="previewUrl" alt="Selected preview" class="h-64 w-48 object-cover">
                    </div>
                </template>

                <label class="mt-5 block font-mono text-xs font-bold">
                    CAPTION <span class="text-black/50">(OPTIONAL)</span>
                    <input type="text" name="caption" maxlength="255" value="{{ old('caption') }}" placeholder="Lookbook caption"
                           class="mt-2 block w-full border border-black/40 px-3 py-3 text-xs font-sans">
                </label>

                <button type="submit" class="ml-auto mt-6 block border border-black bg-black px-8 py-3 font-mono text-xs text-white hover:bg-white hover:text-black">
                    PUBLISH
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
