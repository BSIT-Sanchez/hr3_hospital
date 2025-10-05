<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2">
            <i class="bx bx-spreadsheet text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Review & Submit Timesheets</h1>
        </div>
     
    </div>

    <!-- Timesheet Table -->
    <div class="bg-white shadow rounded-lg p-6 overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-md text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-left">Clock In</th>
                    <th class="p-3 text-left">Clock Out</th>
                    <th class="p-3 text-left">Hours Worked</th>
                    <th class="p-3 text-left">Notes</th>
                </tr>
            </thead>
            <tbody id="timesheetTable">
                <!-- Dynamic rows will be loaded here via PHP or JS -->
                <tr class="border-t">
                    <td class="p-3">2025-08-29</td>
                    <td class="p-3">08:00 AM</td>
                    <td class="p-3">05:00 PM</td>
                    <td class="p-3">8</td>
                    <td class="p-3">Completed project tasks</td>
                </tr>
                <tr class="border-t">
                    <td class="p-3">2025-08-30</td>
                    <td class="p-3">09:00 AM</td>
                    <td class="p-3">04:00 PM</td>
                    <td class="p-3">7</td>
                    <td class="p-3">Team meeting and documentation</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="submitModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl p-6 w-96">
        <h2 class="text-lg font-semibold mb-4">Confirm Submission</h2>
        <p class="text-gray-600 mb-6">Once submitted, you will not be able to make further edits. Proceed?</p>
        <form id="timesheetForm" method="POST" action="submit_timesheet.php">
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeSubmitModal()" class="px-4 py-2 bg-gray-300 rounded-md hover:bg-gray-400 transition">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">Yes, Submit</button>
            </div>
        </form>
    </div>
</div>

<script>
function openSubmitModal() {
    document.getElementById("submitModal").classList.remove("hidden");
    document.getElementById("submitModal").classList.add("flex");
}

function closeSubmitModal() {
    document.getElementById("submitModal").classList.add("hidden");
    document.getElementById("submitModal").classList.remove("flex");
}
</script>
';

employeeLayout($dashboardContent);
?>
