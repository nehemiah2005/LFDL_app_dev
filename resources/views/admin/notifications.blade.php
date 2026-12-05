@extends('layouts.admin')
@section('title','Notifications') @section('heading','Notifications')
@section('header-actions')
<form class="flex gap-2"><input name="search" value="{{ request('search') }}" placeholder="Search" class="h-11 w-64 rounded-full border border-black/40 px-5"></form>
@endsection
@section('content')
<div x-data="{ notifyOpen: false }">
<div class="mb-5 flex items-center justify-between">
    <div class="flex items-center gap-3"><h2 class="text-2xl font-bold">Notifications</h2><span class="grid h-7 min-w-7 place-items-center rounded-full bg-[#EF5A4F] px-2 font-mono text-xs text-white">{{ $unreadCount }}</span></div>
    <div class="flex items-center gap-3">
        <form class="flex rounded-full border border-black/40 p-1">@foreach([7=>'7d',30=>'30d',90=>'90d'] as $days=>$label)<button name="range" value="{{ $days }}" class="rounded-full px-4 py-1 font-mono text-xs {{ (int)request('range',30)===$days?'bg-black text-white':'' }}">{{ $label }}</button>@endforeach</form>
        <button type="button" @click="notifyOpen = true" class="border border-black bg-black px-5 py-3 font-mono text-xs text-white hover:bg-white hover:text-black">NOTIFY?</button>
    </div>
</div>
<div class="space-y-3">@forelse($notifications as $notification)<form method="POST" action="{{ route('admin.notifications.read',$notification) }}">@csrf @method('PATCH')<button class="w-full rounded-xl bg-[#E5E5E5] p-5 text-left"><div class="flex items-start gap-3"><span class="rounded-full bg-[#EF6A5A] px-3 py-1 font-mono text-[9px] text-white">{{ strtoupper($notification->notification_type) }}</span>@if($notification->status==='UNREAD')<span class="mt-1 h-2.5 w-2.5 rounded-full bg-[#EF5A4F]"></span>@endif<div class="flex-1"><p class="text-sm">{{ $notification->message }}</p></div><span class="font-mono text-[10px] text-black/50">{{ $notification->created_at->diffForHumans(short:true) }}</span></div></button></form>@empty<p class="rounded-xl bg-[#E5E5E5] p-10 text-center text-sm text-black/50">No notifications.</p>@endforelse</div>

<div x-cloak x-show="notifyOpen" x-transition class="fixed inset-0 z-50 grid place-items-center bg-black/80 p-6" @keydown.escape.window="notifyOpen = false">
    <div @click.outside="notifyOpen = false" class="w-full max-w-2xl border-4 border-#262626 bg-[#D9D9D9] p-5 text-black">
        <div class="mb-4 flex items-center justify-between border-b border-black pb-3">
            <h3 class="font-mono text-sm font-bold">Notify</h3>
            <button type="button" @click="notifyOpen = false" class="font-mono text-xs">CLOSE</button>
        </div>
        <form method="POST" action="{{ route('admin.notifications.broadcast') }}" class="space-y-4">
            @csrf
            <textarea name="message" rows="6" required maxlength="2000" placeholder="Post a notification..." class="w-full resize-none border border-black bg-[#D9D9D9] p-3 font-mono text-xs focus:outline-none"></textarea>
            @error('message')<p class="font-mono text-xs text-red-700">{{ $message }}</p>@enderror
            <div class="flex items-center gap-5 font-mono text-xs">
                <span>Send via:</span>
                <label class="flex items-center gap-2"><input type="checkbox" name="channels[]" value="email" checked> Email</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="channels[]" value="phone"> Phone number</label>
            </div>
            @error('channels')<p class="font-mono text-xs text-red-700">{{ $message }}</p>@enderror
            <button class="ml-auto block bg-black px-10 py-3 font-mono text-xs text-white hover:bg-white hover:text-black">SEND</button>
        </form>
    </div>
</div>
</div>
@endsection
