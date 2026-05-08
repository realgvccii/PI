<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-900 text-white min-h-screen">

    <nav class="flex justify-between items-center p-6 border-b border-slate-700">
        <h1 class="text-3xl font-black text-cyan-400">
            FundED Dashboard
        </h1>

        <div class="flex gap-4">

            <a href="/"
               class="bg-slate-700 px-4 py-2 rounded-xl hover:bg-slate-600">
                Home
            </a>

            <a href="/create"
               class="bg-cyan-500 px-4 py-2 rounded-xl hover:bg-cyan-600">
                Create Project
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    class="bg-red-500 px-4 py-2 rounded-xl hover:bg-red-600">
                    Logout
                </button>
            </form>

        </div>
    </nav>


    <div class="max-w-6xl mx-auto py-12 px-6">

        <h2 class="text-4xl font-black mb-8">
            Your Projects
        </h2>

        <div class="grid md:grid-cols-3 gap-6">

            @forelse($projects as $project)

            <div class="bg-slate-800 p-6 rounded-3xl shadow-2xl">

                <div class="flex justify-between items-center mb-4">
                    <span class="bg-cyan-500/20 text-cyan-300 px-3 py-1 rounded-full text-sm">
                        Active
                    </span>

                    <span class="text-sm text-gray-400">
                        Live
                    </span>
                </div>

                <h3 class="text-2xl font-bold mb-3">
                    {{ $project->title }}
                </h3>

                <p class="text-gray-300 mb-4">
                    {{ $project->description }}
                </p>

                <div class="mb-3">
                    <div class="w-full bg-slate-700 rounded-full h-3">

                        <div
                            class="bg-cyan-400 h-3 rounded-full"
                            style="width: {{ min(($project->progress / max($project->goal,1))*100,100) }}%">
                        </div>

                    </div>
                </div>

                <p class="text-sm text-gray-400">
                    Goal: ${{ $project->goal }}
                </p>

            </div>

            @empty

            <div class="text-gray-400">
                No projects yet.
            </div>

            @endforelse

        </div>

    </div>

</body>
</html>
