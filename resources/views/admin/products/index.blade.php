
@extends('layouts.admin')

@section('title', 'Products')

@section('content')

    <div class="space-y-6">

    <!-- Add Product Form -->
    <div id="add-product" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">

        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    إضافة منتج جديد
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    أدخل بيانات المنتج لإضافته إلى المتجر
                </p>
            </div>

            <div class="bg-gray-100 text-gray-600 p-3 rounded-lg">
                <i class="bi bi-box-seam text-xl"></i>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">

            @csrf

            <!-- Name + Description -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        اسم المنتج <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="مثلاً: قلم حبر أزرق"
                           required
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        وصف المنتج
                    </label>

                    <input type="text"
                           name="description"
                           value="{{ old('description') }}"
                           placeholder="وصف مختصر للمنتج"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                </div>

            </div>

            <!-- Price + Category -->
            <div class="grid grid-cols-2 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        السعر <span class="text-red-500">*</span>
                    </label>

                    <input type="number"
                           name="price"
                           value="{{ old('price') }}"
                           step="0.01"
                           min="0"
                           required
                           placeholder="0.00"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        القسم <span class="text-red-500">*</span>
                    </label>

                    <select name="category_id"
                            required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm bg-white focus:border-blue-500 outline-none">

                        <option value="">اختر قسم المنتج</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

            <!-- Image + Button -->
            <div class="flex flex-col md:flex-row md:items-end gap-4">

                <div class="flex-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        صورة المنتج
                    </label>

                    <input type="file"
                           name="image"
                           accept="image/jpeg,image/png,image/jpg"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50">
                </div>

                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-bold">
                    إضافة المنتج
                </button>

            </div>

        </form>

    </div>


    <!-- Products List -->
    <div class="bg-white p-5 rounded-lg shadow">

        <h2 class="text-xl font-bold mb-4">قائمة المنتجات</h2>

        <div class="overflow-x-auto">

            <table class="w-full border text-sm">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-right">#</th>
                        <th class="p-3 text-right">الصورة</th>
                        <th class="p-3 text-right">اسم المنتج</th>
                        <th class="p-3 text-right">السعر</th>
                        <th class="p-3 text-right">القسم</th>
                        <th class="p-3 text-right">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr class="border-t hover:bg-gray-50">

                            <td class="p-3">{{ $product->id }}</td>

                            <!-- Product Image -->
                            <td class="p-3">
                                @if($product->image)
                                    <img src="{{ asset('storage/uploadimages/' . basename($product->image)) }}"
                                         alt="{{ $product->name }}"
                                         class="w-10 h-10 object-cover rounded-md border"
                                         onerror="this.style.display='none'">
                                @else
                                    <span class="text-gray-400 text-xs">
                                        لا توجد صورة
                                    </span>
                                @endif
                            </td>

                            <td class="p-3">{{ $product->name }}</td>

                            <td class="p-3">
                                {{ number_format($product->price, 2) }}
                            </td>

                            <td class="p-3">
                                {{ $product->category->name ?? '-' }}
                            </td>

                            <td class="p-3">
                                <div class="flex items-center gap-2">

                                    <!-- Edit Button -->
                                    <button type="button"
                                            onclick="openEditModal(
                                                {{ $product->id }},
                                                {{ Js::from($product->name) }},
                                                {{ Js::from($product->description ?? '') }},
                                                {{ $product->price }},
                                                {{ $product->category_id }},
                                                {{ Js::from($product->image ? asset('storage/uploadimages/' . basename($product->image)) : '') }}
                                            )"
                                            class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                                        تعديل
                                    </button>

                                    <!-- Delete -->
                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                            حذف
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="p-4 text-center text-gray-500">
                                لا توجد منتجات حالياً
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- Edit Product Modal -->
<div id="editModal"
     class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">

    <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-lg">

        <h2 class="text-xl font-bold mb-5">
            تعديل المنتج
        </h2>

        <form id="editForm"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="space-y-4">

                <!-- Name -->
                <div>
                    <label class="block mb-1 font-medium">
                        اسم المنتج
                    </label>

                    <input type="text"
                           id="editName"
                           name="name"
                           class="w-full border rounded-lg p-2"
                           required>
                </div>

                <!-- Description -->
                <div>
                    <label class="block mb-1 font-medium">
                        الوصف
                    </label>

                    <textarea id="editDescription"
                              name="description"
                              class="w-full border rounded-lg p-2"></textarea>
                </div>

                <!-- Price + Category -->
                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <label class="block mb-1 font-medium">
                            السعر
                        </label>

                        <input type="number"
                               id="editPrice"
                               name="price"
                               step="0.01"
                               min="0"
                               class="w-full border rounded-lg p-2"
                               required>
                    </div>

                    <div>
                        <label class="block mb-1 font-medium">
                            القسم
                        </label>

                        <select id="editCategory"
                                name="category_id"
                                class="w-full border rounded-lg p-2"
                                required>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <!-- Current Image + New Image -->
                <div>

                    <label class="block mb-2 font-medium">
                        صورة المنتج
                    </label>

                    <img id="editImagePreview"
                         src=""
                         alt="Product Image"
                         class="w-20 h-20 object-cover rounded-lg border mb-3 hidden">

                    <input type="file"
                           id="editImage"
                           name="image"
                           accept="image/*"
                           onchange="previewEditImage(event)"
                           class="w-full border rounded-lg p-2">

                    <p class="text-xs text-gray-500 mt-1">
                        اترك الحقل فارغاً للاحتفاظ بالصورة الحالية.
                    </p>

                </div>

            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-2 mt-6">

                <button type="button"
                        onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-200 rounded-lg">
                    إلغاء
                </button>

                <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700">
                    حفظ التعديلات
                </button>

            </div>

        </form>

    </div>

</div>


<!-- JavaScript -->
<script>

    function openEditModal(id, name, description, price, categoryId, image) {

        document.getElementById('editForm').action = '/products/' + id;

        document.getElementById('editName').value = name;
        document.getElementById('editDescription').value = description;
        document.getElementById('editPrice').value = price;
        document.getElementById('editCategory').value = categoryId;

        const preview = document.getElementById('editImagePreview');
        const imageInput = document.getElementById('editImage');

        imageInput.value = '';

        if (image) {
            preview.src = image;
            preview.classList.remove('hidden');
        } else {
            preview.src = '';
            preview.classList.add('hidden');
        }

        const modal = document.getElementById('editModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }


    function previewEditImage(event) {

        const preview = document.getElementById('editImagePreview');

        if (event.target.files && event.target.files[0]) {

            preview.src = URL.createObjectURL(event.target.files[0]);

            preview.classList.remove('hidden');
        }

    }


    function closeEditModal() {

        const modal = document.getElementById('editModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

</script>

@endsection



