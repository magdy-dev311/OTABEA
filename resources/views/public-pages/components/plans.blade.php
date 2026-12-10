@php $plans=[
['Basic',199,['إدارة الطلاب','الحضور بالـ QR','إدارة الاشتراكات']],
['Pro',399,['كل مميزات Basic','إشعارات أولياء الأمور','تقارير وتحليلات متقدمة','متابعة الأداء الدراسي']],
['Center',799,['كل مميزات Pro','فروع متعددة','صلاحيات للمستخدمين','تقارير تشغيلية ومالية']]]; @endphp
<section class="mx-auto grid max-w-6xl items-start gap-6 px-5 py-16 md:grid-cols-3">
@foreach($plans as [$n,$price,$items])
<div class="rounded-2xl bg-white p-7 {{ $n==='Pro'?'border-2 border-[#2563EB]':'border border-slate-200' }}">
<h3 class="text-xl font-bold">{{ $n }}</h3><p class="my-4"><b class="text-4xl">{{ $price }}</b> ج.م / شهريًا</p>
<ul class="space-y-3 text-[#64748B]">@foreach($items as $i)<li>✓ {{ $i }}</li>@endforeach</ul>
<a href="{{ url('contact') }}" class="mt-7 block rounded-lg bg-[#0F172A] py-3 text-center text-white hover:bg-[#2563EB]">اطلب الباقة</a></div>
@endforeach
</section>
