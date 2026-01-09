@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-black mb-6">FAQ Suggestions</h1>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-black">
                    @if (session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-black uppercase tracking-wider">Question</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-black uppercase tracking-wider">Submitted By</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-black uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-black uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($suggestions as $suggestion)
                                    <tr>
                                        <td class="px-6 py-4 text-sm text-black">{{ $suggestion->question }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-black">
                                            {{ $suggestion->name ?: 'Anonymous' }}
                                            @if($suggestion->email)
                                                <br><span class="text-black text-xs">{{ $suggestion->email }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-black">{{ $suggestion->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="showApproveModal({{ $suggestion->id }}, '{{ addslashes($suggestion->question) }}')" class="text-green-600 hover:text-green-900 mr-3">Approve</button>
                                            <form method="POST" action="{{ route('admin.faq-suggestions.reject', $suggestion) }}" class="inline" onsubmit="return confirm('Are you sure you want to reject this suggestion?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-red-600 hover:text-red-900">Reject</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-black">No pending suggestions.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="approveModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium mb-4">Approve Suggestion</h3>
                <form id="approveForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-4">
                        <label for="faq_category_id" class="block text-sm font-medium text-black">Category</label>
                        <select name="faq_category_id" id="faq_category_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-black bg-white focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach(\App\Models\FaqCategory::orderBy('name')->get() as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="answer" class="block text-sm font-medium text-black">Answer</label>
                        <textarea name="answer" id="answer" rows="4" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-black bg-white focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-green-600 px-4 py-2 rounded hover:bg-green-700 font-medium" style="color: black;">Approve</button>
                        <button type="button" onclick="hideApproveModal()" class="text-black hover:text-black">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showApproveModal(id, question) {
            document.getElementById('approveForm').action = '/admin/faq-suggestions/' + id + '/approve';
            document.getElementById('approveModal').classList.remove('hidden');
        }

        function hideApproveModal() {
            document.getElementById('approveModal').classList.add('hidden');
        }
    </script>
@endsection



