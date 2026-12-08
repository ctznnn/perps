
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-light">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-sm-10 col-md-6">

                <form method="POST" action="{{ route('login') }}"
                    class="w-full text-center border border-gray-300/60 rounded-2xl px-8 bg-white shadow-sm">

                    @csrf

                    <h1 class="text-gray-900 text-3xl mt-10 font-medium">
                        Login
                    </h1>

                    <p class="text-gray-500 text-sm mt-2">
                        Please sign in to continue
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger text-start mt-4">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success text-start mt-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Email -->
                    <div class="flex items-center w-full mt-10 bg-white border border-gray-300/80 h-12 rounded-full overflow-hidden pl-6 gap-2">
                        <svg width="16" height="11" viewBox="0 0 16 11"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 1L8 6L15 1M1 1V10H15V1"
                                stroke="#6B7280" stroke-width="1.2"
                                fill="none"/>
                        </svg>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email id"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            class="bg-transparent text-gray-500 placeholder-gray-500 outline-none text-sm w-full h-full"
                            required
                        >
                    </div>

                    <!-- Password -->
                    <div class="flex items-center mt-4 w-full bg-white border border-gray-300/80 h-12 rounded-full overflow-hidden pl-6 gap-2">
                        <svg width="13" height="17" viewBox="0 0 13 17"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13 8.5c0-.938-.729-1.7-1.625-1.7h-.812V4.25C10.563 1.907 8.74 0 6.5 0S2.438 1.907 2.438 4.25V6.8h-.813C.729 6.8 0 7.562 0 8.5v6.8c0 .938.729 1.7 1.625 1.7h9.75c.896 0 1.625-.762 1.625-1.7zM4.063 4.25c0-1.406 1.093-2.55 2.437-2.55s2.438 1.144 2.438 2.55V6.8H4.061z"
                                fill="#6B7280"/>
                        </svg>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Password"
                            autocomplete="current-password"
                            class="bg-transparent text-gray-500 placeholder-gray-500 outline-none text-sm w-full h-full"
                            required
                        >
                    </div>

                    <!-- Forgot Password -->

                    <!-- Login Button -->
                    <button type="submit"
                        class="mt-2 w-full h-11 rounded-full text-white bg-indigo-500 hover:opacity-90 transition-opacity border-0">
                        Login
                    </button>

                    <!-- Register -->
                    <p class="text-gray-500 text-sm mt-3 mb-11">
                        Don’t have an account?
                        <a href="{{ route('register') }}"
                            class="text-indigo-500 no-underline">
                            Sign up
                        </a>
                    </p>

                </form>

            </div>
        </div>
    </div>

</body>
</html>
