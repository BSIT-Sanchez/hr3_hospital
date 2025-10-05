<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-4">
        <div class="flex items-center gap-2">
            <i class="bx bx-shuffle text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Request Shift Swaps</h1>
        </div>
        <button 
            onclick="openSwapModal()"
            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition flex items-center gap-2">
            <i class="bx bx-plus"></i> New Swap Request
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-md text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left whitespace-nowrap">Employee</th>
                    <th class="p-3 text-left whitespace-nowrap">Current Shift</th>
                    <th class="p-3 text-left whitespace-nowrap">Proposed Swap</th>
                    <th class="p-3 text-left whitespace-nowrap">Date</th>
                    <th class="p-3 text-left whitespace-nowrap">Status</th>
                    <th class="p-3 text-left whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-t">
                    <td class="p-3 whitespace-nowrap">John Doe</td>
                    <td class="p-3 whitespace-nowrap">Morning Shift (8 AM - 4 PM)</td>
                    <td class="p-3 whitespace-nowrap">Evening Shift (4 PM - 12 AM)</td>
                    <td class="p-3 whitespace-nowrap">2025-09-02</td>
                    <td class="p-3 whitespace-nowrap"><span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded">Pending</span></td>
                    <td class="p-3 flex gap-3 whitespace-nowrap flex-wrap sm:flex-nowrap">
                        <button class="text-blue-600 hover:underline flex items-center gap-1" onclick="viewSwap()"><i class="bx bx-show"></i> View</button>
                        <button class="text-red-600 hover:underline flex items-center gap-1" onclick="cancelSwap()"><i class="bx bx-x"></i> Cancel</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="swapModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
  <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
    <h2 class="text-xl font-semibold mb-4">Request Shift Swap</h2>
    <form>
      <label class="block mb-2 text-sm font-medium">Current Shift</label>
      <input type="text" class="w-full p-2 border rounded mb-3" placeholder="e.g., Morning Shift">

      <label class="block mb-2 text-sm font-medium">Proposed Shift</label>
      <input type="text" class="w-full p-2 border rounded mb-3" placeholder="e.g., Evening Shift">

      <label class="block mb-2 text-sm font-medium">Date</label>
      <input type="date" class="w-full p-2 border rounded mb-4">

      <div class="flex flex-col sm:flex-row justify-end gap-2 mt-4">
        <button type="button" onclick="closeSwapModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 w-full sm:w-auto">Cancel</button>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 w-full sm:w-auto">Submit</button>
      </div>
    </form>
    <button onclick="closeSwapModal()" class="absolute top-3 right-3 text-gray-600">
        <i class="bx bx-x text-2xl"></i>
    </button>
  </div>
</div>

<script>
function openSwapModal() {
    document.getElementById("swapModal").classList.remove("hidden");
}
function closeSwapModal() {
    document.getElementById("swapModal").classList.add("hidden");
}
function viewSwap() {
    alert("Viewing swap details...");
}
function cancelSwap() {
    if(confirm("Are you sure you want to cancel this shift swap request?")) {
        alert("Shift swap cancelled.");
    }
}
</script>
';

employeeLayout($dashboardContent);
?>
