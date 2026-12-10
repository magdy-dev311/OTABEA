@extends('public-pages.layouts.app')
@section('content')
<section class="px-3 pt-3"><div class="rounded-[2.5rem] bg-[#E8F0FF] px-5 pt-16 text-center md:pt-24">
<h1 class="mx-auto max-w-3xl text-4xl font-extrabold leading-normal md:text-6xl md:leading-snug">إدارة تعليمية أذكى.. متابعة أسهل.. مستقبل أفضل</h1>
<p class="mt-5 text-xl text-[#64748B]">كل ما تحتاجه لإدارة دروسك ومتابعة طلابك في منصة واحدة.</p>
<div class="mt-9 flex flex-wrap justify-center gap-3"><a href="{{ url('auth/signup') }}" class="rounded-full bg-[#2563EB] px-9 py-3.5 font-bold text-white shadow-lg shadow-blue-300 hover:bg-blue-700">ابدأ الآن</a><a href="{{ url('features') }}" class="rounded-full bg-white px-9 py-3.5 font-bold hover:text-[#2563EB]">اكتشف المميزات</a></div>
<div class="mx-auto mt-14 max-w-4xl rounded-t-3xl bg-white p-5 text-right shadow-2xl shadow-blue-200 md:p-8" aria-label="مثال للوحة المتابعة">
<b class="text-lg">متابعة النهارده</b>
<div class="mt-4 grid grid-cols-3 gap-3">@foreach(['حاضرين'=>'48','غايبين'=>'3','نسبة الحضور'=>'94%'] as $label=>$number)<div class="rounded-2xl bg-slate-50 p-4"><p class="text-sm text-[#64748B]">{{ $label }}</p><b class="text-2xl md:text-3xl">{{ $number }}</b></div>@endforeach</div>
<div class="mt-4 grid gap-4 md:grid-cols-2">
<div class="flex h-40 items-end gap-3 rounded-2xl bg-slate-50 p-4" aria-hidden="true">@foreach(['h-1/2','h-2/3','h-3/5','h-4/5','h-3/4','h-full'] as $height)<i class="flex-1 rounded-t-lg bg-[#2563EB] {{ $height }}"></i>@endforeach</div>
<div class="space-y-2">@foreach(['أحمد محمود','سارة علي','عمر خالد'] as $student)<p class="flex justify-between rounded-xl bg-slate-50 px-4 py-3">{{ $student }}<span class="font-bold text-emerald-600">حاضر ✓</span></p>@endforeach</div>
</div></div></div></section>
@include('public-pages.components.features')
<section class="bg-white px-5 py-20 text-center"><h2 class="text-3xl font-extrabold md:text-4xl">3 خطوات وتبدأ</h2>
<ol class="mx-auto mt-12 grid max-w-5xl gap-10 md:grid-cols-3">
@foreach([['جهّز مجموعاتك','حدد المواعيد وعدد الأماكن.'],['سجّل الطلاب','كل طالب ياخد كود QR خاص بيه.'],['امسح وتابع','الحضور يتسجل وولي الأمر يعرف.']] as [$title,$text])
<li><span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-[#E8F0FF] text-2xl font-extrabold text-[#2563EB]">{{ $loop->iteration }}</span><h3 class="mt-5 text-xl font-bold">{{ $title }}</h3><p class="mt-2 text-[#64748B]">{{ $text }}</p></li>
@endforeach
</ol></section>
<h2 class="mt-16 text-center text-3xl font-bold">الباقات</h2>
@include('public-pages.components.plans')
<section class="mx-auto max-w-3xl px-5 py-12 text-center"><h2 class="text-3xl font-bold">ليه OTABEA؟</h2><p class="mt-4 text-lg leading-9 text-[#64748B]">لأن المتابعة بالورق بتضيّع وقت ومعلومات. بنجمع الطالب وولي الأمر والمدرس والإدارة في مكان واحد.</p><a class="mt-3 inline-block text-[#2563EB] underline" href="{{ url('about') }}">اعرف أكتر</a></section>
<section class="mx-3 mb-3 rounded-[2.5rem] bg-[#2563EB] px-5 py-20 text-center text-white"><h2 class="text-3xl font-bold">جاهز تتابع بشكل أسهل؟</h2><a href="{{ url('auth/signup') }}" class="mt-6 inline-block rounded-lg bg-white px-7 py-3 font-bold text-[#2563EB]">ابدأ الآن</a></section>
@endsection
