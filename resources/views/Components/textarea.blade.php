@props(['label', 'name', 'value' => '', 'required' => false])

<div class="mb-4">
    <label for="{{ $name }}" class="block text-white font-medium mb-1">{{ $label }}</label>
    <textarea 
        name="{{ $name }}" 
        id="{{ $name }}" 
        rows="4"
        {{ $required ? 'required' : '' }}
        class="w-full bg-gray-800 text-white border border-gray-700 p-3 rounded-lg focus:ring-2 focus:ring-green-500 focus:outline-none"
    >{{ old($name, $value) }}
    </textarea>
    @error($name)
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
