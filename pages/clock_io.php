<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2">
            <i class="bx bx-time text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Clock In / Clock Out</h1>
        </div>
    </div>

    <!-- Time Display -->
    <div class="bg-white shadow rounded-lg p-6 text-center max-w-lg mx-auto">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Current Time</h2>
        <p id="currentTime" class="text-3xl font-bold text-indigo-600 mb-6"></p>

        <!-- Clock In/Out Buttons -->
        <div class="flex justify-center gap-4">
            <button id="clockInBtn" class="bg-green-500 text-white px-6 py-2 rounded-md hover:bg-green-600 transition">
                Clock In
            </button>
            <button id="clockOutBtn" class="bg-red-500 text-white px-6 py-2 rounded-md hover:bg-red-600 transition">
                Clock Out
            </button>
        </div>
    </div>

    <!-- Attendance Log -->
    <div class="bg-white shadow rounded-lg p-6 mt-6 max-w-3xl mx-auto">
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Today\'s Log</h2>
        <table class="w-full text-left border border-gray-200 rounded-md">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Action</th>
                    <th class="p-3">Time</th>
                </tr>
            </thead>
            <tbody id="logBody">
                <!-- Logs will be appended here -->
            </tbody>
        </table>
    </div>

</div>

<script>
// Update current time display
function updateTime() {
    const now = new Date();
    document.getElementById("currentTime").textContent = now.toLocaleTimeString();
}
setInterval(updateTime, 1000);
updateTime();

// Log Clock In/Out
const logBody = document.getElementById("logBody");

document.getElementById("clockInBtn").addEventListener("click", () => {
    const now = new Date();
    const timeStr = now.toLocaleTimeString();
    
    const row = document.createElement("tr");
    row.classList.add("border-t");
    row.innerHTML = `<td class="p-3">Clock In</td><td class="p-3">${timeStr}</td>`;
    logBody.appendChild(row);

    // Optional: disable button after clock in
    document.getElementById("clockInBtn").disabled = true;
    document.getElementById("clockInBtn").classList.add("opacity-50", "cursor-not-allowed");
});

document.getElementById("clockOutBtn").addEventListener("click", () => {
    const now = new Date();
    const timeStr = now.toLocaleTimeString();
    
    const row = document.createElement("tr");
    row.classList.add("border-t");
    row.innerHTML = `<td class="p-3">Clock Out</td><td class="p-3">${timeStr}</td>`;
    logBody.appendChild(row);

    // Optional: disable button after clock out
    document.getElementById("clockOutBtn").disabled = true;
    document.getElementById("clockOutBtn").classList.add("opacity-50", "cursor-not-allowed");
});
</script>
';

employeeLayout($dashboardContent);
?>
