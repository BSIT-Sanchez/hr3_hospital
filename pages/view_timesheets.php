<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-3">
        <div class="flex items-center gap-2">
            <i class="bx bx-time text-indigo-600 text-3xl"></i>
            <h1 class="text-xl sm:text-2xl font-semibold text-gray-800">View Timesheets</h1>
        </div>
       
    </div>

    <!-- Responsive Table -->
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full text-sm text-left text-gray-600">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Clock In</th>
                    <th class="px-4 py-2">Clock Out</th>
                    <th class="px-4 py-2">Total Hours</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">2025-09-01</td>
                    <td class="px-4 py-2">08:00 AM</td>
                    <td class="px-4 py-2">05:00 PM</td>
                    <td class="px-4 py-2">8</td>
                    <td class="px-4 py-2 text-green-600 font-medium">Approved</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>
';

employeeLayout($dashboardContent);
?>
