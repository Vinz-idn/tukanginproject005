@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-2xl border-sky-200 bg-white text-slate-900 shadow-sm focus:border-sky-500 focus:ring-sky-500']) }}>
