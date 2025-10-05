<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-2">
            <i class="bx bx-calendar-minus text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Request Time Off</h1>
        </div>
        <button 
            onclick="openTimeOffModal()"
            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition flex items-center gap-1">
            <i class="bx bx-plus"></i> New Request
        </button>
    </div>

    <!-- Requests Table -->
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-md text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left whitespace-nowrap">Date</th>
                    <th class="p-3 text-left whitespace-nowrap">Duration</th>
                    <th class="p-3 text-left whitespace-nowrap">Reason</th>
                    <th class="p-3 text-left whitespace-nowrap">Status</th>
                    <th class="p-3 text-left whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">2025-09-10</td>
                    <td class="p-3 whitespace-nowrap">2 Days</td>
                    <td class="p-3 whitespace-nowrap">Family Event</td>
                    <td class="p-3 whitespace-nowrap">
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded">Approved</span>
                    </td>
                    <td class="p-3 flex gap-3 whitespace-nowrap flex-wrap sm:flex-nowrap">
                        <button class="text-blue-600 hover:underline flex items-center gap-1" onclick="viewRequest()"><i class="bx bx-show"></i></button>
                        <button class="text-red-600 hover:underline flex items-center gap-1" onclick="cancelRequest()"><i class="bx bx-trash"></i></button>
                    </td>
                </tr>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">2025-09-15</td>
                    <td class="p-3 whitespace-nowrap">1 Day</td>
                    <td class="p-3 whitespace-nowrap">Medical</td>
                    <td class="p-3 whitespace-nowrap">
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Pending</span>
                    </td>
                    <td class="p-3 flex gap-3 whitespace-nowrap flex-wrap sm:flex-nowrap">
                        <button class="text-blue-600 hover:underline flex items-center gap-1" onclick="viewRequest()"><i class="bx bx-show"></i></button>
                        <button class="text-red-600 hover:underline flex items-center gap-1" onclick="cancelRequest()"><i class="bx bx-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Request Modal -->
<div id="timeOffModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <h2 class="text-xl font-semibold mb-4">New Time-Off Request</h2>
        <form>
            <label class="block mb-2 text-sm">Start Date</label>
            <input type="date" class="w-full border rounded p-2 mb-3">

            <label class="block mb-2 text-sm">End Date</label>
            <input type="date" class="w-full border rounded p-2 mb-3">

            <label class="block mb-2 text-sm">Reason</label>
            <textarea class="w-full border rounded p-2 mb-4" rows="3"></textarea>

            <div class="flex flex-col sm:flex-row justify-end gap-3">
                <button type="button" onclick="closeTimeOffModal()" class="px-4 py-2 border rounded w-full sm:w-auto">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 w-full sm:w-auto">Submit</button>
            </div>
        </form>
        <button onclick="closeTimeOffModal()" class="absolute top-3 right-3 text-gray-600">
            <i class="bx bx-x text-2xl"></i>
        </button>
    </div>
</div>

<script>
function viewRequest() {
    alert("Viewing time-off request details...");
}
function cancelRequest() {
    if(confirm("Cancel this request?")) {
        alert("Request canceled.");
    }
}
function openTimeOffModal() {
    document.getElementById("timeOffModal").classList.remove("hidden");
}
function closeTimeOffModal() {
    document.getElementById("timeOffModal").classList.add("hidden");
}
</script>
';

employeeLayout($dashboardContent);
?>
