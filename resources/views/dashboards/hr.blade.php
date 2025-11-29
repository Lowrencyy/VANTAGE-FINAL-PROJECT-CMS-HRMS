<x-dashlayout>
    <h1 class="text-2xl font-bold mb-4">HR Dashboard</h1>

    <p class="mb-4 text-sm text-gray-600">
        Welcome, {{ $user->name }} ({{ $user->role }}).
    </p>

    <h2 class="text-xl font-semibold mb-3">My Assigned Tasks</h2>

    @if ($myTasks->isEmpty())
        <p class="text-gray-500 text-sm">
            Walang tasks na naka-assign sa iyo sa ngayon.
        </p>
    @else
        <div class="card">
            <div class="p-4">
                <table class="w-full divide-y divide-gray-300 dark:divide-gray-700 text-sm">
                    <thead class="bg-slate-300 bg-opacity-20 dark:bg-slate-800">
                        <tr>
                            <th class="py-2 px-3 text-left">ID</th>
                            <th class="py-2 px-3 text-left">Title</th>
                            <th class="py-2 px-3 text-left">Assigned By</th>
                            <th class="py-2 px-3 text-left">Priority</th>
                            <th class="py-2 px-3 text-left">Status</th>
                            <th class="py-2 px-3 text-left">Due Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($myTasks as $task)
                            <tr>
                                <td class="py-2 px-3 font-medium">#{{ $task->id }}</td>
                                <td class="py-2 px-3">{{ $task->title }}</td>
                                <td class="py-2 px-3">
                                    {{ optional($task->assigner)->name ?? 'N/A' }}
                                </td>
                                <td class="py-2 px-3">{{ $task->priority }}</td>
                                <td class="py-2 px-3">{{ $task->status }}</td>
                                <td class="py-2 px-3">
                                    {{ $task->due_date?->format('Y-m-d') ?? '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-dashlayout>
