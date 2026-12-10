<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','الرئيسية') | OTABEA</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;700;800&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
@vite(['resources/css/app.css','resources/js/app.js'])
<style>body{font-family:Cairo,sans-serif}h1,h2,h3{font-family:Cairo,sans-serif}:focus-visible{outline:3px solid #6366F1;outline-offset:2px}</style>
</head>
<body class="flex min-h-screen flex-col bg-[#F8FAFC] text-[#0F172A] antialiased">
@include('public-pages.components.navbar')
<main class="flex-1">@yield('content')</main>
@include('public-pages.components.footer')
<script>
document.querySelectorAll('[name=password_confirmation]').forEach(c=>{
 const p=c.form.password, f=()=>c.setCustomValidity(c.value===p.value?'':'كلمتا المرور غير متطابقتين');
 c.addEventListener('input',f); p.addEventListener('input',f);
});
</script>
</body></html>
