@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#0B0F14] text-[#F3F4F6]">
    <nav class="border-b border-gray-800 bg-[#111827]">
        <div class="max-w-5xl mx-auto px-6 py-5 flex justify-between items-center">
            <a href="/" class="text-2xl font-black tracking-tight">HACK<span class="text-blue-500">NEWS</span></a>
            <div class="flex gap-6 text-sm text-gray-300">
                <a href="/" class="hover:text-blue-400 transition">Home</a>
                <a href="{{ route('about') }}" class="hover:text-blue-400 transition">About</a>
                <a href="{{ route('contact') }}" class="hover:text-blue-400 transition">Contact</a>
            </div>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-14">
        <h1 class="text-4xl font-black leading-tight">Privacy Policy</h1>
        <div class="mt-8 space-y-5 text-gray-300 leading-8">

            <p>This page explains, in plain language, how HackNews handles information when you visit this website. It will be updated as the site grows.</p>
            <h2 class="text-2xl font-bold text-gray-100 pt-4">Information we collect</h2>
            <p>Like most websites, our server may record basic technical information such as your IP address, browser type, the pages you visit and the time of your visit. This is used to keep the site working, secure and reliable.</p>
            <h2 class="text-2xl font-bold text-gray-100 pt-4">Cookies</h2>
            <p>The site may use cookies that are needed for basic functions, such as keeping an administrator signed in. If we add analytics or advertising services later, those services may set their own cookies to measure visits or show relevant ads.</p>
            <h2 class="text-2xl font-bold text-gray-100 pt-4">Analytics and advertising</h2>
            <p>We may add privacy-respecting analytics and, in the future, advertising such as Google AdSense to support the site. If that happens, this policy will name the services used and explain the choices available to you, including how to control ad personalisation through your browser or Google account settings.</p>
            <h2 class="text-2xl font-bold text-gray-100 pt-4">What we do not do</h2>
            <p>We do not sell your personal information. We do not ask readers for passwords or payment details to read articles.</p>
            <h2 class="text-2xl font-bold text-gray-100 pt-4">Changes to this policy</h2>
            <p>If this policy changes, the updated version will be published on this page.</p>

        </div>
    </main>

    <footer class="border-t border-gray-800 bg-[#111827] mt-16">
        <div class="max-w-5xl mx-auto px-6 py-8 flex flex-col md:flex-row justify-between gap-4">
            <div class="font-black text-xl">HACK<span class="text-blue-500">NEWS</span></div>
            <nav class="flex gap-6 text-sm text-gray-400">
                <a href="{{ route('about') }}" class="hover:text-blue-400 transition">About</a>
                <a href="{{ route('contact') }}" class="hover:text-blue-400 transition">Contact</a>
                <a href="{{ route('privacy') }}" class="hover:text-blue-400 transition">Privacy Policy</a>
            </nav>
            <p class="text-gray-500 text-sm">© {{ date('Y') }} Hack News. Stay Secure. Stay Informed.</p>
        </div>
    </footer>
</div>
@endsection
