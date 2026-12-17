<x-layouts.app title="Edit Student">

    <div class="mx-auto max-w-2xl">

        <h1 class="mb-6 text-2xl font-bold text-gray-900">
            Edit Student
        </h1>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <x-students.form :student="$student" />

                <div class="mt-6 flex items-center gap-3">
                    <button
                        type="submit"
                        class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700"
                    >
                        Update Student
                    </button>

                    <a
                        href="{{ route('students.index') }}"
                        class="rounded-md border border-gray-300 px-5 py-2 text-gray-700 hover:bg-gray-100"
                    >
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>

</x-layouts.app>
