@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp
<x-form-input name="name" label="Name" :value="$course->name" />
<x-form-textarea name="description" label="Description" :value="$course->description" />
<x-form-input name="duration" label="Duration (weeks)" type="number" min="1" max="2147483647"
              :value="$course->duration" />
<x-form-input name="fee" label="Fee" type="number" step="0.01" min="0" max="99999999.99"
              :value="$course->fee" />
<div>
    <label class="mb-1.5 block text-sm font-medium text-gray-800" for="difficulty">Difficulty</label>
    <select class="block min-w-0 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600" id="difficulty" name="difficulty">
        <option value="">Select Difficulty</option>
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
<div class="flex flex-wrap items-center gap-x-2">
    <input type="hidden" name="is_active" value="0">
    <input class="size-4 rounded accent-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" type="checkbox" id="is_active" name="is_active" value="1"
           @checked(old('is_active', $course->is_active))>
    <label class="text-sm font-medium text-gray-800" for="is_active">Active</label>
    @error('is_active')
        <p class="mt-1.5 w-full text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
