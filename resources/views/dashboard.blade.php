<x-app-layout>
    <div class="max-w-2xl mx-auto py-10">

        <form action="{{ route('statuses.store') }}" method="POST"
              class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow mb-6">

            @csrf

            <textarea
                name="content"
                rows="3"
                maxlength="280"
                class="w-full rounded-lg border-gray-300 dark:bg-gray-900 dark:text-white"
                placeholder="Quoi de neuf ?"></textarea>

            <button
                class="mt-3 bg-blue-500 text-white px-4 py-2 rounded-lg">
                Publier
            </button>
        </form>

        @foreach($statuses as $status)

            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow mb-4">

                <div class="font-bold text-gray-900 dark:text-white">
                    {{ $status->user->name }}
                </div>

                <div class="text-gray-700 dark:text-gray-300 mt-2">
                    {{ $status->content }}
                </div>

                <div class="text-sm text-gray-500 mt-2">
                    {{ $status->created_at->diffForHumans() }}
                </div>

            </div>

        @endforeach

    </div>
</x-app-layout>