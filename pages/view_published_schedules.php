<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-2">
            <i class="bx bx-calendar-alt text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">View Published Schedules</h1>
        </div>
    </div>

    <!-- Schedule List -->
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-md text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left whitespace-nowrap">Employee</th>
                    <th class="p-3 text-left whitespace-nowrap">Shift</th>
                    <th class="p-3 text-left whitespace-nowrap">Date</th>
                    <th class="p-3 text-left whitespace-nowrap">Time</th>
                    <th class="p-3 text-left whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">John Doe</td>
                    <td class="p-3 whitespace-nowrap">Morning</td>
                    <td class="p-3 whitespace-nowrap">2025-09-05</td>
                    <td class="p-3 whitespace-nowrap">08:00 AM - 04:00 PM</td>
                    <td class="p-3 whitespace-nowrap">
                        <button class="text-blue-600 hover:underline flex items-center gap-1" onclick="openScheduleModal()">
                            <i class="bx bx-show"></i> View
                        </button>
                    </td>
                </tr>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">Jane Smith</td>
                    <td class="p-3 whitespace-nowrap">Night</td>
                    <td class="p-3 whitespace-nowrap">2025-09-06</td>
                    <td class="p-3 whitespace-nowrap">09:00 PM - 05:00 AM</td>
                    <td class="p-3 whitespace-nowrap">
                        <button class="text-blue-600 hover:underline flex items-center gap-1" onclick="openScheduleModal()">
                            <i class="bx bx-show"></i> View
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Schedule Modal -->
<div id="scheduleModal" class="fixed inset-0 bg-black bg-opacity-40 hidden flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h2 class="text-xl font-semibold mb-4">Schedule Details</h2>
        <p><strong>Employee:</strong> John Doe</p>
        <p><strong>Shift:</strong> Morning</p>
        <p><strong>Date:</strong> 2025-09-05</p>
        <p><strong>Time:</strong> 08:00 AM - 04:00 PM</p>

        <div class="mt-6 flex justify-end gap-2">
            <button onclick="closeScheduleModal()" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 w-full sm:w-auto">Close</button>
        </div>
    </div>
</div>

<script>
function openScheduleModal() {
    document.getElementById("scheduleModal").classList.remove("hidden");
}
function closeScheduleModal() {
    document.getElementById("scheduleModal").classList.add("hidden");
}
</script>
';

employeeLayout($dashboardContent);
?>
