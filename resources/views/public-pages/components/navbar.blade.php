@php $links=['/'=>'الرئيسية','features'=>'المميزات','pricing'=>'الأسعار','about'=>'عن المنصة','contact'=>'تواصل معنا']; @endphp
<header class="sticky top-0 z-20 border-b border-slate-200 bg-white">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
        <a href="{{ url('/') }}" class="text-2xl font-extrabold text-[#2563EB]" dir="ltr">OTABEA</a>
        <div class="hidden gap-7 md:flex">
            @foreach ($links as $u => $l)
                <a href="{{ url($u) }}"
                    class="hover:text-[#2563EB] {{ request()->is($u) ? 'font-bold text-[#2563EB]' : 'text-[#64748B]' }}">{{ $l }}</a>
            @endforeach
        </div>
        <div class="hidden gap-3 md:flex"><a href="{{ url('auth/login') }}" class="px-3 py-2">دخول</a><a
                href="{{ url('auth/signup') }}"
                class="rounded-lg bg-[#2563EB] px-4 py-2 text-white hover:bg-blue-700">ابدأ الآن</a></div>

        <details class="group relative md:hidden">
            <summary aria-label="القائمة"
                class="grid h-11 w-11 cursor-pointer list-none place-items-center rounded-xl bg-slate-100 text-[#0F172A] transition hover:bg-blue-50 hover:text-[#2563EB] [&::-webkit-details-marker]:hidden">
                <svg class="h-6 w-6 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg class="hidden h-6 w-6 group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </summary>
            <div class="absolute left-0 mt-3 w-64 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl">
                @foreach ($links as $u => $l)
                    <a href="{{ url($u) }}"
                        class="block rounded-xl px-4 py-3 font-medium {{ request()->is($u) ? 'bg-blue-50 font-bold text-[#2563EB]' : 'text-[#0F172A] hover:bg-slate-50' }}">{{ $l }}</a>
                @endforeach
                <div class="mt-2 grid gap-2 border-t border-slate-100 pt-3">
                    <a href="{{ url('auth/login') }}"
                        class="rounded-xl border border-slate-200 py-3 text-center font-bold">دخول</a>
                    <a href="{{ url('auth/signup') }}"
                        class="rounded-xl bg-[#2563EB] py-3 text-center font-bold text-white">ابدأ الآن</a>
                </div>
            </div>
        </details>
    </nav>
</header>
