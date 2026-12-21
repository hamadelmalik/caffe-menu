@extends('layouts.admin')

@section('title', 'categorries')

@section('content')

<div class="space-y-6">

    <!-- Add Form (Top) -->
    <div class="bg-white p-6 rounded-lg shadow">

        <h2 class="text-xl font-bold mb-4">Add Category</h2>

        <form action="{{ route('categories.store') }}" method="POST" class="flex gap-3">
            @csrf

            <input type="text" name="name" placeholder="Enter category name" required class="flex-1 border rounded-lg p-2 focus:ring-2 focus:ring-blue-500 outline-none">

            <button type="submit" class="bg-blue-600 text-white px-6 rounded-lg hover:bg-blue-700">
                Add
            </button>
        </form>

    </div>

    <!-- List (Bottom) -->
    <div class="bg-white p-6 rounded-lg shadow">

        <h2 class="text-xl font-bold mb-4">Categories List</h2>

        @if(session('success'))
        <div class="mb-3 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
        @endif


        <table class="w-full border-collapse border border-gray-200 rounded-lg overflow-hidden">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left border-b">ID</th>
                    <th class="p-3 text-left border-b">Name</th>
                    <th class="p-3 text-right border-b">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)

                <tr class="border-b hover:bg-gray-50 transition">

                    <!-- ID -->
                    <td class="p-3">
                        {{ $category->id }}
                    </td>

                    <!-- Category Name -->
                    <td class="p-3 font-medium text-gray-700">
                        {{ $category->name }}
                    </td>

                    <!-- Actions -->
                    <td class="p-3">
                        <div class="flex justify-end items-center gap-2">

                            <!-- Edit -->
                            <button type="button" onclick="openEditModal({{ $category->id }}, @js($category->name))" class="bg-yellow-500 text-white px-3 py-1.5 rounded text-sm hover:bg-yellow-600 transition">
                                Edit
                            </button>

                            <!-- Delete -->
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded text-sm hover:bg-red-700 transition">
                                    Delete
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="3" class="p-6 text-center text-gray-500">
                        No categories found.
                    </td>
                </tr>

                @endforelse
            </tbody>

        </table>


    </div>

</div>
<!-- Edit Category Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">

        <h2 class="text-xl font-bold mb-4">Edit Category</h2>

        <form id="editCategoryForm" method="POST">
            @csrf
            @method('PUT')

            <label class="block mb-2">Category Name</label>

            <input type="text" name="name" id="editCategoryName" required class="w-full border rounded-lg p-2 mb-4">

            <div class="flex justify-end gap-2">

                <button type="button" onclick="closeEditModal()" class="bg-gray-500 text-white px-4 py-2 rounded">
                    Cancel
                </button>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                    Update
                </button>

            </div>
        </form>

    </div>
</div>

<script>
    function openEditModal(id, name) {
        document.getElementById('editCategoryForm').action =
            '/categories/' + id;

        document.getElementById('editCategoryName').value = name;

        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

</script>

@endsection
