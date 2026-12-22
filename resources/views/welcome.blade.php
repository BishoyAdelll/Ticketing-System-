<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAL Paris 2026 - AM Group</title>

    <!-- Tailwind Vite Asset -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Livewire Styles -->
    @livewireStyles
</head>

<body class="bg-[#f7f7f3]  ">
<header class="relative w-full overflow-hidden shadow-md m-0 p-0">
    <!-- اللوجو في الزاوية اليسرى فوق البانر -->
    <div class="absolute top-4 left-6 md:top-6 md:left-10 z-20">
        <img 
            src="{{ asset('logo.png') }}" 
            alt="Logo" 
            class="h-10 md:h-14 w-auto object-contain drop-shadow-md"
        >
    </div>

    <!-- صورة البنر بعرض الشاشة بالكامل بدون حواف -->
    <div class="w-full m-0 p-0 leading-none">
        <img 
            src="{{ asset('banner2.png') }}"
            alt="REAL ESTATE INQUIRY" 
            class="w-full h-auto block object-cover max-h-[250px] md:max-h-[350px] lg:max-h-[450px]"
        >
    </div>
</header>

    <section class=" py-16 px-4">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <!-- النصوص والوصف -->
            <div>
                <h6 class="text-[#186049] my-3 tracking-wider uppercase font-semibold text-sm">
                    <b>REAL ESTATE INQUIRY</b>
                </h6>
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                 Find Your Dream <br class="hidden sm:inline"> Property
                </h2>
                <p class="text-lg sm:text-xl font-light text-[#144e3b] leading-relaxed">
                   Tell us your preferences and our consultants will reach out with the best options tailored to your budget and desired location.
                </p>
            </div>

            <!-- صورة البانر (Banner Image) -->
            <div class="relative w-full rounded-3xl overflow-hidden shadow-xl border border-gray-100 bg-white">
                <img src="{{ asset('banner.jpg') }}" alt="AM Group SIAL Paris"
                    class="w-full h-[350px] sm:h-[400px] object-cover">

                <!-- طبقة تدرج لجمالية التصميم (اختياري) -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent pointer-events-none"></div>
            </div>

        </div>
    </section>
    <!-- استدعاء Livewire Component هنا -->
    <livewire:lead-form />

    <!-- Livewire Scripts -->
    @livewireScripts
</body>

</html>