<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2">
            <i class="bx bx-money text-green-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Submit Claims & Reimbursement</h1>
        </div>
        <!-- Add New Claim Button -->
        <button onclick="openModal()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
            + Add New Claim
        </button>
    </div>

    <div class="grid md:grid-cols-4 gap-6 mb-6">
    <!-- Claim Card -->
    <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="font-semibold text-gray-800 text-lg">Travel Reimbursement</h3>
        <p class="text-gray-600 mt-1 text-sm">Amount: ₱1,500.00</p>
        <span class="inline-block mt-2 px-3 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
            Pending
        </span>
    </div>

    <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="font-semibold text-gray-800 text-lg">Medical Claim</h3>
        <p class="text-gray-600 mt-1 text-sm">Amount: ₱2,200.00</p>
        <span class="inline-block mt-2 px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
            Approved
        </span>
    </div>

    <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="font-semibold text-gray-800 text-lg">Training Expense</h3>
        <p class="text-gray-600 mt-1 text-sm">Amount: ₱3,500.00</p>
        <span class="inline-block mt-2 px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
            Rejected
        </span>
    </div>

    <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="font-semibold text-gray-800 text-lg">Other Claim</h3>
        <p class="text-gray-600 mt-1 text-sm">Amount: ₱800.00</p>
        <span class="inline-block mt-2 px-3 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
            Pending
        </span>
    </div>
</div>


</div>

<!-- Modal -->
<div id="claimModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">New Claim</h2>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-800">&times;</button>
        </div>

        <form action="process_claim.php" method="POST" enctype="multipart/form-data" class="space-y-5">

            <!-- Claim Type -->
            <div>
                <label class="block text-gray-700 mb-2">Claim Type</label>
                <select name="claim_type" class="w-full border rounded-md p-2 focus:ring focus:ring-green-200" required>
                    <option value="Travel">Travel Reimbursement</option>
                    <option value="Medical">Medical Claim</option>
                    <option value="Training">Training Expense</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <!-- Claim Amount -->
            <div>
                <label class="block text-gray-700 mb-2">Amount</label>
                <input type="number" name="amount" step="0.01" class="w-full border rounded-md p-2 focus:ring focus:ring-green-200" required>
            </div>

            <!-- Supporting Documents -->
            <div>
                <label class="block text-gray-700 mb-2">Upload Receipt / Proof</label>
                <input type="file" name="document" class="w-full border rounded-md p-2 focus:ring focus:ring-green-200">
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-gray-700 mb-2">Notes (Optional)</label>
                <textarea name="notes" rows="3" class="w-full border rounded-md p-2 focus:ring focus:ring-green-200" placeholder="Additional details..."></textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">
                    Submit Claim
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById("claimModal").classList.remove("hidden");
    }
    function closeModal() {
        document.getElementById("claimModal").classList.add("hidden");
    }
</script>
';

employeeLayout($dashboardContent);
?>
