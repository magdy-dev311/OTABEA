@extends('public-pages.layouts.app')
@section('title', 'عن المنصة')
@section('content')
    <section class="px-3 pt-3">
        <div
            class="mx-auto grid max-w-6xl items-center gap-12 rounded-[2.5rem] bg-[#E8F0FF] px-6 py-16 md:grid-cols-2 md:px-14 md:py-20">
            <div>
                <p class="font-bold text-[#2563EB]">عن OTABEA</p>
                <h1 class="mt-3 text-4xl font-extrabold leading-snug md:text-5xl md:leading-snug">بنرتّب الدروس.<br>وإنت
                    تركّز في التعليم.</h1>
                <p class="mt-5 text-lg leading-9 text-[#64748B]">منصة بتجمع المدرس والسنتر والطالب وولي الأمر في مكان واحد.
                </p>
            </div>
            <div class="mx-auto w-full max-w-sm" aria-hidden="true">
                <div class="rounded-3xl bg-white p-6 shadow-xl shadow-blue-200">
                    <div class="flex items-center justify-between">
                        <div><b class="text-lg">سارة علي</b>
                            <p class="text-sm text-[#64748B]">تالتة ثانوي</p>
                        </div>
                        <div class="grid grid-cols-5 gap-0.5">
                            @foreach (str_split('1110110101111100101111011') as $d)
                                <i class="h-3 w-3 {{ $d ? 'bg-[#0F172A]' : '' }}"></i>
                            @endforeach
                        </div>
                    </div>
                    <p class="mt-5 rounded-xl bg-green-50 p-3 font-bold text-green-700">✓ تم تسجيل الحضور</p>
                </div>
                <p class="mr-10 -mt-3 rounded-2xl bg-[#0F172A] p-4 text-white shadow-lg">وصل إشعار لولي الأمر 📩</p>
            </div>
        </div>
    </section>

    <section class="mx-auto grid max-w-6xl gap-5 px-5 py-20 md:grid-cols-2">
        <div class="rounded-3xl border border-slate-200 bg-white p-8">
            <h2 class="text-xl font-bold text-[#64748B]">قبل OTABEA</h2>
            <ul class="mt-5 space-y-4 text-lg text-[#64748B]">
                @foreach (['كشوف حضور ورقية', 'مكالمات لولي الأمر', 'حسابات اشتراكات يدوية'] as $i)
                    <li class="line-through decoration-slate-300">{{ $i }}</li>
                @endforeach
            </ul>
        </div>
        <div class="rounded-3xl bg-[#2563EB] p-8 text-white">
            <h2 class="text-xl font-bold">مع OTABEA</h2>
            <ul class="mt-5 space-y-4 text-lg">
                @foreach (['حضور بمسح QR', 'إشعار فوري لولي الأمر', 'اشتراكات ومتأخرات واضحة'] as $i)
                    <li>✓ {{ $i }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="bg-[#0F172A] px-5 py-20 text-white">
        <div class="mx-auto grid max-w-6xl gap-12 md:grid-cols-2">
            @foreach ([['01', 'رسالتنا', 'نقلل الورق ونخلي المتابعة واضحة وموثوقة للمدرس وولي الأمر.'], ['02', 'رؤيتنا', 'نكون المنصة الرائدة في إدارة الدروس والسناتر في مصر والشرق الأوسط.']] as [$n, $h, $p])
                <div><span class="text-5xl font-extrabold text-[#93B4FF]">{{ $n }}</span>
                    <h2 class="mt-4 text-2xl font-bold">{{ $h }}</h2>
                    <p class="mt-3 text-lg leading-8 text-slate-300">{{ $p }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-5 py-20 text-center">
        <h2 class="text-3xl font-extrabold">متصممة لكل أطراف العملية التعليمية</h2>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            @foreach (['الطلاب', 'أولياء الأمور', 'المدرسين', 'أصحاب السناتر'] as $r)
                <span
                    class="rounded-full bg-white px-6 py-3 font-bold shadow-sm ring-1 ring-slate-200">{{ $r }}</span>
            @endforeach
        </div>
        <a href="{{ url('auth/signup') }}"
            class="mt-10 inline-block rounded-full bg-[#2563EB] px-9 py-3.5 font-bold text-white hover:bg-blue-700">ابدأ
            الآن</a>
    </section>
@endsection
