@props(['course'])

<x-form-input name="name" label="Course Name" :value="$course->name" />

<x-form-textarea name="description" label="Description" :value="$course->description" />

<x-form-input name="duration" label="Duration (Months)" type="number" :value="$course->duration" />

<x-form-input name="fee" label="Fee" type="number" :value="$course->fee" />

<div class="mb-5">
    <label for="difficulty" class="mb-2 block text-sm font-medium text-gray-700">
        Difficulty
    </label>

    <select
        id="difficulty"
        name="difficulty"
        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-gray-900 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
    >
        <option value="">Select Difficulty</option>
        <option value="Easy" @selected(old('difficulty', $course->difficulty) === 'Easy')>Easy</option>
        <option value="Medium" @selected(old('difficulty', $course->difficulty) === 'Medium')>Medium</option>
        <option value="Hard" @selected(old('difficulty', $course->difficulty) === 'Hard')>Hard</option>
    </select>

    @error('difficulty')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-5">
    <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            @checked(old('is_active', $course->is_active))
            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
        >
        Active Course
    </label>
</div>
