@extends('public-pages.layouts.app')
@section('title','تواصل معنا')
@section('content')
<section class="mx-auto my-14 max-w-md px-5"><h1 class="text-3xl font-bold">تواصل معنا</h1><p class="mt-2 text-[#64748B]">ابعت لنا سؤالك</p><form method="POST" class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-6">@csrf
@include('public-pages.components.field',['name'=>'name','label'=>'الاسم','type'=>'text','attrs'=>''])
@include('public-pages.components.field',['name'=>'email','label'=>'البريد الإلكتروني','type'=>'email','attrs'=>''])
@include('public-pages.components.field',['name'=>'phone','label'=>'رقم الموبايل','type'=>'tel','attrs'=>'pattern="01[0125][0-9]{8}" title="رقم موبايل مصري من 11 رقم"'])
<label class="block"><span class="mb-1 block font-medium">الرسالة</span><textarea name="message" rows="5" required minlength="10" class="w-full rounded-lg border border-slate-300 px-4 py-3">{{ old('message') }}</textarea></label>
<button class="w-full rounded-lg bg-[#2563EB] py-3 font-bold text-white hover:bg-blue-700">إرسال الرسالة</button></form></section>
@endsection
