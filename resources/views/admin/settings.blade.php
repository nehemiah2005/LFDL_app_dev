@extends('layouts.admin')
@section('title','Settings') @section('heading','Settings')
@section('content')
<div class="max-w-2xl rounded-2xl border border-black/10 p-8">
<div class="mb-8 flex items-center gap-4"><div class="grid h-16 w-16 place-items-center rounded-full bg-black font-display text-xl text-white">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div><div><p class="text-lg font-bold">{{ auth()->user()->name }}</p><p class="font-mono text-xs text-black/50">ADMINISTRATOR</p></div></div>
<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5">@csrf @method('PATCH')
<label class="block font-mono text-xs">NAME<input name="name" value="{{ old('name',auth()->user()->name) }}" required class="mt-2 w-full rounded-none border border-black/30 px-3 py-3"></label>
<label class="block font-mono text-xs">EMAIL<input name="email" type="email" value="{{ old('email',auth()->user()->email) }}" required class="mt-2 w-full rounded-none border border-black/30 px-3 py-3"></label>
<label class="block font-mono text-xs">PHONE NUMBER<input name="phone_number" value="{{ old('phone_number',auth()->user()->phone_number) }}" class="mt-2 w-full rounded-none border border-black/30 px-3 py-3"></label>
<div class="grid grid-cols-2 gap-4"><label class="block font-mono text-xs">NEW PASSWORD<input name="password" type="password" class="mt-2 w-full rounded-none border border-black/30 px-3 py-3"></label><label class="block font-mono text-xs">CONFIRM PASSWORD<input name="password_confirmation" type="password" class="mt-2 w-full rounded-none border border-black/30 px-3 py-3"></label></div>
<button class="border border-black px-6 py-3 font-mono text-xs hover:bg-black hover:text-white">SAVE SETTINGS</button>
</form>
</div>
@endsection
