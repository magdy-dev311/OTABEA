@extends('public-pages.layouts.app')
@section('title', 'تسجيل صاحب سنتر')
@section('content')
    <section class="mx-auto my-10 max-w-6xl px-5">
        <div class="grid overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-xl lg:grid-cols-5">

            <aside
                class="relative flex flex-col justify-between gap-8 overflow-hidden bg-[#0F172A] p-8 text-white md:p-10 lg:col-span-2">
                <span
                    class="pointer-events-none absolute -left-6 -top-6 select-none text-[14rem] font-extrabold leading-none text-white/5"
                    aria-hidden="true">30</span>
                <div class="relative"><span class="inline-block rounded-full bg-[#2563EB] px-4 py-1.5 text-sm font-bold">30
                        يومًا مجانًا – بدون دفع الآن</span>
                    <p class="mt-8 text-7xl font-extrabold leading-none text-[#93B4FF]">30<span
                            class="mr-3 text-2xl text-white">يومًا مجانًا</span></p>
                </div>
                <ul class="relative space-y-4 text-lg">
                    @foreach (['30 يومًا مجانية بالكامل', 'لا يلزم أي دفع لبدء التجربة', 'استكشف OTABEA قبل اختيار الباقة'] as $point)
                        <li class="flex gap-3"><span class="text-[#93B4FF]">✓</span>{{ $point }}</li>
                    @endforeach
                </ul>
            </aside>

            {{-- TODO: الـ action مجرد placeholder، اربطه بالـ route الحقيقي لما يتعمل --}}
            <form method="POST" action="{{ url('auth/signup/center') }}" class="space-y-6 p-8 md:p-10 lg:col-span-3">@csrf
                <div>
                    <h1 class="text-3xl font-extrabold">ابدأ رحلتك مع OTABEA</h1>
                    <p class="mt-3 leading-8 text-[#64748B]">أنشئ حساب سنترك الآن واستمتع بـ30 يومًا مجانًا لإدارة الطلاب
                        والمدرسين والحضور والاشتراكات بسهولة من مكان واحد.</p>
                </div>
                <div class="grid gap-5 md:grid-cols-2">
                    @include('public-pages.components.input', [
                        'name' => 'center_name',
                        'label' => 'اسم السنتر',
                        'icon' => 'M4 20V5h10v15M14 9h6v11M8 9h2M8 13h2',
                        'type' => 'text',
                        'attrs' => 'placeholder="مثال: سنتر النور" ',
                    ])
                    @include('public-pages.components.input', [
                        'name' => 'manager_name',
                        'label' => 'اسم مدير السنتر',
                        'icon' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0',
                        'type' => 'text',
                        'attrs' => 'placeholder="الاسم بالكامل" ',
                    ])
                    @include('public-pages.components.input', [
                        'name' => 'phone',
                        'label' => 'رقم الموبايل',
                        'icon' => 'M7 3h10v18H7zM11 18h2',
                        'type' => 'tel',
                        'attrs' =>
                            'placeholder="01xxxxxxxxx" pattern="01[0125][0-9]{8}" title="رقم موبايل مصري من 11 رقم" dir="ltr"',
                    ])
                    @include('public-pages.components.input', [
                        'name' => 'email',
                        'label' => 'البريد الإلكتروني',
                        'icon' => 'M3 6h18v12H3zM3 7l9 7 9-7',
                        'type' => 'email',
                        'attrs' => 'placeholder="name@example.com" dir="ltr"',
                    ])
                    <div><label for="password" class="mb-1.5 block text-sm font-bold">كلمة المرور</label>
                        <div class="relative"><input id="password" name="password" type="password" required minlength="8"
                                dir="ltr" autocomplete="new-password" placeholder="8 حروف أو أكثر"
                                class="w-full rounded-xl border bg-slate-50 py-3.5 pl-16 pr-4 focus:border-[#2563EB] focus:bg-white {{ $errors->has('password') ? 'border-red-400' : 'border-slate-200' }}">
                            <button type="button" class="absolute inset-y-0 left-4 text-sm font-bold text-[#2563EB]"
                                onclick="const i=document.getElementById('password');i.type=i.type==='password'?'text':'password';this.textContent=i.type==='password'?'إظهار':'إخفاء'">إظهار</button>
                        </div>
                        @error('password')
                            <small class="mt-1 block rounded-lg bg-red-50 px-3 py-1.5 text-red-700">{{ $message }}</small>
                        @enderror
                    </div>
                    <div><label for="password_confirmation" class="mb-1.5 block text-sm font-bold">تأكيد كلمة المرور</label>
                        <div class="relative"><input id="password_confirmation" name="password_confirmation" type="password"
                                required minlength="8" dir="ltr" autocomplete="new-password"
                                placeholder="أعد كتابة كلمة المرور"
                                class="w-full rounded-xl border bg-slate-50 py-3.5 pl-16 pr-4 focus:border-[#2563EB] focus:bg-white {{ $errors->has('password_confirmation') ? 'border-red-400' : 'border-slate-200' }}">
                            <button type="button" class="absolute inset-y-0 left-4 text-sm font-bold text-[#2563EB]"
                                onclick="const i=document.getElementById('password_confirmation');i.type=i.type==='password'?'text':'password';this.textContent=i.type==='password'?'إظهار':'إخفاء'">إظهار</button>
                        </div>
                        @error('password_confirmation')
                            <small class="mt-1 block rounded-lg bg-red-50 px-3 py-1.5 text-red-700">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <button class="w-full rounded-xl bg-[#2563EB] py-4 text-lg font-bold text-white hover:bg-blue-700">إنشاء
                    الحساب وبدء التجربة المجانية</button>
                <p class="text-center text-[#64748B]">عندك حساب؟ <a class="font-bold text-[#2563EB]"
                        href="{{ url('auth/login') }}">سجّل دخولك</a></p>
            </form>
        </div>
    </section>
@endsection
