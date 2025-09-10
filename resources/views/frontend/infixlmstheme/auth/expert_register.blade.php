<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Expert Registration - Sarvakshetra</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Tagify CSS -->
  <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    
    body {
      font-family: 'Poppins', sans-serif;
    }
    
    .form-container {
      background: linear-gradient(to right, #ffffff 55%, #f8fafc 45%);
    }
    
    @media (max-width: 1023px) {
      .form-container {
        background: #ffffff;
      }
    }
  </style>
</head>
<body class="bg-gray-100">

  <div class="max-w-7xl mx-auto p-4 lg:p-8">
    <h1 class="text-3xl font-bold text-center mb-6 text-indigo-600">Expert Registration</h1>

    <div class="form-container rounded-2xl shadow-lg overflow-hidden">
      <div class="flex flex-col lg:flex-row">
        <!-- Form Section -->
        <div class="w-full lg:w-6/12 p-6">
          <form action="#" method="POST" enctype="multipart/form-data" class="space-y-6" autocomplete="off">

            <!-- Personal Info -->
            <div>
              <h2 class="text-xl font-semibold text-gray-700 mb-4">Personal Details</h2>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="name" placeholder="Full Name" class="p-3 border rounded-lg w-full">
                <input type="email" name="email" placeholder="Email" class="p-3 border rounded-lg w-full">
                <input type="tel" name="phone" placeholder="Enter 10-digit phone number"
                       class="p-3 border rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-blue-400"
                       maxlength="10" pattern="[0-9]{10}"
                       oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);" required>
                <input type="password" name="password" placeholder="Password" class="p-3 border rounded-lg w-full">
                <input type="password" name="password_confirmation" placeholder="Confirm Password" class="p-3 border rounded-lg w-full">
                <input type="file" name="profile_photo" class="p-3 border rounded-lg w-full">
              </div>
            </div>

            <!-- Professional Info -->
            <div>
              <h2 class="text-xl font-semibold text-gray-700 mb-4">Professional Information</h2>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="text" name="expertise" placeholder="Expertise Area (e.g. Data Science)" class="p-3 border rounded-lg w-full">
                
                <!-- ✅ Skills with Tagify -->
                <input id="skills" type="text" name="skills" placeholder="Key Skills (press Enter or comma)" class="p-3 border rounded-lg w-full">
                
                <input type="number" name="experience" placeholder="Experience (in years)" class="p-3 border rounded-lg w-full">
                <input type="text" name="designation" placeholder="Current Role / Designation" class="p-3 border rounded-lg w-full">
                <input type="text" name="organization" placeholder="Current Organization" class="p-3 border rounded-lg w-full">
                <input type="text" name="qualification" placeholder="Highest Qualification" class="p-3 border rounded-lg w-full">
              </div>
            </div>

            <!-- Availability -->
            <div>
              <h2 class="text-xl font-semibold text-gray-700 mb-4">Availability & Services</h2>
              <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-gray-700">
                <label><input type="checkbox" name="services[]" value="webinars" class="mr-2">Webinars</label>
                <label><input type="checkbox" name="services[]" value="mentorship" class="mr-2">1-on-1 Mentorship</label>
                <label><input type="checkbox" name="services[]" value="live_projects" class="mr-2">Live Projects</label>
                <label><input type="checkbox" name="services[]" value="courses" class="mr-2">Courses</label>
                <label><input type="checkbox" name="services[]" value="evaluation" class="mr-2">Task/Contest Evaluation</label>
              </div>
              <input type="text" name="availability" placeholder="Preferred Availability (Days/Time)" class="mt-3 p-3 border rounded-lg w-full">
            </div>

            <!-- Portfolio Links -->
            <div>
              <h2 class="text-xl font-semibold text-gray-700 mb-4">Portfolio & Links</h2>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="url" name="linkedin" placeholder="LinkedIn Profile" class="p-3 border rounded-lg w-full">
                <input type="url" name="website" placeholder="Website / Portfolio" class="p-3 border rounded-lg w-full">
                <input type="url" name="github" placeholder="GitHub / Research Profile" class="p-3 border rounded-lg w-full">
              </div>
            </div>

            <!-- Documents -->
            <div>
              <h2 class="text-xl font-semibold text-gray-700 mb-4">Documents</h2>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input type="file" name="resume" class="p-3 border rounded-lg w-full">
                <input type="file" name="id_proof" class="p-3 border rounded-lg w-full">
              </div>
            </div>

            <!-- Submit -->
            <div class="text-center">
              <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">Register as Expert</button>
            </div>
          </form>
        </div>
        
        <!-- Image Section -->
        <div class="hidden lg:block w-6/12 bg-indigo-50 p-12 flex flex-col justify-center">
          <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-indigo-800 mb-2">Join Our Community of Experts</h2>
            <p class="text-indigo-600">Share your knowledge, mentor aspiring professionals, and grow your network</p>
          </div>
          
          <div class="relative">
            <div class="absolute -top-6 -left-6 w-24 h-24 bg-yellow-400 rounded-full opacity-20"></div>
            <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-indigo-400 rounded-full opacity-20"></div>
            
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-64 text-indigo-300">
              <path fill="currentColor" d="M12 12q-1.65 0-2.825-1.175T8 8t1.175-2.825T12 4t2.825 1.175T16 8t-1.175 2.825T12 12m-8 8v-2.8q0-.85.438-1.563T5.6 14.55q1.55-.775 3.15-1.163T12 13t3.25.388t3.15 1.162q.725.375 1.163 1.088T20 17.2V20z"/>
            </svg>
            
            <div class="mt-8 text-center">
              <div class="flex justify-center space-x-3 mb-4">
                <div class="w-3 h-3 bg-indigo-400 rounded-full"></div>
                <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                <div class="w-3 h-3 bg-indigo-600 rounded-full"></div>
              </div>
              <p class="text-gray-600 italic">"Teaching is the highest form of understanding." - Aristotle</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tagify JS -->
  <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
  <script>
    // Initialize Tagify on the skills input
    var input = document.querySelector('#skills');
    new Tagify(input, {
      delimiters: ",| ",   // comma or space creates new tag
      maxTags: 15,         // maximum number of skills allowed
      dropdown: {
        enabled: 0         // disable suggestion dropdown
      }
    });
  </script>

</body>
</html>