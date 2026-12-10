<footer class="bg-[#0F172A] px-5 py-10 text-slate-300">
<div class="mx-auto flex max-w-6xl flex-col justify-between gap-6 md:flex-row">
<div><b class="text-xl text-white" dir="ltr">OTABEA</b><p class="mt-2">إدارة ومتابعة الدروس والسناتر في مصر.</p></div>
<div class="flex flex-wrap gap-5">@foreach(['features'=>'المميزات','pricing'=>'الأسعار','about'=>'عن المنصة','contact'=>'تواصل معنا'] as $u=>$l)<a class="hover:text-white" href="{{ url($u) }}">{{ $l }}</a>@endforeach</div>
</div><p class="mx-auto mt-8 max-w-6xl text-sm">© {{ date('Y') }} OTABEA</p></footer>
