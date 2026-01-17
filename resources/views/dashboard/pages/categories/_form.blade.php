    <div class="form-group">

        <input type="text" class="form-control  @error('name') is-invalid @enderror" placeholder="Enter Category Name"
            class="form-control" name="name" value="{{ $category->name }}">

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        <x-form.input id="name" type="text" name="name" placeholder="Enter Category Name"
            label="Enter Category Name" :value="$category->name" @if ($errors->has('name'))
            <p style="color:red"> {{ $errors->first('') }}</p>
            @endif
    </div>
    <div class="form-group">
        <textarea name="description" id="" class="form-control @error('description') is-invalid @enderror"
            hight="100"> {{ old('description') }}</textarea>
        @error('description')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <x-form.select name="status" label="Status" :options="[
        'active' => 'Active',
        'inactive' => 'Inactive',
    ]" :selected="$category->status ?? '?active'" />

    />
