<x-layouts.app title="Edit Student">

    <div class="mx-auto max-w-3xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Student</h1>
            <p class="mt-1 text-gray-600">Update the student's information.</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <x-students.form :student="$student" />

                <div class="mt-6 flex flex-wrap items-center gap-3">

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 cursor-pointer">
                        Update Student
                    </button>

                    <a href="{{ route('students.show', $student) }}"
                       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                        Cancel
                    </a>

                </div>
            </form>

        </div>

    </div>

</x-layouts.app>
