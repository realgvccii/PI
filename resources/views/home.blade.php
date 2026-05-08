<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FundED</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #0f172a;
        }

        .glass {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>

<body class="text-white min-h-screen">

    <!-- NAVBAR -->
    <nav class="flex justify-between items-center px-10 py-6 border-b border-gray-800">
        <div>
            <h1 class="text-3xl font-black tracking-wide text-cyan-400">
                FundED
            </h1>
        </div>

        <div class="space-x-4">
            <a href="/" class="hover:text-cyan-400 transition">Home</a>
            <a href="/create" class="bg-cyan-500 hover:bg-cyan-600 px-5 py-2 rounded-xl transition">
                Create Project
            </a>
        </div>
    </nav>


    <!-- HERO SECTION -->
    <section class="max-w-7xl mx-auto px-10 py-16 grid md:grid-cols-2 gap-10 items-center">

        <div>
            <p class="uppercase text-cyan-400 tracking-widest mb-3">
                Student Innovation Platform
            </p>

            <h1 class="text-6xl font-black leading-tight mb-6">
                Fund the next
                <span class="text-cyan-400">student breakthrough</span>
            </h1>

            <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                A crowdfunding platform where students launch projects,
                raise support, track progress, and collaborate with contributors.
            </p>

            <div class="flex gap-4">
                <a href="/create" class="bg-cyan-500 hover:bg-cyan-600 px-6 py-3 rounded-2xl font-semibold transition">
                    Launch Project
                </a>

                <a href="/dashboard" class="border border-gray-600 px-6 py-3 rounded-2xl hover:border-cyan-400 transition">
                    Explore Projects
                </a>
            </div>
        </div>


        <!-- STATS -->
        <div class="grid grid-cols-2 gap-5">

            <div class="glass rounded-3xl p-6">
                <h2 class="text-4xl font-black text-cyan-400">120+</h2>
                <p class="text-gray-300 mt-2">Projects Created</p>
            </div>

            <div class="glass rounded-3xl p-6">
                <h2 class="text-4xl font-black text-green-400">$45K</h2>
                <p class="text-gray-300 mt-2">Funds Raised</p>
            </div>

            <div class="glass rounded-3xl p-6">
                <h2 class="text-4xl font-black text-pink-400">300+</h2>
</html>
