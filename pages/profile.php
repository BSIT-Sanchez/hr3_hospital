<?php
include '../layout/employeeLayout.php';

// Dummy employee data (replace with database fetch in real app)
$employee = [
    "name" => "John Doe",
    "email" => "john.doe@example.com",
    "position" => "Communicating Person",
    "department" => "HR3",
    "phone" => "+63 912 345 6789"
];

$profileContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2">
            <i class="bx bx-user text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">My Profile</h1>
        </div>
        <button onclick="openEditModal()" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">
            <i class="bx bx-edit mr-1"></i> Edit Profile
        </button>
    </div>

    <!-- Profile Details -->
    <div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <h3 class="text-sm font-semibold text-gray-500">Full Name</h3>
                <p class="text-gray-800">' . htmlspecialchars($employee["name"]) . '</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500">Email</h3>
                <p class="text-gray-800">' . htmlspecialchars($employee["email"]) . '</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500">Position</h3>
                <p class="text-gray-800">' . htmlspecialchars($employee["position"]) . '</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500">Department</h3>
                <p class="text-gray-800">' . htmlspecialchars($employee["department"]) . '</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500">Phone</h3>
                <p class="text-gray-800">' . htmlspecialchars($employee["phone"]) . '</p>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div id="editProfileModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <h2 class="text-xl font-semibold mb-4">Edit Profile</h2>
        <form id="editProfileForm">
            <label class="block mb-2 text-sm font-medium">Full Name</label>
            <input type="text" name="name" value="' . htmlspecialchars($employee["name"]) . '" class="w-full border rounded p-2 mb-3">

            <label class="block mb-2 text-sm font-medium">Email</label>
            <input type="email" name="email" value="' . htmlspecialchars($employee["email"]) . '" class="w-full border rounded p-2 mb-3">

            <label class="block mb-2 text-sm font-medium">Phone</label>
            <input type="text" name="phone" value="' . htmlspecialchars($employee["phone"]) . '" class="w-full border rounded p-2 mb-3">

            <div class="flex justify-end gap-3 mt-4">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Save Changes</button>
            </div>
        </form>
        <button onclick="closeEditModal()" class="absolute top-3 right-3 text-gray-600">
            <i class="bx bx-x text-2xl"></i>
        </button>
    </div>
</div>

<script>
// Open and close modal
function openEditModal() {
    document.getElementById("editProfileModal").classList.remove("hidden");
}
function closeEditModal() {
    document.getElementById("editProfileModal").classList.add("hidden");
}

// Handle profile form submission (example: JS alert)
document.getElementById("editProfileForm").addEventListener("submit", function(e){
    e.preventDefault();
    alert("Profile updated successfully!");
    closeEditModal();
});
</script>
';

employeeLayout($profileContent);
?>
