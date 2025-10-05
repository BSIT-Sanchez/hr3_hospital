<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-2">
            <i class="bx bx-calendar text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Manage Timesheets</h1>
        </div>
        <button 
            onclick="openFilterModal()"
            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">
            Filter
        </button>
    </div>

    <!-- Timesheet Table -->
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-md text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left whitespace-nowrap">Employee</th>
                    <th class="p-3 text-left whitespace-nowrap">Week</th>
                    <th class="p-3 text-left whitespace-nowrap">Total Hours</th>
                    <th class="p-3 text-left whitespace-nowrap">Status</th>
                    <th class="p-3 text-left whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">John Doe</td>
                    <td class="p-3 whitespace-nowrap">Aug 25 - Aug 31</td>
                    <td class="p-3 whitespace-nowrap">40</td>
                    <td class="p-3 whitespace-nowrap"><span class="bg-green-100 text-green-700 px-2 py-1 rounded">Approved</span></td>
                    <td class="p-3 flex gap-2 whitespace-nowrap">
                        <button class="text-blue-600 hover:underline" onclick="viewTimesheet()">View</button>
                        <button class="text-red-600 hover:underline" onclick="deleteTimesheet()">Delete</button>
                    </td>
                </tr>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">Jane Smith</td>
                    <td class="p-3 whitespace-nowrap">Aug 25 - Aug 31</td>
                    <td class="p-3 whitespace-nowrap">38</td>
                    <td class="p-3 whitespace-nowrap"><span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Pending</span></td>
                    <td class="p-3 flex gap-2 whitespace-nowrap">
                        <button class="text-blue-600 hover:underline" onclick="viewTimesheet()">View</button>
                        <button class="text-green-600 hover:underline" onclick="approveTimesheet()">Approve</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
function viewTimesheet() {
    alert("View timesheet details modal...");
}
function deleteTimesheet() {
    if(confirm("Are you sure you want to delete this timesheet?")) {
        alert("Timesheet deleted.");
    }
}
function approveTimesheet() {
    alert("Timesheet approved!");
}
function openFilterModal() {
    alert("Filter modal will open...");
}
</script>
';

employeeLayout($dashboardContent);
?>
