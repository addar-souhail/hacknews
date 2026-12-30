
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'HackNews | Cybersecurity News' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'HackNews publishes clear, practical cybersecurity news, guides and explainers to help you stay safe online.' }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="min-h-screen bg-[#0B0F14] text-[#F3F4F6] antialiased">

    {{ $slot ?? '' }}
    @yield('content')

    @livewireScripts
</body>
</html>
