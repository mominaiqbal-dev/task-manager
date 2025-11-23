<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Custom hover animations */
        .hover-lift:hover {
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
        
        .hover-glow:hover {
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4);
            transition: all 0.3s ease;
        }
        
        .input-focus:focus {
            transform: scale(1.02);
            transition: all 0.2s ease;
        }
        
        .link-underline {
            position: relative;
        }
        
        .link-underline::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: #3b82f6;
            transition: width 0.3s ease;
        }
        
        .link-underline:hover::after {
            width: 100%;
        }
        
        /* Smooth transitions for all interactive elements */
        button, input, a {
            transition: all 0.3s ease;
        }
        
        /* Image animations */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite alternate;
        }
        
        @keyframes pulse-glow {
            from { filter: drop-shadow(0 0 5px rgba(59, 130, 246, 0.5)); }
            to { filter: drop-shadow(0 0 15px rgba(59, 130, 246, 0.8)); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <!-- Left Column - Illustration -->
        <div class="hidden lg:flex flex-col items-center justify-center space-y-8">
            <!-- Main Illustration -->
            <div class="relative">
                <div class="floating pulse-glow">
                    <img 
                        src="https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                        alt="Task Management Illustration" 
                        class="w-full max-w-md rounded-2xl shadow-2xl border-8 border-white transform hover:scale-105 transition-transform duration-500"
                    >
                </div>
                
                <!-- Floating elements around the main image -->
                <div class="absolute -top-4 -left-4 bg-yellow-400 rounded-full p-3 shadow-lg floating" style="animation-delay: 0.5s;">
                    <i class="fas fa-check-circle text-white text-xl"></i>
                </div>
                
                <div class="absolute -bottom-4 -right-4 bg-green-500 rounded-full p-3 shadow-lg floating" style="animation-delay: 1s;">
                    <i class="fas fa-tasks text-white text-xl"></i>
                </div>
                
                <div class="absolute top-1/2 -left-6 bg-purple-500 rounded-full p-2 shadow-lg floating" style="animation-delay: 1.5s;">
                    <i class="fas fa-calendar-alt text-white text-lg"></i>
                </div>
            </div>

            <!-- Feature List -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg border border-white/20 max-w-md">
                <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">Manage Your Tasks Efficiently</h3>
                <div class="space-y-3">
                    <div class="flex items-center space-x-3 hover:translate-x-2 transition-transform duration-300">
                        <div class="bg-blue-100 rounded-full p-2">
                            <i class="fas fa-rocket text-blue-600"></i>
                        </div>
                        <span class="text-gray-700">Organize tasks by priority</span>
                    </div>
                    <div class="flex items-center space-x-3 hover:translate-x-2 transition-transform duration-300" style="transition-delay: 0.1s;">
                        <div class="bg-green-100 rounded-full p-2">
                            <i class="fas fa-chart-line text-green-600"></i>
                        </div>
                        <span class="text-gray-700">Track your progress</span>
                    </div>
                    <div class="flex items-center space-x-3 hover:translate-x-2 transition-transform duration-300" style="transition-delay: 0.2s;">
                        <div class="bg-purple-100 rounded-full p-2">
                            <i class="fas fa-bell text-purple-600"></i>
                        </div>
                        <span class="text-gray-700">Never miss deadlines</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Login Form -->
        <div class="flex flex-col items-center justify-center">
            <div class="max-w-md w-full space-y-8 hover-lift">
                <div class="text-center transform hover:scale-105 transition-transform duration-300">
                    <!-- Mobile Image (hidden on desktop) -->
                    <div class="lg:hidden mb-6">
                        <img 
                            src="https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                            alt="Task Management" 
                            class="w-32 h-32 rounded-full mx-auto border-4 border-white shadow-lg"
                        >
                    </div>
                    
                    <div class="bg-white rounded-full p-4 shadow-lg inline-block mb-4 hover:rotate-12 transition-transform duration-500">
                        <i class="fas fa-tasks text-3xl text-blue-600"></i>
                    </div>
                    <h2 class="text-4xl font-bold text-gray-800 mb-2">
                        Welcome Back
                    </h2>
                    <p class="text-gray-600 text-lg">
                        Sign in to continue managing your tasks
                    </p>
                </div>
                
                <form class="mt-8 space-y-6 bg-white p-8 rounded-2xl shadow-xl hover-glow border border-blue-100" action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    @if($errors->any())
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg transform hover:scale-[1.02] transition-transform duration-200">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                                <div>
                                    <p class="text-red-800 font-medium">Login failed</p>
                                    <ul class="list-disc list-inside text-red-700 text-sm mt-1">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="space-y-4">
                        <div class="transform hover:scale-[1.01] transition-transform duration-200">
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input id="email" name="email" type="email" required 
                                       class="input-focus pl-10 block w-full border border-gray-300 rounded-xl shadow-sm py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white"
                                       placeholder="Enter your email"
                                       value="{{ old('email') }}">
                            </div>
                        </div>

                        <div class="transform hover:scale-[1.01] transition-transform duration-200">
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input id="password" name="password" type="password" required 
                                       class="input-focus pl-10 block w-full border border-gray-300 rounded-xl shadow-sm py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 hover:bg-white"
                                       placeholder="Enter your password">
                                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center hover:scale-110 transition-transform duration-200">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded hover:scale-110 transition-transform duration-200">
                            <label for="remember_me" class="ml-2 block text-sm text-gray-700 hover:text-gray-900 cursor-pointer">
                                Remember me
                            </label>
                        </div>
                        <a href="#" class="text-sm text-blue-600 hover:text-blue-700 link-underline font-medium">
                            Forgot password?
                        </a>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                                class="group relative w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-lg text-lg font-semibold text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300 transform hover:scale-[1.02] hover:shadow-2xl transition-all duration-300">
                            <i class="fas fa-sign-in-alt mr-3 group-hover:rotate-90 transition-transform duration-300"></i>
                            Sign In
                            <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform duration-300"></i>
                        </button>
                    </div>

                    <div class="text-center pt-6">
                        <p class="text-gray-600 text-sm">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="link-underline font-semibold text-blue-600 hover:text-blue-700 ml-1">
                                Create one here
                            </a>
                        </p>
                    </div>
                </form>

                <!-- Additional decorative elements -->
                <div class="text-center">
                    <div class="flex justify-center space-x-4 opacity-50">
                        <div class="w-3 h-3 bg-blue-400 rounded-full animate-pulse"></div>
                        <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                        <div class="w-3 h-3 bg-blue-600 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactive JavaScript for enhanced hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input');
            const passwordInput = document.getElementById('password');
            const eyeButton = document.querySelector('button[type="button"]');
            
            // Toggle password visibility
            if (eyeButton && passwordInput) {
                eyeButton.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    const icon = this.querySelector('i');
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });
            }
            
            inputs.forEach(input => {
                // Add focus/blur effects
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('scale-105');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('scale-105');
                });
                
                // Add typing effect
                input.addEventListener('input', function() {
                    if (this.value.length > 0) {
                        this.classList.add('bg-blue-50');
                    } else {
                        this.classList.remove('bg-blue-50');
                    }
                });
            });
            
            // Add button press effect
            const submitButton = document.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.addEventListener('mousedown', function() {
                    this.classList.add('scale-95');
                });
                
                submitButton.addEventListener('mouseup', function() {
                    this.classList.remove('scale-95');
                });
                
                submitButton.addEventListener('mouseleave', function() {
                    this.classList.remove('scale-95');
                });
            }
            
            // Add image hover effects
            const mainImage = document.querySelector('img[alt="Task Management Illustration"]');
            if (mainImage) {
                mainImage.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05) rotate(1deg)';
                });
                
                mainImage.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1) rotate(0deg)';
                });
            }
        });
    </script>
</body>
</html>