<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 flex items-center gap-2">
            <i class="bx bx-list-check text-indigo-600 text-3xl"></i>
            Claim Status
        </h1>
        <a href="submit_claims.php" class="text-sm text-indigo-600 hover:underline">
            ← Back to Claims
        </a>
    </div>

    <!-- Claim Status Table -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-lg font-medium text-gray-700 mb-4">Your Submitted Claims</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="px-4 py-2">Claim ID</th>
                        <th class="px-4 py-2">Date Submitted</th>
                        <th class="px-4 py-2">Amount</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b">
                        <td class="px-4 py-2">C-2025-001</td>
                        <td class="px-4 py-2">2025-08-30</td>
                        <td class="px-4 py-2">₱2,500.00</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                Pending
                            </span>
                        </td>
                        <td class="px-4 py-2">Waiting for approval</td>
                    </tr>
                    <tr class="border-b">
                        <td class="px-4 py-2">C-2025-002</td>
                        <td class="px-4 py-2">2025-08-28</td>
                        <td class="px-4 py-2">₱1,200.00</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                Approved
                            </span>
                        </td>
                        <td class="px-4 py-2">Reimbursement scheduled</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2">C-2025-003</td>
                        <td class="px-4 py-2">2025-08-25</td>
                        <td class="px-4 py-2">₱3,000.00</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                Denied
                            </span>
                        </td>
                        <td class="px-4 py-2">Incomplete receipt</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
';
employeeLayout($dashboardContent);
?>