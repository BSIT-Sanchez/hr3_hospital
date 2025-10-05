<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-2">
            <i class="bx bx-check-circle text-green-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Approve Timesheets</h1>
        </div>
    </div>

    <!-- Timesheet Approval Table -->
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-md text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left whitespace-nowrap">Employee</th>
                    <th class="p-3 text-left whitespace-nowrap">Week</th>
                    <th class="p-3 text-left whitespace-nowrap">Total Hours</th>
                    <th class="p-3 text-left whitespace-nowrap">Status</th>
                    <th class="p-3 text-center whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">John Doe</td>
                    <td class="p-3 whitespace-nowrap">Aug 25 - Aug 31, 2025</td>
                    <td class="p-3 whitespace-nowrap">40</td>
                    <td class="p-3 text-yellow-600 whitespace-nowrap">Pending</td>
                    <td class="p-3 text-center flex flex-wrap justify-center gap-2">
                        <button onclick="approveTimesheet()" class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">Approve</button>
                        <button onclick="rejectTimesheet()" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Reject</button>
                    </td>
                </tr>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">Jane Smith</td>
                    <td class="p-3 whitespace-nowrap">Aug 25 - Aug 31, 2025</td>
                    <td class="p-3 whitespace-nowrap">38</td>
                    <td class="p-3 text-yellow-600 whitespace-nowrap">Pending</td>
                    <td class="p-3 text-center flex flex-wrap justify-center gap-2">
                        <button onclick="approveTimesheet()" class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">Approve</button>
                        <button onclick="rejectTimesheet()" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Reject</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
function approveTimesheet() {
    alert("Timesheet approved successfully!");
}
function rejectTimesheet() {
    alert("Timesheet rejected!");
}
</script>
';

employeeLayout($dashboardContent);
?>
