<!-- Initial Information State -->
<div x-show="!loading && !searched" class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($infoCards as $card)
        <div class="bg-white dark:bg-gray-800 p-6 rounded-3xl border border-slate-200/80 dark:border-gray-700 shadow-2xs text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl mx-auto {{ $card['icon_box_class'] }}">
                <i class="fas {{ $card['icon'] }}"></i>
            </div>
            <h3 class="text-sm font-black text-slate-900 dark:text-white">{{ $card['title'] }}</h3>
            <p class="text-xs text-slate-600 dark:text-gray-300 leading-relaxed font-medium">
                {!! $card['description_html'] !!}
            </p>
        </div>
    @endforeach
</div>
