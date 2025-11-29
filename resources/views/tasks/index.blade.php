<x-dashlayout>
    <main>
        @php
            $totalTasks      = $tasks->count();
            $pendingTasks    = $tasks->where('status', 'pending')->count();
            $inProgressTasks = $tasks->where('status', 'in_progress')->count();
            $completedTasks  = $tasks->where('status', 'completed')->count();

            $priorityLabels = [
                'normal'      => 'Normal',
                'high'        => 'High',
                'urgent'      => 'Urgent',
                'very_urgent' => 'Very Urgent',
            ];

            $statusLabels = [
                'pending'     => 'Pending',
                'in_progress' => 'In Progress',
                'completed'   => 'Completed',
            ];

            $currentUserId = auth()->id();
        @endphp

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- TOP CARDS --}}
        <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1 gap-6">
            <div class="card">
                <div class="p-5">
                    <div class="flex justify-between">
                        <div class="w-20 h-20 rounded-full inline-flex items-center justify-center bg-primary/25">
                            <i class="mgc_tag_line text-4xl text-primary"></i>
                        </div>
                        <div class="text-right">
                            <h3 class="text-gray-700 mt-1 text-2xl font-bold mb-5 dark:text-gray-300">
                                {{ $totalTasks }}
                            </h3>
                            <p class="text-gray-500 mb-1 truncate dark:text-gray-400">Total Tasks</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="p-5">
                    <div class="flex justify-between">
                        <div class="w-20 h-20 rounded-full inline-flex items-center justify-center bg-yellow-100">
                            <i class="mgc_alarm_2_line text-4xl text-yellow-500"></i>
                        </div>
                        <div class="text-right">
                            <h3 class="text-gray-700 mt-1 text-2xl font-bold mb-5 dark:text-gray-300">
                                {{ $pendingTasks }}
                            </h3>
                            <p class="text-gray-500 mb-1 truncate dark:text-gray-400">Pending Tasks</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="p-5">
                    <div class="flex justify-between">
                        <div class="w-20 h-20 rounded-full inline-flex items-center justify-center bg-green-100">
                            <i class="mgc_check_line text-4xl text-green-500"></i>
                        </div>
                        <div class="text-right">
                            <h3 class="text-gray-700 mt-1 text-2xl font-bold mb-5 dark:text-gray-300">
                                {{ $inProgressTasks }}
                            </h3>
                            <p class="text-gray-500 mb-1 truncate dark:text-gray-400">In Progress Tasks</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="p-5">
                    <div class="flex justify-between">
                        <div class="w-20 h-20 rounded-full inline-flex items-center justify-center bg-red-100">
                            <i class="mgc_delete_line text-4xl text-red-500"></i>
                        </div>
                        <div class="text-right">
                            <h3 class="text-gray-700 mt-1 text-2xl font-bold mb-5 dark:text-gray-300">
                                {{ $completedTasks }}
                            </h3>
                            <p class="text-gray-500 mb-1 truncate dark:text-gray-400">Completed Tasks</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABLE + TOP ACTIONS --}}
        <div class="mt-6">
            <div class="card">
                <div class="flex flex-wrap justify-between items-center gap-2 p-6">
                    {{-- CREATE TASK BUTTON --}}
                    <button class="btn bg-primary text-white"
                            data-fc-type="modal"
                            data-fc-target="createTaskModal"
                            type="button">
                        <i class="mgc_add_circle_line me-2"></i> Create Task
                    </button>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="btn bg-success/25 text-lg font-medium text-success hover:text-white hover:bg-success">
                            <i class="mgc_settings_3_line"></i>
                        </button>
                        <button type="button" class="btn bg-dark/25 text-sm font-medium text-slate-900 dark:text-slate-200/70 hover:text-white hover:bg-dark/90">
                            Import
                        </button>
                        <button type="button" class="btn bg-dark/25 text-sm font-medium text-slate-900 dark:text-slate-200/70 hover:text-white hover:bg-dark/90">
                            Export
                        </button>
                    </div>
                </div>

                <div class="relative overflow-x-auto">
                    <table class="w-full divide-y divide-gray-300 dark:divide-gray-700">
                        <thead class="bg-slate-300 bg-opacity-20 border-t dark:bg-slate-800 divide-gray-300 dark:border-gray-700">
                            <tr>
                                <th class="py-3.5 ps-4 pe-3 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">ID</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Requested By</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Subject</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Assignee(s)</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Priority</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Status</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Created Date</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Due Date</th>
                                <th class="px-3 py-3.5 text-center text-sm font-semibold text-gray-900 dark:text-gray-200">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($tasks as $task)
                                @php
                                    $isMine = $task->assignees->contains('id', $currentUserId);
                                @endphp

                                <tr class="{{ $isMine ? 'bg-primary/5' : '' }}">
                                    {{-- ID --}}
                                    <td class="whitespace-nowrap py-4 ps-4 pe-3 text-sm font-medium text-gray-900 dark:text-gray-200">
                                        <b>#{{ $task->id }}</b>
                                    </td>

                                    {{-- Requested By --}}
                                    <td class="whitespace-nowrap py-4 pe-3 text-sm">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 flex-shrink-0 rounded-full bg-primary/20 flex items-center justify-center text-primary font-semibold">
                                                {{ strtoupper(mb_substr(optional($task->assigner)->name ?? '?', 0, 1)) }}
                                            </div>
                                            <div class="font-medium text-gray-900 dark:text-gray-200 ms-4">
                                                {{ optional($task->assigner)->name ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Subject --}}
                                    <td class="whitespace-nowrap py-4 pe-3 text-sm font-medium text-gray-900 dark:text-gray-200">
                                        {{ $task->title }}
                                    </td>

                                    {{-- Assignees --}}
                                    <td class="whitespace-nowrap py-4 px-3 text-sm">
                                        @if ($task->assignees->isEmpty())
                                            <span class="text-gray-500">Unassigned</span>
                                        @else
                                            <div class="flex flex-wrap gap-1">
                                                @foreach ($task->assignees as $assignee)
                                                    @php
                                                        $initial = strtoupper(mb_substr($assignee->name, 0, 1));
                                                        $includedClass = $assignee->id === $currentUserId
                                                            ? 'bg-emerald-100 text-emerald-800 border-emerald-300'
                                                            : 'bg-primary/10 text-primary border-primary/30';
                                                    @endphp
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border {{ $includedClass }}">
                                                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-white/60 text-[10px] font-bold mr-1">
                                                            {{ $initial }}
                                                        </span>
                                                        {{ $assignee->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Priority --}}
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        @php
                                            $priority = $task->priority;
                                            $priorityText = $priorityLabels[$priority] ?? $priority;
                                            $priorityClasses = match ($priority) {
                                                'high', 'urgent', 'very_urgent' => 'bg-danger/25 text-danger',
                                                'normal' => 'bg-dark/25 text-slate-900 dark:text-slate-200/90',
                                                default => 'bg-primary/25 text-primary',
                                            };
                                        @endphp
                                        <div class="inline-flex items-center gap-1.5 py-1 px-3 rounded text-xs font-medium {{ $priorityClasses }}">
                                            {{ $priorityText }}
                                        </div>
                                    </td>

                                    {{-- Status --}}
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        @php
                                            $status = $task->status;
                                            $statusText = $statusLabels[$status] ?? $status;
                                            $statusClasses = match ($status) {
                                                'completed'   => 'bg-dark/80 text-white',
                                                'in_progress' => 'bg-success/90 text-white',
                                                default       => 'bg-yellow-100 text-yellow-700',
                                            };
                                        @endphp
                                        <div class="inline-flex items-center gap-1.5 py-1 px-3 rounded text-xs font-medium {{ $statusClasses }}">
                                            {{ $statusText }}
                                        </div>
                                    </td>

                                    {{-- Created --}}
                                    <td class="whitespace-nowrap py-4 pe-3 text-sm font-medium text-gray-900 dark:text-gray-200">
                                        {{ $task->created_at?->format('d/m/Y') }}
                                    </td>

                                    {{-- Due --}}
                                    <td class="whitespace-nowrap py-4 pe-3 text-sm font-medium text-gray-900 dark:text-gray-200">
                                        {{ $task->due_date?->format('d/m/Y') ?? '—' }}
                                    </td>

                                    {{-- Actions --}}
                                    <td class="whitespace-nowrap py-4 px-3 text-center text-sm font-medium">
                                        <button type="button"
                                                class="me-0.5"
                                                data-fc-type="modal"
                                                data-fc-target="editTaskModal-{{ $task->id }}">
                                            <i class="mgc_edit_line text-lg"></i>
                                        </button>

                                        <button type="button"
                                                class="ms-0.5 text-red-600"
                                                data-fc-type="modal"
                                                data-fc-target="deleteTaskModal-{{ $task->id }}">
                                            <i class="mgc_delete_line text-xl"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-4 text-center text-sm text-gray-500">
                                        Walang tasks sa ngayon.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- CREATE TASK MODAL (MULTI-ASSIGN) --}}
        <div id="createTaskModal"
             class="fixed top-0 left-0 z-50 transition-all duration-500 fc-modal hidden w-full h-full min-h-full items-center fc-modal-open:flex">
            <div
                class="fc-modal-open:opacity-100 duration-500 opacity-0 ease-out transition-[opacity] sm:max-w-lg sm:w-full sm:mx-auto flex-col bg-white border shadow-sm rounded-md dark:bg-slate-800 dark:border-gray-700">

                <div class="flex justify-between items-center py-2.5 px-4 border-b dark:border-gray-700">
                    <h3 class="font-medium text-gray-800 dark:text-white text-lg">
                        Create Task
                    </h3>
                    <button class="inline-flex flex-shrink-0 justify-center items-center h-8 w-8 dark:text-gray-200"
                            data-fc-dismiss type="button">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                <div class="px-4 py-4 overflow-y-auto">
                    <form action="{{ route('tasks.store') }}" method="POST" id="createTaskForm">
                        @csrf

                        <div class="mb-3">
                            <label class="block text-sm font-medium mb-1" for="title_create">Title</label>
                            <input type="text" id="title_create" name="title" class="form-input w-full"
                                   value="{{ old('title') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium mb-1" for="description_create">Description</label>
                            <textarea id="description_create" name="description" class="form-input w-full" rows="3">{{ old('description') }}</textarea>
                        </div>

                        {{-- MULTI-SELECT ASSIGN --}}
                        <div class="mb-3">
                            <label class="block text-sm font-medium mb-1" for="assigned_to_create">Assign to</label>

                            <select id="assigned_to_create"
                                    name="assigned_to[]"
                                    class="form-select w-full employee-multi"
                                    multiple
                                    data-placeholder="Select employees..."
                                    required>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        @if(collect(old('assigned_to'))->contains($employee->id)) selected @endif>
                                        {{ $employee->name }} ({{ $employee->role }})
                                    </option>
                                @endforeach
                            </select>

                            <p class="text-xs text-gray-500 mt-1">
                                Select one or more employees to assign this task to.
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="block text-sm font-medium mb-1" for="priority_create">Priority / Urgency</label>
                            <select id="priority_create" name="priority" class="form-select w-full" required>
                                <option value="">-- Select Priority --</option>
                                <option value="normal" @selected(old('priority') === 'normal')>Normal</option>
                                <option value="high" @selected(old('priority') === 'high')>High</option>
                                <option value="urgent" @selected(old('priority') === 'urgent')>Urgent</option>
                                <option value="very_urgent" @selected(old('priority') === 'very_urgent')>Very Urgent</option>
                            </select>
                        </div>

                        <div class="mb-1">
                            <label class="block text-sm font-medium mb-1" for="due_date_create">Due Date</label>
                            <input type="date" id="due_date_create" name="due_date" class="form-input w-full"
                                   value="{{ old('due_date') }}">
                        </div>
                    </form>
                </div>

                <div class="flex justify-end items-center gap-4 p-4 border-t dark:border-slate-700">
                    <button
                        class="py-2 px-5 inline-flex justify-center items-center gap-2 rounded dark:text-gray-200 border dark:border-slate-700 font-medium hover:bg-slate-100 hover:dark:bg-slate-700 transition-all"
                        data-fc-dismiss type="button">
                        Close
                    </button>
                    <button
                        form="createTaskForm"
                        class="py-2.5 px-4 inline-flex justify-center items-center gap-2 rounded bg-primary hover:bg-primary-600 text-white"
                        type="submit">
                        Save
                    </button>
                </div>
            </div>
        </div>

        {{-- DELETE MODALS PER TASK --}}
        @foreach ($tasks as $task)
            <div id="deleteTaskModal-{{ $task->id }}"
                 class="fixed top-0 left-0 z-50 transition-all duration-500 fc-modal hidden w-full h-full min-h-full items-center fc-modal-open:flex">
                <div
                    class="fc-modal-open:opacity-100 duration-500 opacity-0 ease-out transition-[opacity] sm:max-w-lg sm:w-full sm:mx-auto flex-col bg-white border shadow-sm rounded-md dark:bg-slate-800 dark:border-gray-700">

                    <div class="flex justify-between items-center py-2.5 px-4 border-b dark:border-gray-700">
                        <h3 class="font-medium text-gray-800 dark:text-white text-lg">
                            Delete Task #{{ $task->id }}
                        </h3>
                        <button class="inline-flex flex-shrink-0 justify-center items-center h-8 w-8 dark:text-gray-200"
                                data-fc-dismiss type="button">
                            <span class="material-symbols-rounded">close</span>
                        </button>
                    </div>

                    <div class="px-4 py-4 overflow-y-auto">
                        <p class="text-gray-800 dark:text-gray-200">
                            Are you sure you want to delete this task?
                            <br>
                            <span class="font-semibold">"{{ $task->title }}"</span>
                        </p>
                    </div>

                    <div class="flex justify-end items-center gap-4 p-4 border-t dark:border-slate-700">
                        <button
                            class="py-2 px-5 inline-flex justify-center items-center gap-2 rounded dark:text-gray-200 border dark:border-slate-700 font-medium hover:bg-slate-100 hover:dark:bg-slate-700 transition-all"
                            data-fc-dismiss type="button">
                            Cancel
                        </button>

                        <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="py-2.5 px-4 inline-flex justify-center items-center gap-2 rounded bg-red-600 hover:bg-red-700 text-white">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- EDIT / FORWARD MODALS PER TASK --}}
        @foreach ($tasks as $task)
            @php
                $selectedAssigneeIds = old('assigned_to', $task->assignees->pluck('id')->toArray());
            @endphp

            <div id="editTaskModal-{{ $task->id }}"
                 class="fixed top-0 left-0 z-50 transition-all duration-500 fc-modal hidden w-full h-full min-h-full items-center fc-modal-open:flex">
                <div
                    class="fc-modal-open:opacity-100 duration-500 opacity-0 ease-out transition-[opacity] sm:max-w-lg sm:w-full sm:mx-auto flex-col bg-white border shadow-sm rounded-md dark:bg-slate-800 dark:border-gray-700">

                    <div class="flex justify-between items-center py-2.5 px-4 border-b dark:border-gray-700">
                        <h3 class="font-medium text-gray-800 dark:text-white text-lg">
                            Edit / Forward Task #{{ $task->id }}
                        </h3>
                        <button class="inline-flex flex-shrink-0 justify-center items-center h-8 w-8 dark:text-gray-200"
                                data-fc-dismiss type="button">
                            <span class="material-symbols-rounded">close</span>
                        </button>
                    </div>

                    <div class="px-4 py-4 overflow-y-auto">
                        <form action="{{ route('tasks.update', $task) }}" method="POST" id="editTaskForm-{{ $task->id }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="block text-sm font-medium mb-1" for="title_edit_{{ $task->id }}">Title</label>
                                <input type="text" id="title_edit_{{ $task->id }}" name="title" class="form-input w-full"
                                       value="{{ old('title', $task->title) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium mb-1" for="description_edit_{{ $task->id }}">Description</label>
                                <textarea id="description_edit_{{ $task->id }}" name="description" class="form-input w-full" rows="3">{{ old('description', $task->description) }}</textarea>
                            </div>

                            {{-- MULTI-SELECT ASSIGN (EDIT) --}}
                            <div class="mb-3">
                                <label class="block text-sm font-medium mb-1" for="assigned_to_edit_{{ $task->id }}">Assign to</label>

                                <select id="assigned_to_edit_{{ $task->id }}"
                                        name="assigned_to[]"
                                        class="form-select w-full employee-multi"
                                        multiple
                                        data-placeholder="Select employees..."
                                        required>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            @if(in_array($employee->id, $selectedAssigneeIds)) selected @endif>
                                            {{ $employee->name }} ({{ $employee->role }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium mb-1" for="priority_edit_{{ $task->id }}">Priority / Urgency</label>
                                <select id="priority_edit_{{ $task->id }}" name="priority" class="form-select w-full" required>
                                    <option value="">-- Select Priority --</option>
                                    <option value="normal" @selected(old('priority', $task->priority) === 'normal')>Normal</option>
                                    <option value="high" @selected(old('priority', $task->priority) === 'high')>High</option>
                                    <option value="urgent" @selected(old('priority', $task->priority) === 'urgent')>Urgent</option>
                                    <option value="very_urgent" @selected(old('priority', $task->priority) === 'very_urgent')>Very Urgent</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium mb-1" for="status_edit_{{ $task->id }}">Status</label>
                                <select id="status_edit_{{ $task->id }}" name="status" class="form-select w-full" required>
                                    <option value="pending" @selected(old('status', $task->status) === 'pending')>Pending</option>
                                    <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>In Progress</option>
                                    <option value="completed" @selected(old('status', $task->status) === 'completed')>Completed</option>
                                </select>
                            </div>

                            <div class="mb-1">
                                <label class="block text-sm font-medium mb-1" for="due_date_edit_{{ $task->id }}">Due Date</label>
                                <input type="date" id="due_date_edit_{{ $task->id }}" name="due_date" class="form-input w-full"
                                       value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}">
                            </div>
                        </form>
                    </div>

                    <div class="flex justify-end items-center gap-4 p-4 border-t dark:border-slate-700">
                        <button
                            class="py-2 px-5 inline-flex justify-center items-center gap-2 rounded dark:text-gray-200 border dark:border-slate-700 font-medium hover:bg-slate-100 hover:dark:bg-slate-700 transition-all"
                            data-fc-dismiss type="button">
                            Close
                        </button>
                        <button
                            form="editTaskForm-{{ $task->id }}"
                            class="py-2.5 px-4 inline-flex justify-center items-center gap-2 rounded bg-primary hover:bg-primary-600 text-white"
                            type="submit">
                            Save
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </main>

    {{-- Blue highlight for selected options in Nice-Select2 --}}
    @push('styles')
        <style>
            .nice-select.employee-multi {
                width: 100%;
            }
            .nice-select.employee-multi .list .option.selected {
                background-color: #2563EB; /* blue */
                color: #ffffff;
                font-weight: 600;
            }
            .nice-select.employee-multi .list .option.selected.focus,
            .nice-select.employee-multi .list .option.selected:hover {
                background-color: #1D4ED8; /* darker blue */
                color: #ffffff;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="{{ asset('assets/libs/nice-select2/js/nice-select2.js') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.NiceSelect) {
                    document.querySelectorAll('select.employee-multi').forEach(function (el) {
                        NiceSelect.bind(el, {
                            searchable: true,
                            placeholder: el.dataset.placeholder || 'Select employees...'
                        });
                    });
                }
            });
        </script>
    @endpush


    
</x-dashlayout>
