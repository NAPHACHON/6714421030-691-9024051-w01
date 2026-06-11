<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bio - Naphachon Sianglo</title>
    
    <!-- Google Fonts for Outfit (EN) and Prompt (TH) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', 'Prompt', sans-serif;
        }
        .gradient-bg {
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.15), transparent 40%),
                        radial-gradient(circle at bottom left, rgba(168, 85, 247, 0.15), transparent 40%),
                        #0b0f19;
        }
    </style>
</head>
<body class="gradient-bg min-h-screen text-slate-100 flex flex-col items-center justify-center p-4 md:p-8">

    <div class="relative w-full max-w-md bg-slate-900/60 backdrop-blur-xl border border-slate-800 rounded-3xl overflow-hidden shadow-2xl transition-all duration-300 hover:shadow-indigo-500/5 hover:border-slate-700/80">
        
        <!-- Header Image banner -->
        <div class="relative h-64 overflow-hidden">
            <img src="{{ asset('imgs/bio.jpg') }}" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105" alt="Naphachon Sianglo Activity">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
            
            <!-- Live Indicator Badge -->
            <div class="absolute top-4 left-4 flex items-center gap-2 px-3 py-1 rounded-full bg-slate-900/80 backdrop-blur-md border border-slate-700 text-xs font-semibold text-emerald-400">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                Active Now
            </div>
        </div>

        <!-- Profile / Info Content -->
        <div class="p-6 md:p-8 space-y-6">
            
            <!-- Name & ID -->
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                        Student Portfolio
                    </span>
                </div>
                <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-white via-slate-200 to-indigo-300 tracking-tight">
                    Naphachon Sianglo
                </h1>
                <p class="text-lg text-slate-400 font-medium">
                    นภจร เซี่ยงโหล
                </p>
                <div class="flex items-center gap-3 mt-1.5 text-sm text-slate-500">
                    <span class="font-mono bg-slate-950 px-2 py-0.5 rounded border border-slate-800">
                        ID: 6714421030
                    </span>
                    <span>•</span>
                    <span>Week 01</span>
                </div>
            </div>

            <hr class="border-slate-800">

            <!-- Bio / About -->
            <div class="space-y-3">
                <h2 class="text-sm font-semibold uppercase tracking-wider text-indigo-400">About Me</h2>
                <p class="text-slate-300 leading-relaxed text-sm">
                    ยินดีต้อนรับครับ! ผมเป็นนักศึกษาสาขาวิทยาการคอมพิวเตอร์ (Computer Science) กำลังศึกษาและพัฒนาเว็บแอปพลิเคชันด้วยเทคโนโลยีสมัยใหม่ เช่น Laravel และ Tailwind CSS
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 flex flex-col gap-3">
                <a href="mailto:6714421030@email.com" class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 font-semibold text-sm transition-all duration-200 shadow-lg shadow-indigo-600/20 hover:shadow-indigo-500/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Contact Me
                </a>
                
                <a href="{{ url('/welcome') }}" class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-slate-800 hover:bg-slate-700/80 border border-slate-700/60 font-semibold text-sm transition-all duration-200 text-slate-300">
                    Go to Welcome Page
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-slate-950/40 border-t border-slate-900 text-center">
            <p class="text-xs text-slate-600">
                © 2026 Naphachon Sianglo. All rights reserved.
            </p>
        </div>
        
    </div>

</body>
</html>