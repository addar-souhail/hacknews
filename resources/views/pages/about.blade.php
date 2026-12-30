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
        <h1 class="text-4xl font-black leading-tight">About HackNews</h1>
        <div class="mt-8 space-y-5 text-gray-300 leading-8">

            <p>HackNews is a small, independent cybersecurity publication. We write clear, practical guides and explainers about online threats, privacy, artificial intelligence and the tools people use every day.</p>
            <p>Our goal is simple: help everyday readers understand real risks without fear or hype, and give them steps they can actually follow to protect their accounts, phones, computers and families.</p>
            <p>We publish original articles written for this site. When we mention a product or a technique, we explain what it does, where it helps, and where its limits are. We do not copy articles from other publications.</p>
            <p>HackNews is a young project and it is growing step by step. New guides are added regularly, and older articles are reviewed when advice changes.</p>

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
