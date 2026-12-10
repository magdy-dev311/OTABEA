@extends('public-pages.layouts.app')
@section('title', 'إنشاء حساب')
@section('content')
    <section class="mx-auto max-w-4xl px-5 py-16">
        <h1 class="text-center text-3xl font-extrabold md:text-4xl">هتسجل كـ إيه؟</h1>
        <div class="mt-10 grid gap-5 md:grid-cols-2">
            @foreach ([['student', 'أنا طالب', 'تابع دروسك وحضورك ونتائجك بسهولة.', 'bg-blue-100 text-[#2563EB]', 'M2 9l10-5 10 5-10 5zM6 11v5c3 2 9 2 12 0v-5'], ['parent', 'أنا ولي أمر', 'تابع حضور أبنائك ونتائجهم واشتراكاتهم.', 'bg-indigo-100 text-[#6366F1]', 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0']] as [$k, $h, $p, $c, $d])
                <a href="{{ url('auth/signup/' . $k) }}"
                    class="group rounded-3xl border border-slate-200 bg-white p-8 transition hover:-translate-y-1 hover:border-[#2563EB] hover:shadow-xl">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl {{ $c }}"><svg class="h-7 w-7"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="{{ $d }}" />
                        </svg></span>
                    <h2 class="mt-6 text-2xl font-bold">{{ $h }}</h2>
                    <p class="mt-2 text-[#64748B]">{{ $p }}</p>
                    <span class="mt-6 inline-block font-bold text-[#2563EB] transition group-hover:-translate-x-1">سجّل الآن
                        ←</span>
                </a>
            @endforeach
            <div class="relative overflow-hidden rounded-3xl bg-[#0F172A] p-8 text-white md:col-span-2 md:p-10">
                <span
                    class="pointer-events-none absolute -left-4 -top-10 select-none text-[11rem] font-extrabold leading-none text-white/5"
                    aria-hidden="true">30</span>
                <div class="relative grid items-center gap-8 md:grid-cols-[1fr_auto]">
                    <div><span class="inline-block rounded-full bg-[#2563EB] px-4 py-1 text-sm font-bold">لأصحاب السناتر
                            التعليمية</span>
                        <h2 class="mt-4 text-3xl font-extrabold">أدر سنترك بذكاء مع OTABEA</h2>
                        <p class="mt-3 max-w-xl leading-8 text-slate-300">ابدأ تجربتك المجانية لمدة 30 يومًا، واكتشف طريقة
                            أسهل لإدارة الطلاب والمدرسين والمجموعات والحضور والاشتراكات من مكان واحد.</p>
                    </div>
                    <a href="{{ route('signup.center') }}"
                        class="rounded-xl bg-white px-8 py-4 text-center font-bold text-[#0F172A] hover:bg-blue-50">ابدأ
                        تجربتك المجانية</a>
                </div>
            </div>
        </div>
        <p class="mt-8 text-center text-[#64748B]">عندك حساب؟ <a class="font-bold text-[#2563EB]"
                href="{{ url('auth/login') }}">سجّل دخولك</a></p>
    </section>
@endsection
