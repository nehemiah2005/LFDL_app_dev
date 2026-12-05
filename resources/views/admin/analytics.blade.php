@extends('layouts.admin')
@section('title','Sales & Analytics') @section('heading','Sales & Analytics')
@section('header-actions')
<div class="rounded-full border border-black/40 px-4 py-2 font-mono text-xs">{{ $sales['rangeLabel'] }}</div>
@endsection
@section('content')
<section class="rounded-2xl bg-[#EBEBEB] p-8">
    <form method="GET" action="{{ route('admin.analytics') }}" class="mb-8 rounded-xl bg-white p-5">
        <div class="flex flex-wrap items-end gap-3">
            <label class="font-mono text-[10px] font-bold uppercase text-black/60">
                View
                <select name="period" onchange="this.form.submit()" class="mt-2 block min-w-36 border border-black/30 px-3 py-2 font-mono text-xs text-black">
                    <option value="yearly" @selected($sales['period'] === 'yearly')>Yearly</option>
                    <option value="quarterly" @selected($sales['period'] === 'quarterly')>Quarterly</option>
                    <option value="monthly" @selected($sales['period'] === 'monthly')>Monthly</option>
                    <option value="weekly" @selected($sales['period'] === 'weekly')>Weekly</option>
                    <option value="custom" @selected($sales['period'] === 'custom')>Custom</option>
                </select>
            </label>

            @if(in_array($sales['period'], ['yearly', 'quarterly', 'monthly', 'weekly'], true))
                <label class="font-mono text-[10px] font-bold uppercase text-black/60">
                    Year
                    <select name="year" onchange="this.form.submit()" class="mt-2 block border border-black/30 px-3 py-2 font-mono text-xs text-black">
                        @for($year = now()->year - 5; $year <= now()->year + 2; $year++)
                            <option value="{{ $year }}" @selected($sales['year'] === $year)>{{ $year }}</option>
                        @endfor
                    </select>
                </label>
            @endif

            @if($sales['period'] === 'quarterly')
                <label class="font-mono text-[10px] font-bold uppercase text-black/60">
                    Quarter
                    <select name="quarter" onchange="this.form.submit()" class="mt-2 block border border-black/30 px-3 py-2 font-mono text-xs text-black">
                        @foreach([1 => 'Q1 (Jan-Mar)', 2 => 'Q2 (Apr-Jun)', 3 => 'Q3 (Jul-Sep)', 4 => 'Q4 (Oct-Dec)'] as $quarter => $label)
                            <option value="{{ $quarter }}" @selected($sales['quarter'] === $quarter)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            @endif

            @if($sales['period'] === 'weekly')
                <label class="font-mono text-[10px] font-bold uppercase text-black/60">
                    Week
                    <select name="week" onchange="this.form.submit()" class="mt-2 block border border-black/30 px-3 py-2 font-mono text-xs text-black">
                        @for($week = 1; $week <= $sales['weeksInYear']; $week++)
                            <option value="{{ $week }}" @selected($sales['week'] === $week)>Week {{ $week }}</option>
                        @endfor
                    </select>
                </label>
            @endif

            @if($sales['period'] === 'monthly')
                <label class="font-mono text-[10px] font-bold uppercase text-black/60">
                    Month
                    <select name="month" onchange="this.form.submit()" class="mt-2 block border border-black/30 px-3 py-2 font-mono text-xs text-black">
                        @foreach([1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'] as $month => $label)
                            <option value="{{ $month }}" @selected($sales['month'] === $month)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            @endif

            @if($sales['period'] === 'custom')
                <x-admin-date-picker label="Start" name="start_date" :value="$sales['startDate']" />
                <x-admin-date-picker label="End" name="end_date" :value="$sales['endDate']" />
                <button type="submit" class="border border-black bg-black px-5 py-2.5 font-mono text-xs text-white hover:bg-white hover:text-black">APPLY</button>
            @endif
        </div>
    </form>

    <div class="flex items-start justify-between">
        <div>
            <p class="font-mono text-xs font-bold">SALES &amp; ANALYTICS</p>
            <p class="mt-2 text-sm text-black/50">{{ $sales['rangeLabel'] }}</p>
        </div>
        <div class="grid grid-cols-3 gap-6">
            <div><p class="text-xs text-black/50">Revenue</p><p class="mt-1 text-xl font-bold">₱{{ number_format($sales['revenueTotal'],2) }}</p></div>
            <div><p class="text-xs text-black/50">Income</p><p class="mt-1 text-xl font-bold">₱{{ number_format($sales['netIncomeTotal'],2) }}</p></div>
            <div><p class="text-xs text-black/50">Expenses</p><p class="mt-1 text-xl font-bold">₱{{ number_format($sales['expenseTotal'],2) }}</p></div>
        </div>
    </div>

    <div class="mt-8 flex h-420px items-end gap-2 border-b border-black/20">
        @foreach($sales['revenue'] as $bucket => $revenue)
            @php
                $max = max(max($sales['revenue']), max($sales['expenses']), 1);
                $incomeHeight = max(4, $revenue / $max * 380);
                $expenseHeight = max(4, $sales['expenses'][$bucket] / $max * 380);
            @endphp
            <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end" title="{{ $sales['labels'][$bucket] ?? '' }}">
                <div class="flex h-full w-full items-end justify-center gap-1">
                    <span class="w-[44%] bg-[#75C98B]" style="height:{{ $incomeHeight }}px"></span>
                    <span class="w-[44%] bg-[#EF735F]" style="height:{{ $expenseHeight }}px"></span>
                </div>
                <span class="mt-2 h-4 truncate font-mono text-[8px] text-black/50">{{ $sales['labels'][$bucket] ?? '' }}</span>
            </div>
        @endforeach
    </div>
    <div class="mt-6 flex gap-5 font-mono text-[10px]">
        <span><i class="mr-2 inline-block h-3 w-3 bg-[#75C98B]"></i>Revenue</span>
        <span><i class="mr-2 inline-block h-3 w-3 bg-[#EF735F]"></i>Expenses (estimated 42%)</span>
    </div>
</section>
@endsection
