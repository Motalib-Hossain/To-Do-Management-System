@extends('layouts.app')

@section('content')
    <main class="max-w-7xl mx-auto p-8">
        <div class="bg-white shadow-lg rounded-xl p-6">

            <!-- Header / Toolbar -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <h2 class="text-2xl font-bold text-gray-700">📋 Task Management</h2>
                <div class="flex flex-wrap gap-3 items-center">
                    <!-- Status Filter -->
                    <select id="statusFilter"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-blue-200">
                        <option value="">All Status</option>
                        <option value="Completed">Completed</option>
                        <option value="Pending">Pending</option>
                    </select>

                    <!-- Search -->
                    <div class="relative">
                        <input id="customSearch" type="text" placeholder="🔍 Search tasks..."
                            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring focus:ring-blue-200">
                    </div>

                    <!-- Add Task -->
                    <button onclick="openAddModal()"
                        class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add Task
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table id="tasksTable" class="min-w-full text-sm border border-gray-200 rounded-lg shadow-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="px-4 py-3 text-left">ID</th>
                            <th class="px-4 py-3 text-left">Title</th>
                            <th class="px-4 py-3 text-left">Description</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t odd:bg-white even:bg-gray-50 hover:bg-gray-100">
                            <td class="px-4 py-2">1</td>
                            <td class="px-4 py-2">Build Dashboard</td>
                            <td class="px-4 py-2">Modern dashboard for project overview</td>
                            <td class="px-4 py-2"><span
                                    class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded">Completed</span>
                            </td>
                            <td class="px-4 py-2 flex gap-3">
                                <a href="#" onclick="openEditModal(1)" class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-6 h-6 text-blue-800" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                    </svg>
                                </a>
                                <a href="#" onclick="openDeleteModal(1)" class="text-red-600 hover:text-red-800">
                                    <svg width="24" height="24" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Delete">
                                        <path fill="#EF4444"
                                            d="M9 3h6a2 2 0 0 1 2 2v1h3a1 1 0 1 1 0 2h-1.1l-1.07 12.01A3 3 0 0 1 14.84 23H9.16a3 3 0 0 1-2.99-2.99L5.1 8H4a1 1 0 1 1 0-2h3V5a2 2 0 0 1 2-2Zm0 3h6V5H9v1Zm1.5 5a1 1 0 0 0-1 1v6a1 1 0 1 0 2 0v-6a1 1 0 0 0-1-1Zm5 0a1 1 0 0 0-1 1v6a1 1 0 1 0 2 0v-6a1 1 0 0 0-1-1Z" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        <tr class="border-t odd:bg-white even:bg-gray-50 hover:bg-gray-100">
                            <td class="px-4 py-2">2</td>
                            <td class="px-4 py-2">Fix Authentication</td>
                            <td class="px-4 py-2">Resolve login/logout issues</td>
                            <td class="px-4 py-2"><span
                                    class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700 rounded">Pending</span>
                            </td>
                            <td class="px-4 py-2 flex gap-3">
                                <a href="#" onclick="openEditModal(2)" class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-6 h-6 text-blue-800" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                    </svg>
                                </a>
                                <a href="#" onclick="openDeleteModal(2)" class="text-red-600 hover:text-red-800">
                                    <svg width="24" height="24" viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Delete">
                                        <path fill="#EF4444"
                                            d="M9 3h6a2 2 0 0 1 2 2v1h3a1 1 0 1 1 0 2h-1.1l-1.07 12.01A3 3 0 0 1 14.84 23H9.16a3 3 0 0 1-2.99-2.99L5.1 8H4a1 1 0 1 1 0-2h3V5a2 2 0 0 1 2-2Zm0 3h6V5H9v1Zm1.5 5a1 1 0 0 0-1 1v6a1 1 0 1 0 2 0v-6a1 1 0 0 0-1-1Zm5 0a1 1 0 0 0-1 1v6a1 1 0 1 0 2 0v-6a1 1 0 0 0-1-1Z" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Add/Edit Modal -->
    <div id="taskModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg p-6 w-full max-w-md shadow-lg">
            <h3 id="modalTitle" class="text-lg font-semibold mb-4">Add Task</h3>
            <form>
                <input type="hidden" id="taskId">
                <div class="mb-3">
                    <label class="block text-sm mb-1">Title</label>
                    <input id="taskTitle" type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Description</label>
                    <textarea id="taskDesc" class="w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Status</label>
                    <select id="taskStatus" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="Pending">Pending</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-lg">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg p-6 w-full max-w-sm shadow-lg text-center">
            <h3 class="text-lg font-semibold mb-4">Delete Task?</h3>
            <p class="text-sm mb-4">Are you sure you want to delete this task?</p>
            <div class="flex justify-center gap-2">
                <button onclick="closeDeleteModal()" class="px-4 py-2 border rounded-lg">Cancel</button>
                <button class="px-4 py-2 bg-red-600 text-white rounded-lg">Delete</button>
            </div>
        </div>
    </div>


    <!-- DataTables CSS -->
    {{-- <div class="overflow-x-auto">
        <table id="tasksTable" class="table-auto min-w-full cell-border hover stripe">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 text-left">ID</th>
                    <th class="px-4 py-2 text-left">Title</th>
                    <th class="px-4 py-2 text-left">Description</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $task->id }}</td>
                        <td class="px-4 py-2">{{ $task->title }}</td>
                        <td class="px-4 py-2">{{ $task->description }}</td>
                        <td class="px-4 py-2">
                            <span
                                class="inline-block px-2 py-1 text-xs font-semibold 
                                {{ $task->status == 'Completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }} rounded">
                                {{ $task->status }}
                            </span>
                        </td>
                        <td class="flex items-center px-4 py-2">
                            <a href="#" class="text-blue-600 hover:underline mr-2">
                                <svg class="w-6 h-6 text-blue-800 dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                </svg>

                            </a>
                            <a href="#" class="text-red-600 hover:underline">
                                <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                    role="img" aria-label="Delete">
                                    <title>Delete</title>
                                    <path fill="#EF4444"
                                        d="M9 3h6a2 2 0 0 1 2 2v1h3a1 1 0 1 1 0 2h-1.1l-1.07 12.01A3 3 0 0 1 14.84 23H9.16a3 3 0 0 1-2.99-2.99L5.1 8H4a1 1 0 1 1 0-2h3V5a2 2 0 0 1 2-2Zm0 3h6V5H9v1Zm1.5 5a1 1 0 0 0-1 1v6a1 1 0 1 0 2 0v-6a1 1 0 0 0-1-1Zm5 0a1 1 0 0 0-1 1v6a1 1 0 1 0 2 0v-6a1 1 0 0 0-1-1Z" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div> --}}
@endsection


<script>
    // Modal Functions
    function openAddModal() {
        $('#modalTitle').text('Add Task');
        $('#taskModal').removeClass('hidden');
    }

    function openEditModal(id) {
        $('#modalTitle').text('Edit Task');
        $('#taskModal').removeClass('hidden');
    }

    function openDeleteModal(id) {
        $('#deleteModal').removeClass('hidden');
    }

    function closeModal() {
        $('#taskModal').addClass('hidden');
    }

    function closeDeleteModal() {
        $('#deleteModal').addClass('hidden');
    }
</script>
