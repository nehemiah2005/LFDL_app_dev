@props(['label', 'name', 'value'])

<div>
    <span class="font-mono text-[10px] font-bold uppercase text-black/60">{{ $label }}</span>
    <div class="relative mt-2" x-data="adminDatePicker('{{ $value }}')" x-on:click.outside="open = false">
        <input type="hidden" name="{{ $name }}" :value="date">
        <button type="button" x-on:click="open = !open; if (open) { step = 'year'; }" x-text="formattedDate" class="block min-w-40 border border-black/30 bg-white px-3 py-2 text-left font-mono text-xs text-black" aria-haspopup="dialog" x-bind:aria-expanded="open"></button>
        <div x-cloak x-show="open" x-transition class="absolute left-0 top-full z-20 mt-2 w-72 rounded-lg border border-black/20 bg-white p-4 shadow-xl" role="dialog" aria-label="Choose {{ strtolower($label) }} date">
            <div class="mb-3 flex items-center justify-between">
                <button type="button" x-show="step !== 'year'" x-on:click="back()" class="font-mono text-[10px] underline">BACK</button>
                <p class="font-mono text-xs font-bold" x-text="step === 'year' ? 'CHOOSE A YEAR' : (step === 'month' ? 'CHOOSE A MONTH' : 'CHOOSE A DAY')"></p>
                <span class="w-8"></span>
            </div>
            <div x-show="step === 'year'">
                <div class="mb-3 flex justify-between">
                    <button type="button" x-on:click="yearPage++" x-bind:disabled="!canGoEarlier" class="font-mono text-[10px] underline disabled:opacity-30">EARLIER</button>
                    <button type="button" x-on:click="yearPage--" x-bind:disabled="!canGoLater" class="font-mono text-[10px] underline disabled:opacity-30">LATER</button>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <template x-for="year in years" x-bind:key="year">
                        <button type="button" x-text="year" x-on:click="chooseYear(year)" class="border border-black/20 py-2 font-mono text-xs hover:bg-black hover:text-white"></button>
                    </template>
                </div>
            </div>
            <div x-show="step === 'month'" class="grid grid-cols-3 gap-2">
                <template x-for="(month, index) in months" x-bind:key="month">
                    <button type="button" x-text="month" x-on:click="chooseMonth(index + 1)" class="border border-black/20 py-2 font-mono text-[10px] hover:bg-black hover:text-white"></button>
                </template>
            </div>
            <div x-show="step === 'day'" class="grid grid-cols-7 gap-1">
                <template x-for="day in days" x-bind:key="day">
                    <button type="button" x-text="day" x-on:click="chooseDay(day)" class="border border-black/20 py-2 font-mono text-[10px] hover:bg-black hover:text-white"></button>
                </template>
            </div>
        </div>
    </div>
</div>
