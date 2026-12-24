<x-admin-layout :title="$product->exists ? 'Edit '.$product->name : 'Add product'">
    <a href="{{ route('admin.products.index') }}" class="text-sm font-bold text-powder-700 hover:text-powder-900">← All products</a>
    <h1 class="mt-3 font-display text-2xl font-bold text-powder-900">{{ $product->exists ? 'Edit '.$product->name : 'Add product' }}</h1>

    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-6 lg:grid-cols-[1fr_18rem]">
        @csrf
        @if ($product->exists) @method('PUT') @endif

        <div class="card grid gap-5 p-6 sm:grid-cols-2">
            <div>
                <label for="name" class="field-label">Name</label>
                <input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="120" placeholder="e.g. Tr15" class="field">
                @error('name') <p class="mt-1 text-xs font-semibold text-blush-600">{{ $message }}</p> @enderror
                @error('slug') <p class="mt-1 text-xs font-semibold text-blush-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="category_id" class="field-label">Category</label>
                <select id="category_id" name="category_id" required class="field">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="price" class="field-label">Price (₱)</label>
                <input id="price" type="number" name="price" min="1" value="{{ old('price', $product->price) }}" required class="field">
                @error('price') <p class="mt-1 text-xs font-semibold text-blush-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="stock" class="field-label">Stock</label>
                <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required class="field">
                @error('stock') <p class="mt-1 text-xs font-semibold text-blush-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="inclusion" class="field-label">Comes with</label>
                <input id="inclusion" name="inclusion" value="{{ old('inclusion', $product->inclusion) }}" maxlength="120" placeholder="e.g. 6 syringes" class="field">
            </div>
            <div>
                <label for="sort_order" class="field-label">Order in the shop</label>
                <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="field">
            </div>
            <div class="sm:col-span-2">
                <label for="description" class="field-label">Description</label>
                <textarea id="description" name="description" rows="4" maxlength="3000" class="field">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="flex flex-wrap gap-6 sm:col-span-2">
                <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_active" value="1" class="accent-powder-600" @checked(old('is_active', $product->is_active))> Show in the shop</label>
                <label class="flex items-center gap-2 text-sm font-bold text-slate-700"><input type="checkbox" name="is_featured" value="1" class="accent-blush-500" @checked(old('is_featured', $product->is_featured))> Bestseller on the home page</label>
            </div>
        </div>

        <aside class="card h-fit space-y-4 p-5">
            <p class="field-label">Photo</p>
            <div class="aspect-square rounded-2xl bg-powder-50 p-4">
                @if ($product->exists)
                    <x-product-image :product="$product" />
                @else
                    <x-vial label="New" />
                @endif
            </div>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-powder-100 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-powder-800">
            @error('image') <p class="text-xs font-semibold text-blush-600">{{ $message }}</p> @enderror
            <p class="text-xs text-slate-400">Without a photo, the shop shows a vial in the category's colour.</p>
            @if ($product->image_path)
                <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remove_image" value="1" class="accent-blush-500"> Remove photo</label>
            @endif
            <button type="submit" class="btn-primary w-full py-3">{{ $product->exists ? 'Save changes' : 'Add product' }}</button>
        </aside>
    </form>
</x-admin-layout>
