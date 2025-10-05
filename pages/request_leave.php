<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2">
            <i class="bx bx-calendar-plus text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Request Leave</h1>
        </div>
        <button 
            onclick="openLeaveModal()" 
            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">
            + New Request
        </button>
    </div>

    <!-- Leave Request List -->
    <div class="bg-white rounded-xl shadow-lg p-6 max-w-4xl mx-auto">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Your Leave History</h2>

        <div class="space-y-4">

            <!-- Sample Leave Card -->
            <div class="border rounded-lg p-4 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Vacation Leave</h3>
                    <p class="text-gray-600 text-sm">Jan 10, 2025 - Jan 15, 2025</p>
                    <p class="text-gray-500 text-sm">Reason: Family trip</p>
                </div>
                <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700 font-medium">
                    Pending
                </span>
            </div>

            <!-- Another Sample Leave Card -->
            <div class="border rounded-lg p-4 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Sick Leave</h3>
                    <p class="text-gray-600 text-sm">Feb 01, 2025 - Feb 03, 2025</p>
                    <p class="text-gray-500 text-sm">Reason: Flu and rest</p>
                </div>
                <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-700 font-medium">
                    Approved
                </span>
            </div>

        </div>
    </div>

    <!-- Leave Modal -->
    <div id="leaveModal" class="fixed inset-0 bg-black bg-opacity-40 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg p-6 relative">
            <button onclick="closeLeaveModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                <i class="bx bx-x text-2xl"></i>
            </button>

            <h3 class="text-xl font-semibold text-gray-800 mb-4">Submit Leave Request</h3>

            <form action="submit_leave.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-gray-700 mb-2">Leave Type</label>
                    <select name="leave_type" class="w-full border rounded-md p-2 focus:ring focus:ring-indigo-200">
                        <option value="Vacation">Vacation Leave</option>
                        <option value="Sick">Sick Leave</option>
                        <option value="Emergency">Emergency Leave</option>
                        <option value="Maternity">Maternity Leave</option>
                        <option value="Paternity">Paternity Leave</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Start Date</label>
                    <input type="date" name="start_date" class="w-full border rounded-md p-2 focus:ring focus:ring-indigo-200">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">End Date</label>
                    <input type="date" name="end_date" class="w-full border rounded-md p-2 focus:ring focus:ring-indigo-200">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Reason</label>
                    <textarea name="reason" rows="3" class="w-full border rounded-md p-2 focus:ring focus:ring-indigo-200" placeholder="Enter reason for leave..."></textarea>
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
function openLeaveModal() {
    document.getElementById("leaveModal").classList.remove("hidden");
}
function closeLeaveModal() {
    document.getElementById("leaveModal").classList.add("hidden");
}
</script>
';

employeeLayout($dashboardContent);
?>
