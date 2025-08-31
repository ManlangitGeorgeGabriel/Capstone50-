<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Parental Consent Form - Anyclub Tennis Club</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  />
  <style>
    @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap");

    body {
      height: 100%;
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: url("../photos/r66147_1296x729_16-9.jpg") no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-container {
      background: rgba(0, 0, 0, 0.15);
      border-radius: 15px;
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
      width: 350px;
      padding: 40px 30px;
      color: #fff;
    }

    .tennis-ball {
      animation: bounce 2s infinite;
    }

    @keyframes bounce {
      0%,
      20%,
      50%,
      80%,
      100% {
        transform: translateY(0);
      }
      40% {
        transform: translateY(-30px);
      }
      60% {
        transform: translateY(-15px);
      }
    }

    .input-focus:focus {
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
    }

    .success-animation {
      animation: successPulse 2s ease-in-out;
    }

    @keyframes successPulse {
      0% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.05);
      }
      100% {
        transform: scale(1);
      }
    }
  </style>
</head>
<body class="flex items-center justify-center p-4 py-8">
  <div
    class="form-container max-w-4xl w-full mx-auto p-8 rounded-2xl shadow-2xl"
  >
    <!-- Header Section -->
    <div class="text-center mb-8">
      <div class="flex items-center justify-center mb-4">
        <div
          class="tennis-ball w-16 h-16 bg-yellow-400 rounded-full shadow-lg flex items-center justify-center mr-4"
        >
          <div class="w-2 h-2 bg-white rounded-full opacity-80"></div>
        </div>
        <h1 class="text-4xl font-bold text-#fff-800">Sports Club</h1>
      </div>
      <h2 class="text-2xl font-semibold text-blue-600 mb-2">
        Form 3 - Parental Consent Form
      </h2>
      <p class="text-#fff-600">
        Ensuring the safety and well-being of our young athletes
      </p>
    </div>

    <!-- Progress Indicator -->
    <div class="mb-8">
      <div class="flex items-center justify-between mb-2">
        <span class="text-sm font-medium text-#fff-600">Progress</span>
        <span class="text-sm text-#fff-600" id="progressText">0%</span>
      </div>
      <div class="w-full bg-gray-200 rounded-full h-2">
        <div
          class="bg-blue-600 h-2 rounded-full transition-all duration-300"
          id="progressBar"
          style="width: 0%"
        ></div>
      </div>
    </div>

    <form id="consentForm" class="space-y-6" novalidate>
      <!-- Consent Statement -->
      <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
        <p class="text-gray-700 mb-4">
          I confirm that I
          <input
            type="text"
            name="parent_name"
            placeholder="Parent/Legal Guardian Name"
            class="input-focus border-b-2 border-blue-300 bg-transparent px-2 py-1 text-blue-700 font-medium focus:outline-none focus:border-blue-500"
            required
          />
          am the parent/legal guardian of
          <input
            type="text"
            name="child_name"
            placeholder="Child's Name"
            class="input-focus border-b-2 border-blue-300 bg-transparent px-2 py-1 text-blue-700 font-medium focus:outline-none focus:border-blue-500"
            required
          />.
        </p>

        <div class="space-y-3 text-gray-700">
          <p class="flex items-start">
            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
            I hereby consent to the above child participating in the tennis
            activities of Anyclub Tennis Club in line with the Code of Ethics &
            Good Practice for Children’s Sport.
          </p>
          <p class="flex items-start">
            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
            I confirm that I have read Appendix 11 of the club’s Child Protection
            Policy and undertake to abide by the obligations it imposes on me.
          </p>
          <p class="flex items-start">
            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
            I acknowledge that the club is not responsible for providing adult
            supervision for my child except as set out in Appendix 11 of the
            club’s Child Protection Policy.
          </p>
        </div>
      </div>

      <!-- Signature Section -->
      <div class="grid md:grid-cols-2 gap-6">
        <div>
          <label
            class="block text-sm font-medium text-#fff-700 mb-2"
            for="parent_name2"
            ><i class="fas fa-signature text-blue-500 mr-2"></i> Parent/Guardian
            Name (please print)</label
          >
          <input
            type="text"
            id="parent_name2"
            name="parent_name2"
            required
            class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
          />
        </div>

        <div>
          <label
            class="block text-sm font-medium text-#fff-700 mb-2"
            for="signature"
            ><i class="fas fa-signature text-blue-500 mr-2"></i> Signature
            (Type Full Name)</label
          >
          <input
            type="text"
            id="signature"
            name="signature"
            required
            class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
          />
        </div>
      </div>

      <!-- Contact Details Section -->
      <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
        <h3
          class="text-xl font-semibold text-gray-800 mb-4 flex items-center"
          ><i class="fas fa-address-card text-blue-500 mr-3"></i> Contact
          Details</h3
        >

        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label
              class="block text-sm font-medium text-gray-700 mb-2"
              for="child_name2"
              ><i class="fas fa-child text-blue-500 mr-2"></i> Name of Child</label
            >
            <input
              type="text"
              id="child_name2"
              name="child_name2"
              required
              class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
            />
          </div>

          <div>
            <label
              class="block text-sm font-medium text-gray-700 mb-2"
              for="parent_phone"
              ><i class="fas fa-phone text-blue-500 mr-2"></i> Parent's Mobile
              Phone No.</label
            >
            <input
              type="tel"
              id="parent_phone"
              name="parent_phone"
              required
              class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
            />
          </div>
        </div>

        <div class="mt-4">
          <label
            class="block text-sm font-medium text-gray-700 mb-2"
            for="address"
            ><i class="fas fa-home text-blue-500 mr-2"></i> Address</label
          >
          <textarea
            id="address"
            name="address"
            rows="3"
            class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
          ></textarea>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mt-4">
          <div>
            <label
              class="block text-sm font-medium text-gray-700 mb-2"
              for="emergency1"
              ><i class="fas fa-phone-alt text-blue-500 mr-2"></i> Emergency
              Contact No. (1)</label
            >
            <input
              type="tel"
              id="emergency1"
              name="emergency1"
              class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
            />
          </div>

          <div>
            <label
              class="block text-sm font-medium text-gray-700 mb-2"
              for="emergency2"
              ><i class="fas fa-phone-alt text-blue-500 mr-2"></i> Emergency
              Contact No. (2)</label
            >
            <input
              type="tel"
              id="emergency2"
              name="emergency2"
              class="input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
            />
          </div>
        </div>
      </div>

      <!-- Submit Button -->
      <div class="text-center">
        <button
          type="button"
          id="submitBtn"
          class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center mx-auto"
        >
          <i class="fas fa-paper-plane mr-3"></i> Submit Consent Form
        </button>
      </div>
    </form>

    <!-- Success Modal -->
    <div
      id="successModal"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50"
    >
      <div
        class="bg-white p-8 rounded-2xl shadow-2xl text-center max-w-md mx-4 success-animation"
      >
        <div
          class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4"
        >
          <i class="fas fa-check-circle text-green-500 text-3xl"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Success!</h3>
        <p class="text-gray-600 mb-6">
          Your consent form has been submitted successfully. An email
          notification has been sent to the administrators.
        </p>
        <button
          onclick="continueToSignUp()"
          class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg"
        >
          Continue
        </button>
      </div>
    </div>
  </div>

  <script>
    // Update progress bar based on form completion
    function updateProgress() {
  const inputs = document.querySelectorAll("input[required], textarea[required]");
  const filledInputs = Array.from(inputs).filter(
    (input) => input.value.trim() !== ""
  );
  const progress = (filledInputs.length / inputs.length) * 100;

  const progressBar = document.getElementById("progressBar");
  const progressText = document.getElementById("progressText");

  // update width + text
  progressBar.style.width = progress + "%";
  progressText.textContent = Math.round(progress) + "%";

  // reset classes (remove old bg color)
  progressBar.className = "h-2 rounded-full transition-all duration-300";

  // change color depending on progress
  if (progress < 25) {
    progressBar.classList.add("bg-blue-600");
  } else if (progress < 50) {
    progressBar.classList.add("bg-sky-500");
  } else if (progress < 75) {
    progressBar.classList.add("bg-lime-500");
  } else {
    progressBar.classList.add("bg-green-600");
  }
}


    document.querySelectorAll("input, textarea").forEach((input) => {
      input.addEventListener("input", updateProgress);
    });

    document.getElementById("submitBtn").addEventListener("click", async () => {
      const form = document.getElementById("consentForm");

      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      const submitBtn = document.getElementById("submitBtn");
      const originalText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Submitting...';
      submitBtn.disabled = true;

      const formData = new FormData(form);
      const data = {};
      formData.forEach((value, key) => (data[key] = value));

      try {
        const response = await fetch("../choose/admin/admin.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(data),
        });

        const result = await response.json();

        if (result.success) {
          document.getElementById("successModal").classList.remove("hidden");
          form.reset();
          updateProgress();
        } else {
          alert("Error submitting form: " + (result.message || "Unknown error"));
        }
      } catch (error) {
        alert("Network error: " + error.message);
      } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
      }
    });

    function continueToSignUp() {
      window.location.href = "../Sign_Up/Sign_Up.php";
    }

    // Initialize progress on page load
    updateProgress();
  </script>
</body>
</html>