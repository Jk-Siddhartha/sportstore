@extends('admin.layouts.app')

@section('title', 'Admin Dashboard - Bulk Upload Logs')

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg mt-14">
    <h1 class="text-2xl font-semibold mb-6">Bulk Upload Logs</h1>
    
    @if($logs->count() > 0)
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Section</th>
                    <th scope="col" class="px-6 py-3">Processed</th>
                    <th scope="col" class="px-6 py-3">Success</th>
                    <th scope="col" class="px-6 py-3">Failed</th>
                    <th scope="col" class="px-6 py-3">Date</th>
                    <th scope="col" class="px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                @php
                    $result = json_decode($log->result, true);
                @endphp
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $log->id }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{ ucfirst(str_replace('_', ' ', $log->section)) }}
                    </td>
                    <td class="px-6 py-4">{{ $result['processed'] ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-green-600">{{ $result['success'] ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-red-600">{{ $result['failed'] ?? 'N/A' }}</td>
                    <td class="px-6 py-4">{{ $log->created_at->format('M d, Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <button type="button" 
                                class="text-blue-600 hover:text-blue-900 view-log-details" 
                                data-log-id="{{ $log->id }}"
                                data-modal-target="logDetailsModal"
                                data-modal-toggle="logDetailsModal">
                            View Details
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Pagination -->
        <div class="p-4">
        </div>
    </div>
    @else
    <div class="p-4 text-center text-gray-500">
        No bulk upload logs found.
    </div>
    @endif
</div>

<!-- Log Details Modal -->
<div id="logDetailsModal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-4xl max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow">
            <!-- Modal header -->
            <div class="flex items-start justify-between p-4 border-b rounded-t">
                <h3 class="text-xl font-semibold text-gray-900">
                    Bulk Upload Details
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center" data-modal-hide="logDetailsModal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <div class="p-6 space-y-6">
                <div id="logDetailsContent"></div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewButtons = document.querySelectorAll('.view-log-details');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const logId = this.getAttribute('data-log-id');
            
            fetch(`/admin/bulk-logs/${logId}/details`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('logDetailsContent').innerHTML = data.html;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('logDetailsContent').innerHTML = '<p class="text-red-500">Error loading log details.</p>';
                });
        });
    });
});
</script>
@endsection