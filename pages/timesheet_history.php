<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-2">
            <i class="bx bx-history text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Timesheet History</h1>
        </div>
    </div>

    <!-- Timesheet History Table -->
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-md text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left whitespace-nowrap">Week</th>
                    <th class="p-3 text-left whitespace-nowrap">Total Hours</th>
                    <th class="p-3 text-left whitespace-nowrap">Submitted On</th>
                    <th class="p-3 text-left whitespace-nowrap">Status</th>
                    <th class="p-3 text-left whitespace-nowrap">Remarks</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">Aug 18 - Aug 24, 2025</td>
                    <td class="p-3 whitespace-nowrap">40</td>
                    <td class="p-3 whitespace-nowrap">Aug 25, 2025</td>
                    <td class="p-3 text-green-600 font-medium whitespace-nowrap">Approved</td>
                    <td class="p-3 whitespace-nowrap">Well done, no issues.</td>
                </tr>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">Aug 11 - Aug 17, 2025</td>
                    <td class="p-3 whitespace-nowrap">38</td>
                    <td class="p-3 whitespace-nowrap">Aug 18, 2025</td>
                    <td class="p-3 text-red-600 font-medium whitespace-nowrap">Rejected</td>
                    <td class="p-3 whitespace-nowrap">Missing OT approval.</td>
                </tr>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">Aug 4 - Aug 10, 2025</td>
                    <td class="p-3 whitespace-nowrap">42</td>
                    <td class="p-3 whitespace-nowrap">Aug 11, 2025</td>
                    <td class="p-3 text-green-600 font-medium whitespace-nowrap">Approved</td>
                    <td class="p-3 whitespace-nowrap">Includes approved OT.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
';

employeeLayout($dashboardContent);
?>
