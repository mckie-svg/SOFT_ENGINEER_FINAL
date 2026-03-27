<body class="bg-gray-100 flex items-center justify-center min-h-screen px-4">

    <div class="bg-white p-8 sm:p-12 rounded-xl shadow-2xl max-w-lg w-full text-center animate-fade-in-scale">
        <div class="mx-auto flex items-center justify-center h-20 w-20 sm:h-24 sm:w-24 rounded-full bg-green-100 mb-6">
            <svg class="h-12 w-12 sm:h-16 sm:w-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-4">Created Successful!</h1>
        
        <p class="text-gray-600 text-lg mb-6">
           Thank you! Your account has been successfully created. You can now log in and start using our services.
        </p>

        <div class="bg-gray-50 p-4 rounded-md mb-8">
            <p class="text-gray-700">
                You will be automatically redirected in to LogIn Form in 
                <span id="countdown-timer" class="font-semibold text-red-600">5</span> seconds.
            </p>
        </div>

        <a href="#" id="manual-redirect-link" class="text-red-600 hover:text-red-700 font-medium transition-colors duration-200 underline">
            Go to LogIn
        </a>
    </div>

    <script>
        const redirectUrl = "/"; // Replace with your actual redirect URL or Blade route
        const manualRedirectLink = document.getElementById('manual-redirect-link');
        const countdownElement = document.getElementById('countdown-timer');
        let countdown = 10;

        // Set the href for the manual redirect link
        manualRedirectLink.href = redirectUrl;

        const timerId = setInterval(() => {
            countdown--;
            countdownElement.textContent = countdown;

            if (countdown <= 0) {
                clearInterval(timerId);
                window.location.href = redirectUrl;
            }
        }, 1000);
    </script>