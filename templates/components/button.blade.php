@props(['caption', 'type' => 'link', 'url' => null, 'target' => null])

@if($type === 'link')
    <a class="block no-underline font-normal bg-white border border-slate-300 hover:bg-slate-200 transition-colors shadow-md px-3 py-1.5 rounded-sm"
       href="{{ $url }}" @if($target) target="{{ $target }}" @endif>{{ $caption }}</a>
@elseif($type === 'submit')
    <button type="submit"
            class="block bg-slate-700 text-white border border-slate-300 hover:bg-slate-900 transition-colors shadow-md px-3 py-1.5 rounded-sm">{{ $caption }}</button>
@endif
