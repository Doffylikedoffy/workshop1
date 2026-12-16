<x-layouts.app title="Create Course">

    <div class="mx-auto max-w-3xl rounded-xl bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-2xl font-bold text-gray-800">
            Create Course
        </h1>

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <x-courses.form :course="new \App\Models\Course()" />

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <x-form-button>Create Course</x-form-button>

                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                    Cancel
                </a>
            </div>
        </form>

    </div>

</x-layouts.app>
