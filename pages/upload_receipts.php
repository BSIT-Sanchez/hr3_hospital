<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800 flex items-center gap-2">
            <i class="bx bx-upload text-indigo-600 text-3xl"></i>
            Upload Receipts
        </h1>
        <a href="submit_claims.php" class="text-sm text-indigo-600 hover:underline">
            ← Back to Claims
        </a>
    </div>

    <!-- Upload Section -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h2 class="text-lg font-medium text-gray-700 mb-4">Attach Receipts for Your Claims</h2>
        
        <!-- Drag & Drop Area -->
        <div id="dropzone" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-indigo-500 transition">
            <p class="text-gray-600">Drag & drop files here, or click to browse</p>
            <input id="receiptInput" type="file" multiple class="hidden" accept="image/*,.pdf">
        </div>

        <!-- Uploaded Files Preview -->
        <div id="previewContainer" class="mt-4 grid md:grid-cols-3 gap-4"></div>

        <!-- Submit Button -->
        <button class="mt-4 px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            Upload Receipts
        </button>
    </div>
</div>

<script>
const dropzone = document.getElementById("dropzone");
const receiptInput = document.getElementById("receiptInput");
const previewContainer = document.getElementById("previewContainer");

dropzone.addEventListener("click", () => receiptInput.click());

receiptInput.addEventListener("change", () => {
    previewContainer.innerHTML = "";
    for (const file of receiptInput.files) {
        const fileURL = URL.createObjectURL(file);
        const filePreview = `
            <div class="border p-3 rounded-lg shadow-sm bg-gray-50">
                <img src="${fileURL}" alt="Receipt" class="w-full h-32 object-cover rounded-md mb-2">
                <p class="text-sm text-gray-600 truncate">${file.name}</p>
            </div>`;
        previewContainer.innerHTML += filePreview;
    }
});
</script>
';
employeeLayout($dashboardContent);
?>