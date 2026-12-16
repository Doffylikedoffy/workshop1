<x-layouts.app title="Student Details">

    <div class="mx-auto max-w-4xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
            <p class="mt-1 text-gray-600">View the student's information.</p>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500">ID</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $student->id }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Name</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $student->name }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Email</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $student->email }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Phone</p>
                    <p class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500">Address</p>
                    <p class="mt-1 text-gray-900">{{ $student->address }}</p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-500">Age</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            <div class="mt-8 flex flex-wrap gap-3">

                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 cursor-pointer">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                    Back to Students
                </a>

            </div>

        </div>

    </div>

</x-layouts.app>
