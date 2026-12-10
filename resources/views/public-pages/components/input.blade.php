<label class="block"><span class="mb-1.5 block text-sm font-bold">{{ $label }}</span>
<span class="relative block"><svg class="pointer-events-none absolute right-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
@php $box='w-full rounded-xl border bg-slate-50 py-3.5 pr-12 pl-4 focus:border-[#2563EB] focus:bg-white '.($errors->has($name)?'border-red-400':'border-slate-200'); @endphp
@isset($options)<select name="{{ $name }}" required class="{{ $box }}"><option value="">اختر</option>@foreach($options as $o)<option @selected(old($name)===$o)>{{ $o }}</option>@endforeach</select>
@else<input name="{{ $name }}" type="{{ $type ?? 'text' }}" value="{{ ($type ?? '')==='password' ? '' : old($name) }}" required {!! $attrs ?? '' !!} class="{{ $box }}">@endisset</span>
@isset($hint)<small class="mt-1 block text-[#64748B]">{{ $hint }}</small>@endisset
@error($name)<small class="mt-1 block rounded-lg bg-red-50 px-3 py-1.5 text-red-700">{{ $message }}</small>@enderror</label>
