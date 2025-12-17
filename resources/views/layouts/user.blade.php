<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Watch!t Kids</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600&family=Baloo+2:wght@600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Fredoka", Inter, ui-sans-serif;
        }
        h1,h2,h3 { font-family:"Baloo 2", cursive; }
    </style>

    @livewireStyles
</head>

<body class="min-h-screen bg-gradient-to-b from-sky-200 to-sky-100">

    {{ $slot }}

    @livewireScripts
    @stack('scripts')
</body>
</html>
