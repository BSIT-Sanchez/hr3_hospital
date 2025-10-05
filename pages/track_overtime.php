<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-2">
            <i class="bx bx-time-five text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Track Overtime</h1>
        </div>
        <button 
            onclick="openOvertimeModal()"
            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition flex items-center gap-1">
            <i class="bx bx-plus-circle"></i> Add Overtime
        </button>
    </div>

    <!-- Overtime Records Table -->
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-md text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left whitespace-nowrap">Employee</th>
                    <th class="p-3 text-left whitespace-nowrap">Date</th>
                    <th class="p-3 text-left whitespace-nowrap">Hours</th>
                    <th class="p-3 text-left whitespace-nowrap">Reason</th>
                    <th class="p-3 text-left whitespace-nowrap">Status</th>
                    <th class="p-3 text-left whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">John Doe</td>
                    <td class="p-3 whitespace-nowrap">2025-08-29</td>
                    <td class="p-3 whitespace-nowrap">2.5</td>
                    <td class="p-3 whitespace-nowrap">Project Deadline</td>
                    <td class="p-3 whitespace-nowrap"><span class="bg-green-100 text-green-700 px-2 py-1 rounded">Approved</span></td>
                    <td class="p-3 flex gap-3 whitespace-nowrap">
                        <button class="text-blue-600" onclick="viewOvertime()"><i class="bx bx-show text-xl"></i></button>
                        <button class="text-red-600" onclick="deleteOvertime()"><i class="bx bx-trash text-xl"></i></button>
                    </td>
                </tr>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">Jane Smith</td>
                    <td class="p-3 whitespace-nowrap">2025-08-30</td>
                    <td class="p-3 whitespace-nowrap">3</td>
                    <td class="p-3 whitespace-nowrap">System Upgrade</td>
                    <td class="p-3 whitespace-nowrap"><span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Pending</span></td>
                    <td class="p-3 flex gap-3 whitespace-nowrap">
                        <button class="text-blue-600" onclick="viewOvertime()"><i class="bx bx-show text-xl"></i></button>
                        <button class="text-green-600" onclick="approveOvertime()"><i class="bx bx-check-circle text-xl"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal for Adding Overtime -->
<div id="overtimeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <h2 class="text-xl font-semibold mb-4">Add Overtime</h2>
        <form>
            <div class="mb-3">
                <label class="block text-sm font-medium">Date</label>
                <input type="date" class="w-full border rounded px-3 py-2 mt-1">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Hours</label>
                <input type="number" step="0.1" class="w-full border rounded px-3 py-2 mt-1">
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Reason</label>
                <textarea class="w-full border rounded px-3 py-2 mt-1" rows="3"></textarea>
            </div>
            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-4">
                <button type="button" onclick="closeOvertimeModal()" class="px-4 py-2 border rounded w-full sm:w-auto">Cancel</button>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded w-full sm:w-auto">Save</button>
            </div>
        </form>
        <button onclick="closeOvertimeModal()" class="absolute top-3 right-3 text-gray-600">
            <i class="bx bx-x text-2xl"></i>
        </button>
    </div>
</div>

<script>
function viewOvertime() {
    alert("Viewing overtime details...");
}
function deleteOvertime() {
    if(confirm("Are you sure you want to delete this overtime record?")) {
        alert("Overtime record deleted.");
    }
}
function approveOvertime() {
    alert("Overtime approved!");
}
function openOvertimeModal() {
    document.getElementById("overtimeModal").classList.remove("hidden");
    document.getElementById("overtimeModal").classList.add("flex");
}
function closeOvertimeModal() {
    document.getElementById("overtimeModal").classList.add("hidden");
}
</script>
';

employeeLayout($dashboardContent);
?>
