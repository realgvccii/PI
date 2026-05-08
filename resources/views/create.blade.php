<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Project</title>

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

<body class="text-white min-h-screen flex items-center justify-center p-10">

    <div class="glass w-full max-w-2xl p-10 rounded-3xl shadow-2xl">

        <div class="mb-8 text-center">
            <h1 class="text-4xl font-black mb-3 text-cyan-400">
                Launch Your Project
            </h1>

            <p class="text-gray-300">
                Create a campaign and start raising support from contributors.
            </p>
        </div>

        <form action="/store" method="POST" class="space-y-6">
            @csrf

            <!-- TITLE -->
            <div>
                <label class="block mb-2 text-gray-300">
                    Project Title
                </label>

                <input
                    type="text"
                    name="title"
                    placeholder="AI Education Platform"
                    class="w-full bg-slate-900 border border-slate-700 p-4 rounded-2xl outline-none focus:border-cyan-400"
                    required
                >
            </div>

            <!-- DESCRIPTION -->
            <div>
                <label class="block mb-2 text-gray-300">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="5"
                    placeholder="Describe your idea and goals..."
                    class="w-full bg-slate-900 border border-slate-700 p-4 rounded-2xl outline-none focus:border-cyan-400"
                    required
                ></textarea>
            </div>

            <!-- GOAL -->
            <div>
                <label class="block mb-2 text-gray-300">
                    Funding Goal ($)
                </label>

                <input
                    type="number"
                    name="goal"
                    placeholder="5000"
                    class="w-full bg-slate-900 border border-slate-700 p-4 rounded-2xl outline-none focus:border-cyan-400"
                    required
                >
            </div>

            <!-- CATEGORY -->
            <div>
                <label class="block mb-2 text-gray-300">
                    Project Category
                </label>

                <select
                    name="category"
                    class="w-full bg-slate-900 border border-slate-700 p-4 rounded-2xl outline-none focus:border-cyan-400"
                >
                    <option>Technology</option>
                    <option>Education</option>
                    <option>Health</option>
                    <option>Environment</option>
                    <option>Business</option>
                </select>
            </div>

            <!-- IMAGE -->
            <div>
                <label class="block mb-2 text-gray-300">
                    Project Image URL
                </label>

                <input
                    type="text"
                    name="image"
                    placeholder="https://example.com/image.jpg"
                    class="w-full bg-slate-900 border border-slate-700 p-4 rounded-2xl outline-none focus:border-cyan-400"
                >
            </div>

            <!-- FEATURES -->
            <div class="grid grid-cols-2 gap-4">

                <div class="glass p-4 rounded-2xl text-center">
                    <div class="text-3xl mb-2">📈</div>
                    <p class="text-sm text-gray-300">
                        Track Progress
                    </p>
                </div>

                <div class="glass p-4 rounded-2xl text-center">
                    <div class="text-3xl mb-2">💬</div>
                    <p class="text-sm text-gray-300">
                        Community Support
                    </p>
                </div>

            </div>

            <!-- BUTTON -->
            <button
                type="submit"
                class="w-full bg-gradient-to-r from-cyan-500 to-blue-600 hover:scale-105 transition duration-300 py-4 rounded-2xl text-lg font-bold shadow-2xl"
            >
                🚀 Launch Campaign
            </button>

        </form>

        <!-- BACK -->
        <a
            href="/"
            class="block text-center mt-6 text-gray-400 hover:text-cyan-400 transition"
        >
            ← Back to Home
        </a>

    </div>

</body>
</html>