@extends('admin.layouts.app')

@section('content')
<div class="p-4 sm:ml-64">
    <div class="p-4 border-2 border-gray-200 border-dashed rounded-lg mt-14">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold">User Details</h2>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                Back
            </a>
        </div>

        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
            <div class="space-y-4">
                <div class="flex justify-between border-b pb-2">
                    <span class="font-medium">ID:</span>
                    <span>{{ $user->id }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="font-medium">Name:</span>
                    <span>{{ $user->name }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="font-medium">Email:</span>
                    <span>{{ $user->email }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="font-medium">Role:</span>
                    <span class="px-2 py-1 text-xs rounded-full {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="font-medium">Created At:</span>
                    <span>{{ $user->created_at->format('M d, Y H:i') }}</span>
                </div>
                <div class="flex justify-between border-b pb-2">
                    <span class="font-medium">Updated At:</span>
                    <span>{{ $user->updated_at->format('M d, Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection