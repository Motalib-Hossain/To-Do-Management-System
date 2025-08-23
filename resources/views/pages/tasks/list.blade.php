@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <!-- DataTables CSS -->
        <div class="overflow-x-auto">
            <table id="tasksTable" class="min-w-full bg-white border border-gray-200 rounded-lg shadow">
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
                    @foreach($tasks as $task)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $task->id }}</td>
                        <td class="px-4 py-2">{{ $task->title }}</td>
                        <td class="px-4 py-2">{{ $task->description }}</td>
                        <td class="px-4 py-2">
                            <span class="inline-block px-2 py-1 text-xs font-semibold 
                                {{ $task->status == 'Completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }} rounded">
                                {{ $task->status }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <a href="#" class="text-blue-600 hover:underline mr-2">Edit</a>
                            <a href="#" class="text-red-600 hover:underline">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
