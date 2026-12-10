<div class="form-control mb-4">
    <label for="title" class="label">
        <span class="label-text">Pealkiri</span>
    </label>
    <input
        id="title"
        name="title"
        type="text"
        value="{{ old('title', $post->title ?? '') }}"
        class="input input-bordered w-full @error('title') input-error @enderror"
    />
    @error('title')
        <p class="text-error text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="form-control mb-4">
    <label for="body" class="label">
        <span class="label-text">Sisu</span>
    </label>
    <textarea
        id="body"
        name="body"
        rows="8"
        class="textarea textarea-bordered w-full @error('body') textarea-error @enderror"
    >{{ old('body', $post->body ?? '') }}</textarea>
    @error('body')
        <p class="text-error text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
