@extends('public-pages.layouts.app')
@section('title','تسجيل الدخول')
@section('content')
<section class="mx-auto my-12 max-w-4xl px-5">
<div class="grid overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl md:grid-cols-2">
<div class="hidden flex-col justify-center bg-[#0F172A] p-10 text-white md:flex">
<h2 class="text-3xl font-bold leading-relaxed">أهلاً بيك من تاني</h2><p class="mt-3 text-slate-300">كل متابعتك مستنياك في مكان واحد.</p>
<ul class="mt-8 space-y-3"><li>✓ الحضور والغياب</li><li>✓ النتائج والتقييمات</li><li>✓ الاشتراكات والمدفوعات</li></ul></div>
<form method="POST" class="space-y-5 p-7 md:p-10">@csrf
<h1 class="text-2xl font-bold">تسجيل الدخول</h1>
<label class="block"><span class="mb-2 block font-medium">البريد أو رقم الموبايل</span>
<input name="login" value="{{ old('login') }}" required autocomplete="username" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 focus:border-[#2563EB] focus:bg-white">@error('login')<small class="text-red-600">{{ $message }}</small>@enderror</label>
<div><label for="password" class="mb-2 block font-medium">كلمة المرور</label>
<div class="relative"><input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 focus:border-[#2563EB] focus:bg-white pl-16">
<button type="button" class="absolute inset-y-0 left-4 text-sm text-[#2563EB]" onclick="const i=document.getElementById('password');i.type=i.type==='password'?'text':'password';this.textContent=i.type==='password'?'إظهار':'إخفاء'">إظهار</button></div>
@error('password')<small class="text-red-600">{{ $message }}</small>@enderror</div>
<div class="flex justify-between text-sm"><label class="flex items-center gap-2"><input type="checkbox" name="remember"> تذكرني</label><a class="text-[#2563EB]" href="{{ url('auth/forgot-password') }}">نسيت كلمة المرور؟</a></div>
<button class="w-full rounded-xl bg-[#2563EB] py-3.5 font-bold text-white hover:bg-blue-700">دخول</button>
<p class="text-center text-[#64748B]">معندكش حساب؟ <a class="font-bold text-[#2563EB]" href="{{ url('auth/signup') }}">سجل الآن</a></p>
</form></div></section>
@endsection
