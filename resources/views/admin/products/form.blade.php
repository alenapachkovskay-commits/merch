<label>Название
    <input type="text" name="name" value="{{ $product->name ?? old('name') }}" required>
</label>
<label>Категория
    <select name="category_id" required>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ ($product->category_id ?? old('category_id')) == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
        @endforeach
    </select>
</label>
<label>Описание
    <textarea name="description" rows="5">{{ $product->description ?? old('description') }}</textarea>
</label>
<label>Цена
    <input type="number" name="price" step="0.01" value="{{ $product->price ?? old('price') }}" required>
</label>
<label>Количество
    <input type="number" name="stock" value="{{ $product->stock ?? old('stock', 0) }}" required>
</label>
<label>Фото (new)
    <input type="file" name="image" accept="image/*">
</label>
<label style="flex-direction:row; align-items:center; gap:10px;">
    <input type="checkbox" name="is_active" value="1" {{ ($product->is_active ?? true) ? 'checked' : '' }}>
    Активен
</label>
