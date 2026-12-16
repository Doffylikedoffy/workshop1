<nav class="bg-gray-900 text-white px-4 py-4 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <!-- Application Brand -->
        <a href="{{ url('/') }}"
           class="text-xl font-bold tracking-wide hover:text-gray-300 transition">
            Training Institute
        </a>

        <!-- Navigation Links -->
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3 w-full md:w-auto">

            <a href="{{ route('students.index') }}"
               class="px-4 py-2 rounded-lg transition
               {{ request()->routeIs('students.*')
                    ? 'bg-blue-600 text-white'
                    : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="px-4 py-2 rounded-lg transition
               {{ request()->routeIs('courses.*')
                    ? 'bg-blue-600 text-white'
                    : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                Courses
            </a>

        </div>
    </div>
</nav>
