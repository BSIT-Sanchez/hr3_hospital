<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2">
            <i class="bx bx-home text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white shadow rounded-lg p-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-700">Employees</h2>
                <p class="text-2xl font-bold text-indigo-600 mt-2">120</p>
            </div>
            <i class="bx bx-user text-4xl text-indigo-200"></i>
        </div>
        <div class="bg-white shadow rounded-lg p-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-700">Leave Requests</h2>
                <p class="text-2xl font-bold text-indigo-600 mt-2">15</p>
            </div>
            <i class="bx bx-paper-plane text-4xl text-indigo-200"></i>
        </div>
        <div class="bg-white shadow rounded-lg p-6 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-700">Timesheets Pending</h2>
                <p class="text-2xl font-bold text-indigo-600 mt-2">8</p>
            </div>
            <i class="bx bx-time text-4xl text-indigo-200"></i>
        </div>
    </div>

    <!-- Recent Activity Table -->
    <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Recent Activities</h2>
        <table class="w-full border border-gray-200 rounded-md text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-left">Employee</th>
                    <th class="p-3 text-left">Activity</th>
                    <th class="p-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody id="activityTable">
                <tr class="border-t">
                    <td class="p-3">2025-09-01</td>
                    <td class="p-3">John Doe</td>
                    <td class="p-3">Submitted Timesheet</td>
                    <td class="p-3 text-green-600">Approved</td>
                </tr>
                <tr class="border-t">
                    <td class="p-3">2025-09-01</td>
                    <td class="p-3">Jane Smith</td>
                    <td class="p-3">Requested Leave</td>
                    <td class="p-3 text-yellow-600">Pending</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <button onclick="location.href=\'request_leave.php\'" class="w-full bg-indigo-600 text-white p-4 rounded-lg shadow hover:bg-indigo-700 transition">
            Request Leave
        </button>
        <button onclick="location.href=\'review_submit.php\'" class="w-full bg-green-600 text-white p-4 rounded-lg shadow hover:bg-green-700 transition">
            Review Timesheets
        </button>
        <button onclick="location.href=\'approve_deny_leave.php\'" class="w-full bg-yellow-600 text-white p-4 rounded-lg shadow hover:bg-yellow-700 transition">
            Approve Leave
        </button>
    </div>
</div>
';

employeeLayout($dashboardContent);
?>
