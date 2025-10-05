<?php
include '../layout/employeeLayout.php';

// Dummy Data for Pending Requests
$pendingRequests = [
    ["id" => 1, "employee" => "John Doe", "leave_type" => "Vacation Leave", "start_date" => "2025-09-10", "end_date" => "2025-09-15", "reason" => "Family vacation"],
    ["id" => 2, "employee" => "Jane Smith", "leave_type" => "Sick Leave", "start_date" => "2025-09-05", "end_date" => "2025-09-07", "reason" => "Flu recovery"]
];

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-3">
        <div class="flex items-center gap-2">
            <i class="bx bx-check-circle text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Approve/Deny Leave Requests</h1>
        </div>
    </div>

    <!-- Leave Requests List -->
    <div class="bg-white rounded-xl shadow-md p-4 overflow-x-auto">
        <table class="min-w-full border-collapse text-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="p-3 text-left whitespace-nowrap">Employee</th>
                    <th class="p-3 text-left whitespace-nowrap">Leave Type</th>
                    <th class="p-3 text-left whitespace-nowrap">Duration</th>
                    <th class="p-3 text-left whitespace-nowrap">Reason</th>
                    <th class="p-3 text-center whitespace-nowrap">Action</th>
                </tr>
            </thead>
            <tbody>';

foreach ($pendingRequests as $request) {
    $dashboardContent .= '
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 whitespace-nowrap">' . htmlspecialchars($request["employee"]) . '</td>
                    <td class="p-3 whitespace-nowrap">' . htmlspecialchars($request["leave_type"]) . '</td>
                    <td class="p-3 whitespace-nowrap">' . $request["start_date"] . ' to ' . $request["end_date"] . '</td>
                    <td class="p-3 whitespace-nowrap">' . htmlspecialchars($request["reason"]) . '</td>
                    <td class="p-3 text-center whitespace-nowrap">
                        <form action="process_leave.php" method="POST" class="inline">
                            <input type="hidden" name="leave_id" value="' . $request["id"] . '">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded-md hover:bg-green-600 transition">Approve</button>
                        </form>
                        <form action="process_leave.php" method="POST" class="inline ml-2">
                            <input type="hidden" name="leave_id" value="' . $request["id"] . '">
                            <input type="hidden" name="action" value="deny">
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded-md hover:bg-red-600 transition">Deny</button>
                        </form>
                    </td>
                </tr>';
}

$dashboardContent .= '
            </tbody>
        </table>
    </div>
</div>
';

employeeLayout($dashboardContent);
?>
