<?php
include '../layout/employeeLayout.php';

$dashboardContent = '
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-2">
            <i class="bx bx-user-circle text-indigo-600 text-3xl"></i>
            <h1 class="text-2xl font-semibold text-gray-800">Update Personal Information</h1>
        </div>
    </div>

    <!-- Update Info Form -->
    <div class="bg-white shadow rounded-lg p-6 max-w-4xl mx-auto">
        <form id="updateInfoForm"  method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-4">

            <!-- Full Name -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Full Name</label>
                <input type="text" name="full_name" value="Juan Dela Cruz"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Email</label>
                <input type="email" name="email" value="juan@example.com"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
            </div>

            <!-- Phone Number -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Phone Number</label>
                <input type="text" name="phone" value="+639123456789"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
            </div>

            <!-- Address -->
            <div class="col-span-2">
                <label class="block text-gray-700 font-medium mb-1">Address</label>
                <textarea name="address" rows="3"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">Quezon City, Philippines</textarea>
            </div>

            <!-- Job Title -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Job Title</label>
                <input type="text" name="job_title" value="Software Developer"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
            </div>

            <!-- Department -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Department</label>
                <input type="text" name="department" value="IT Department"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
            </div>

            <!-- Birthday -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Birthday</label>
                <input type="date" name="birthday" value="1995-08-15"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
            </div>

            <!-- Gender -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Gender</label>
                <select name="gender" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>

            <!-- Civil Status -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Civil Status</label>
                <select name="civil_status" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
                    <option>Single</option>
                    <option>Married</option>
                    <option>Divorced</option>
                    <option>Widowed</option>
                </select>
            </div>

            <!-- Emergency Contact -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">Emergency Contact</label>
                <input type="text" name="emergency_contact" value="Maria Dela Cruz - +639123456780"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
            </div>

            <!-- Profile Picture -->
            <div class="col-span-2">
                <label class="block text-gray-700 font-medium mb-1">Profile Picture</label>
                <input type="file" name="profile_picture"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">
            </div>

            <!-- Submit -->
            <div class="col-span-2 flex justify-end">
                <button
                    class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                    Update Information
                </button>
            </div>
        </form>
    </div>

</div>
';

employeeLayout($dashboardContent);
?>
