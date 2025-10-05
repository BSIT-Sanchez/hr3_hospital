<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex items-center gap-2 mb-6">
        <i class="bx bx-pie-chart-alt-2 text-indigo-600 text-3xl"></i>
        <h1 class="text-2xl font-semibold text-gray-800">Leave Balances</h1>
    </div>

    <!-- Card List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Sample Leave Balance Card -->
        <div class="bg-white p-5 rounded-xl shadow-lg">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold text-gray-700">Vacation Leave</h2>
                <span class="text-sm text-gray-500">10 days left</span>
            </div>
            <div class="h-2 w-full bg-gray-200 rounded-full mb-4">
                <div class="h-2 bg-indigo-500 rounded-full" style="width: 70%;"></div>
            </div>
            <button onclick="openRequestModal()" class="w-full bg-indigo-600 text-white px-3 py-2 rounded-md hover:bg-indigo-700 transition">
                Request Leave
            </button>
        </div>

        <!-- Repeat for other leave types -->
        <div class="bg-white p-5 rounded-xl shadow-lg">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg font-semibold text-gray-700">Sick Leave</h2>
                <span class="text-sm text-gray-500">5 days left</span>
            </div>
            <div class="h-2 w-full bg-gray-200 rounded-full mb-4">
                <div class="h-2 bg-green-500 rounded-full" style="width: 50%;"></div>
            </div>
            <button onclick="openRequestModal()" class="w-full bg-indigo-600 text-white px-3 py-2 rounded-md hover:bg-indigo-700 transition">
                Request Leave
            </button>
        </div>
    </div>

    <!-- Modal -->
    <div id="requestModal" class="fixed inset-0 bg-black bg-opacity-40 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg p-6 relative">
            <button onclick="closeRequestModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                <i class="bx bx-x text-2xl"></i>
            </button>
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Submit Leave Request</h3>

            <form action="submit_leave.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-gray-700 mb-2">Leave Type</label>
                    <select name="leave_type" class="w-full border rounded-md p-2 focus:ring focus:ring-indigo-200">
                        <option value="Vacation">Vacation Leave</option>
                        <option value="Sick">Sick Leave</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Start Date</label>
                    <input type="date" name="start_date" class="w-full border rounded-md p-2">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">End Date</label>
                    <input type="date" name="end_date" class="w-full border rounded-md p-2">
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Reason</label>
                    <textarea name="reason" rows="3" class="w-full border rounded-md p-2"></textarea>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function openRequestModal() {
    document.getElementById("requestModal").classList.remove("hidden");
}
function closeRequestModal() {
    document.getElementById("requestModal").classList.add("hidden");
}
</script>
';

employeeLayout($dashboardContent);
?>
