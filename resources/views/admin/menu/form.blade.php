
<div class="form-group">

    <label for="name">Food Name</label>

    <input type="text"
           name="name"
           id="name"
           value="{{ old('name', $menuItem->name ?? '') }}"
           placeholder="Enter food name">

    @error('name')
        <span class="error">{{ $message }}</span>
    @enderror

</div>

<div class="form-group">

    <label for="category_id">Category</label>

    <select name="category_id" id="category_id">

        <option value="">Select Category</option>

        @foreach($categories as $category)

            <option value="{{ $category->id }}"
                @selected(old('category_id', $menuItem->category_id ?? '') == $category->id)>

                {{ $category->name }}

            </option>

        @endforeach

    </select>

    @error('category_id')
        <span class="error">{{ $message }}</span>
    @enderror

</div>

<div class="form-group">

    <label for="description">Description</label>

    <textarea name="description"
              id="description"
              rows="4"
              placeholder="Describe the food item">{{ old('description', $menuItem->description ?? '') }}</textarea>

    @error('description')
        <span class="error">{{ $message }}</span>
    @enderror

</div>

<div class="form-group">

    <label for="price">Price (PHP)</label>

    <input type="number"
           name="price"
           id="price"
           min="0.01"
           step="0.01"
           value="{{ old('price', $menuItem->price ?? '') }}">

    @error('price')
        <span class="error">{{ $message }}</span>
    @enderror

</div>

<div class="form-group">

    <label for="servings_left">Available Servings</label>

    <input type="number"
           name="servings_left"
           id="servings_left"
           min="0"
           value="{{ old('servings_left', $menuItem->servings_left ?? 0) }}">

    @error('servings_left')
        <span class="error">{{ $message }}</span>
    @enderror

</div>

<div class="form-group">

    <label for="is_available">Availability</label>

    <select name="is_available" id="is_available">

        <option value="1"
            @selected(old('is_available', $menuItem->is_available ?? 1) == 1)>
            Available
        </option>

        <option value="0"
            @selected(old('is_available', $menuItem->is_available ?? 1) == 0)>
            Unavailable
        </option>

    </select>

    @error('is_available')
        <span class="error">{{ $message }}</span>
    @enderror

</div>

<div class="admin-actions">

    <button type="submit" class="btn">
        Save Menu Item
    </button>

    <a href="{{ route('admin.menu.index') }}"
       class="btn-secondary">
        Cancel
    </a>

</div>
