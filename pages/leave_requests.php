<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2">
            <i class="bx bx-calendar-event text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Leave Requests</h1>
        </div>
        <button onclick="openLeaveModal()" 
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">
            Apply for Leave
        </button>
    </div>

    <!-- Leave Requests Table -->
    <div class="bg-white shadow rounded-lg p-4">
        <table class="min-w-full text-sm text-left text-gray-600">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2">Leave Type</th>
                    <th class="px-4 py-2">Start Date</th>
                    <th class="px-4 py-2">End Date</th>
                    <th class="px-4 py-2">Days</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">Vacation</td>
                    <td class="px-4 py-2">2025-09-10</td>
                    <td class="px-4 py-2">2025-09-15</td>
                    <td class="px-4 py-2">5</td>
                    <td class="px-4 py-2 text-yellow-600 font-medium">Pending</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="leaveModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded-lg w-full max-w-md p-6 shadow-lg">
    <h2 class="text-xl font-semibold text-gray-800 mb-4">Apply for Leave</h2>
    <form id="leaveForm" class="space-y-4">
      <div>
        <label class="block text-sm text-gray-600">Leave Type</label>
        <select class="w-full border rounded-md p-2">
          <option value="">Select</option>
          <option>Vacation</option>
          <option>Sick Leave</option>
          <option>Emergency Leave</option>
        </select>
      </div>
      <div>
        <label class="block text-sm text-gray-600">Start Date</label>
        <input type="date" class="w-full border rounded-md p-2" />
      </div>
      <div>
        <label class="block text-sm text-gray-600">End Date</label>
        <input type="date" class="w-full border rounded-md p-2" />
      </div>
      <div>
        <label class="block text-sm text-gray-600">Reason</label>
        <textarea class="w-full border rounded-md p-2" rows="3"></textarea>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeLeaveModal()" class="px-4 py-2 bg-gray-300 rounded-md hover:bg-gray-400">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Submit</button>
      </div>
    </form>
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
