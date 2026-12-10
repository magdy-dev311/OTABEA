@php $features=[
['حضور بالـ QR','امسح الكود والحضور يتسجل فورًا.','M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 18h2v2h-2z','bg-blue-100 text-blue-600'],
['المجموعات والجداول','مواعيد وأماكن واضحة لكل مجموعة.','M5 5h14v15H5zM5 10h14M9 3v4M15 3v4','bg-violet-100 text-violet-600'],
['المدفوعات','اعرف مين دفع ومين عليه متأخرات.','M3 6h18v12H3zM3 10h18M7 15h3','bg-emerald-100 text-emerald-600'],
['الأداء الدراسي','تابع تطور الطالب امتحان بعد امتحان.','M4 19l5-6 4 3 7-9M15 7h5v5','bg-amber-100 text-amber-600'],
['إشعارات ولي الأمر','الغياب والنتائج توصله أول بأول.','M6 16V10a6 6 0 0112 0v6l2 2H4zM10 21h4','bg-rose-100 text-rose-600'],
['إدارة الفروع','فروع ومدرسين وصلاحيات في مكان واحد.','M4 20V6l8-3 8 3v14M3 20h18M10 20v-5h4v5','bg-sky-100 text-sky-600']]; @endphp
<section class="mx-auto grid max-w-6xl gap-5 px-5 py-20 sm:grid-cols-2 lg:grid-cols-3">
@foreach($features as [$title,$text,$icon,$color])
<div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-100 transition hover:-translate-y-1 hover:shadow-xl">
<span class="grid h-14 w-14 place-items-center rounded-2xl {{ $color }}"><svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg></span>
<h3 class="mt-6 text-xl font-bold">{{ $title }}</h3><p class="mt-2 leading-8 text-[#64748B]">{{ $text }}</p></div>
@endforeach
</section>
