<label class="block"><span class="mb-1 block font-medium">{{ $label }}</span>
<input name="{{ $name }}" type="{{ $type }}" value="{{ $type==='password' ? '' : old($name) }}" required {!! $attrs !!} class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-[#2563EB]">
@error($name)<small class="text-red-600">{{ $message }}</small>@enderror</label>
