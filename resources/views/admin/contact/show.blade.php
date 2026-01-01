<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Contact Message') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-6">
                        <a href="{{ route('admin.contact-messages.index') }}" class="text-indigo-600 hover:text-indigo-900 mb-4 inline-block">
                            ← Back to Messages
                        </a>

                        <div class="space-y-4">
                            <div>
                                <h3 class="font-semibold text-gray-700">From</h3>
                                <p class="text-gray-900">{{ $contactMessage->name }} ({{ $contactMessage->email }})</p>
                            </div>

                            <div>
                                <h3 class="font-semibold text-gray-700">Subject</h3>
                                <p class="text-gray-900">{{ $contactMessage->subject }}</p>
                            </div>

                            <div>
                                <h3 class="font-semibold text-gray-700">Message</h3>
                                <p class="text-gray-900 whitespace-pre-wrap">{{ $contactMessage->message }}</p>
                            </div>

                            <div>
                                <h3 class="font-semibold text-gray-700">Received</h3>
                                <p class="text-gray-900">{{ $contactMessage->created_at->format('F j, Y g:i A') }}</p>
                            </div>

                            @if($contactMessage->admin_reply)
                                <div class="mt-6 p-4 bg-gray-50 rounded">
                                    <h3 class="font-semibold text-gray-700 mb-2">Your Reply</h3>
                                    <p class="text-gray-900 whitespace-pre-wrap">{{ $contactMessage->admin_reply }}</p>
                                    <p class="text-sm text-gray-600 mt-2">Replied on {{ $contactMessage->replied_at->format('F j, Y g:i A') }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if(!$contactMessage->admin_reply)
                        <div class="border-t pt-6">
                            <h3 class="text-lg font-semibold mb-4">Reply</h3>
                            <form method="POST" action="{{ route('admin.contact-messages.reply', $contactMessage) }}">
                                @csrf
                                @method('PATCH')

                                <div class="mb-4">
                                    <label for="admin_reply" class="block text-sm font-medium text-gray-700">Your Reply</label>
                                    <textarea name="admin_reply" id="admin_reply" rows="6" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('admin_reply') }}</textarea>
                                    @error('admin_reply')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                                    Send Reply
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

