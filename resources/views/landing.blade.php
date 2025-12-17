        <!DOCTYPE html>
        <html lang="en">
        <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width,initial-scale=1" />
        <title>Watch!t Kids — Play, Watch, Learn!</title>
        <script src="https://cdn.tailwindcss.com"></script>

        <style>
        :root{
            --sky-1:#bfefff;
            --sky-2:#e7fbff;
            --outline:rgba(0,0,0,0.10);
            --accent:#ffd57e;
        }
        body{
            margin:0;
            font-family:"Poppins", Inter, system-ui, sans-serif;
            background:linear-gradient(180deg,var(--sky-1),var(--sky-2));
            overflow-x:hidden;
        }
        .cartoon{
            border:4px solid var(--outline);
            border-radius:18px;
            background:white;
            box-shadow:6px 6px 0 rgba(0,0,0,0.06);
        }
        #cloudLayer{position:fixed; inset:0; pointer-events:none; z-index:0; opacity:.45;}
        .cloud{position:absolute; background:#fff; border-radius:999px; filter:drop-shadow(0 10px 20px rgba(0,0,0,0.06));}
        @media (max-width:640px){
            .cartoon{border-width:3px;border-radius:14px;}
        }

        @keyframes floatSlow {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-12px); }
        100% { transform: translateY(0px); }
    }
    .animate-float-slow {
        animation: floatSlow 4.5s ease-in-out infinite;
    }

    @media (max-width:640px){
        #decorLayer img { opacity: .55; transform: scale(.75); }
    }


        </style>
        </head>

        <body>

<!-- DECORATIONS -->
<div id="decorLayer" class="pointer-events-none fixed inset-0 z-[5]">
    <!-- Balloon -->
        <div class="w-24 opacity-70 absolute left-[5%] top-[25%] animate-float-slow">🐣</div>

    <!-- Rainbow -->
    <div  class="w-40 opacity-80 absolute right-[6%] top-[18%]">🐣</div>

    <!-- Stars -->
    <div class="absolute left-[18%] top-[55%] text-yellow-300 text-3xl rotate-12">✨</div>
    <div class="absolute right-[25%] top-[62%] text-yellow-300 text-2xl">✨</div>

    <!-- Small foreground clouds -->
    <div class="cloud w-24 h-10 absolute bottom-[12%] left-[12%] opacity-50"></div>
    <div class="cloud w-20 h-8 absolute bottom-[18%] right-[10%] opacity-45"></div>
</div>



        <!-- CLOUD BG -->
        <div id="cloudLayer"></div>

        <!-- NAV -->
        <nav class="relative z-20 max-w-7xl mx-auto px-6 md:px-12 py-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="text-6xl">🐣</div>
            <div>
            <h1 class="text-2xl font-extrabold text-blue-900">Watch!t Kids</h1>
            <p class="text-blue-700 text-sm">Safe • Fun • Kid-friendly</p>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Get Started</a>
        </div>
        </nav>

        <!-- HERO -->
        <section class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 py-14 md:py-20 flex flex-col md:flex-row items-center gap-10">

        <div class="flex-1">
            <h2 class="text-4xl md:text-5xl font-extrabold text-blue-900 leading-tight">
            Playful Entertainment<br>Made <span class="text-amber-500">Just for Kids</span> 🎉
            </h2>

            <p class="text-blue-800 mt-4 text-lg max-w-md">
            Watch cartoons, play mini-games, explore fun adventures — all in a safe space designed specially for children.
            </p>

            <div class="mt-6 flex gap-4">
            <a href="signup.html" class="px-6 py-3 bg-yellow-300 cartoon text-blue-900 font-bold hover:bg-yellow-400">
                Start Playing!
            </a>
            <a href="#features" class="px-6 py-3 bg-white cartoon font-semibold text-blue-900 hover:bg-yellow-100">
                Learn More
            </a>
            </div>
        </div>

        <div class="flex-1 flex justify-center">
            <div class="cartoon p-3">
            <img 
                src="https://i.pinimg.com/1200x/60/08/30/6008305a58748a40e0098d2aa89c28b1.jpg" 
                class="rounded-xl w-72 h-72 object-cover">
            </div>
        </div>

        </section>

        <!-- FEATURES -->
        <section id="features" class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 mt-10 mb-20">
        <h3 class="text-3xl font-extrabold text-blue-900 text-center mb-10">Why Kids Love Watch!t Kids</h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="cartoon p-6 text-center">
            <div class="text-5xl mb-3">🎬</div>
            <h4 class="font-bold text-blue-900 text-xl mb-2">Fun Cartoons</h4>
            <p class="text-blue-700 text-sm">Thousands of safe, kid-friendly videos.</p>
            </div>

            <div class="cartoon p-6 text-center">
            <div class="text-5xl mb-3">🎮</div>
            <h4 class="font-bold text-blue-900 text-xl mb-2">Mini Games</h4>
            <p class="text-blue-700 text-sm">Play simple games like Bubble Pop!</p>
            </div>

            <div class="cartoon p-6 text-center">
            <div class="text-5xl mb-3">🛡️</div>
            <h4 class="font-bold text-blue-900 text-xl mb-2">Safe for Kids</h4>
            <p class="text-blue-700 text-sm">No harmful content. Full parental control.</p>
            </div>

        </div>
        </section>

        <!-- TESTIMONIAL -->
        <section class="relative z-10 max-w-7xl mx-auto px-6 md:px-12 mb-20">
        <h3 class="text-3xl font-extrabold text-blue-900 text-center mb-10">Kids Are Loving It!</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <div class="cartoon p-6 flex gap-4 items-center">
            <img src="https://i.pinimg.com/1200x/60/08/30/6008305a58748a40e0098d2aa89c28b1.jpg" class="w-20 h-20 object-cover rounded-full">
            <div>
                <h4 class="font-bold text-blue-900">Rara (Age 7)</h4>
                <p class="text-sm text-blue-700">"Aku suka game gelembungnya!! Seru banget! 💛"</p>
            </div>
            </div>

            <div class="cartoon p-6 flex gap-4 items-center">
            <img src="https://i.pinimg.com/1200x/60/08/30/6008305a58748a40e0098d2aa89c28b1.jpg" class="w-20 h-20 object-cover rounded-full">
            <div>
                <h4 class="font-bold text-blue-900">Bimo (Age 6)</h4>
                <p class="text-sm text-blue-700">"Filmnya banyak banget dan lucu semua!"</p>
            </div>
            </div>

        </div>
        </section>

        <!-- CTA -->
        <section class="relative z-10 max-w-4xl mx-auto text-center mb-24">
        <div class="cartoon p-10">
            <h3 class="text-3xl font-extrabold text-blue-900 mb-3">Ready to Play?</h3>
            <p class="text-blue-700 mb-6">
            Join thousands of happy kids enjoying safe entertainment every day!
            </p>
            <a href="signup.html" class="px-8 py-3 bg-yellow-300 cartoon text-blue-900 font-bold hover:bg-yellow-400">
            Create Account Now
            </a>
        </div>
        </section>

        <!-- FOOTER -->
        <footer class="relative z-10 text-center py-6 text-blue-900 font-semibold">
        © 2025 Watch!t Kids — Play & Learn 🐣
        </footer>

        <script>
        (function makeClouds(){
        const layer=document.getElementById('cloudLayer');
        const count = window.innerWidth < 640 ? 10 : 18;
        for(let i=0;i<count;i++){
            const c=document.createElement('div');
            c.className='cloud';
            const w=80+Math.random()*240;
            const h=w*(0.3+Math.random()*0.2);
            c.style.width=w+'px';
            c.style.height=h+'px';
            c.style.top=Math.random()*80+'vh';
            c.style.left=(-30 - Math.random()*30)+'vw';
            c.style.opacity=(0.15+Math.random()*0.35).toFixed(2);
            c.style.borderRadius=h+'px';
            c.style.animation=`moveCloud ${25+Math.random()*40}s linear infinite`;
            layer.appendChild(c);
        }
        })();
        </script>

        <style>
        @keyframes moveCloud{
        from{ transform:translateX(0); }
        to{ transform:translateX(140vw); }
        }
        </style>

        </body>
        </html>
