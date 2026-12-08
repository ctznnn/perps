
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-light">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center py-4">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-sm-10 col-md-6">

                <form method="POST" action="{{ route('register') }}"
                    class="w-full text-center border border-gray-300/60 rounded-2xl px-8  bg-white shadow-sm">

                    @csrf

                    <h1 class="text-gray-900 text-3xl mt-10 font-medium">
                        Create Account
                    </h1>

                    <p class="text-gray-500 text-sm mt-2">
                        Please fill in your details to register
                    </p>

                    <!-- Error Message -->
                    @if ($errors->any())
                        <div class="alert alert-danger text-start mt-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Success Message -->
                    @if (session('success'))
                        <div class="alert alert-success text-start mt-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Name -->
                    <div class="flex items-center w-full mt-8 bg-white border border-gray-300/80 h-12 rounded-full overflow-hidden pl-6 gap-2">
                        <svg width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="#6B7280" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Full name"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            class="bg-transparent text-gray-500 placeholder-gray-500 outline-none text-sm w-full h-full"
                            required
                        >
                    </div>

                    <!-- Email -->
                    <div class="flex items-center w-full mt-4 bg-white border border-gray-300/80 h-12 rounded-full overflow-hidden pl-6 gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="#6B7280" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email address"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            class="bg-transparent text-gray-500 placeholder-gray-500 outline-none text-sm w-full h-full"
                            required
                        >
                    </div>

                    <!-- Password -->
                    <div class="flex items-center w-full mt-4 bg-white border border-gray-300/80 h-12 rounded-full overflow-hidden pl-6 gap-2">
                        <svg width="16" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="#6B7280" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        </svg>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Password (min. 8 characters)"
                            autocomplete="new-password"
                            minlength="8"
                            class="bg-transparent text-gray-500 placeholder-gray-500 outline-none text-sm w-full h-full"
                            required
                        >
                    </div>

                    <!-- Confirm Password -->
                    <div class="flex items-center w-full mt-4 bg-white border border-gray-300/80 h-12 rounded-full overflow-hidden pl-6 gap-2 mb-4">
                        <svg width="16" height="17" viewBox="0 0 24 24"
                            fill="none" stroke="#6B7280" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                            <path d="m9 15 2 2 4-4"/>
                        </svg>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Confirm password"
                            autocomplete="new-password"
                            class="bg-transparent text-gray-500 placeholder-gray-500 outline-none text-sm w-full h-full"
                            required
                        >
                    </div>

                    <!-- Register Button -->
                    <button
                        type="submit"
                        class="mt-6 w-full h-11 rounded-full text-white bg-indigo-500 hover:opacity-90 transition-opacity border-0"
                    >
                        Create Account
                    </button>

                    <!-- Login Link -->
                    <p class="text-gray-500 text-sm mt-4 mb-10">
                        Already have an account?
                        <a href="{{ route('login') }}"
                            class="text-indigo-500 no-underline hover:underline">
                            Login here
                        </a>
                    </p>

                </form>

            </div>
        </div>
    </div>

</body>
</html>
