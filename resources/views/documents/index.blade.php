<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow">

                <h1 class="text-3xl font-bold mb-4">
                    Productivity Docs
                </h1>

                <p class="mb-6">
                    Welcome, {{ auth()->user()->name }}
                </p>

                <form action="{{ route('documents.store') }}" method="POST">
                    @csrf
                    <button class="bg-blue-600 text-white px-4 py-2 rounded mb-6">
                        + New Document
                    </button>
                </form>

                <h2 class="text-xl font-semibold mb-4">My Documents</h2>

                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-300">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="p-3 border">Title</th>
                                <th class="p-3 border">Created At</th>
                                <th class="p-3 border">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($documents as $document)
                                <tr>
                                    <td class="p-3 border">
                                        {{ $document->title }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $document->created_at->format('d M Y H:i') }}
                                    </td>

                                    <td class="p-3 border">
                                        <div class="flex gap-2 flex-wrap">

                                            <a href="{{ route('documents.show', $document->id) }}"
                                               class="bg-yellow-500 text-white px-3 py-1 rounded">
                                                Edit
                                            </a>

                                            <button
                                                onclick="copyShareLink('{{ url('/shared/'.$document->share_token) }}')"
                                                class="bg-green-600 text-white px-3 py-1 rounded">
                                                Share
                                            </button>

                                            <form action="{{ route('documents.destroy', $document->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="bg-red-600 text-white px-3 py-1 rounded"
                                                        onclick="return confirm('Delete document?')">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center p-4">
                                        No documents yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

<script>
function copyShareLink(link) {
    navigator.clipboard.writeText(link);
    alert("Share link copied:\n" + link);
}
</script>
</x-app-layout>