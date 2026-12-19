<x-layouts.app title="Register" :centered="true">
    <section class="mx-auto my-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="mb-5 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Register</h1>
        <form class="space-y-4" action="{{ route('register.submit') }}" method="POST">
            @csrf
            <x-form-input name="name" label="Name" autocomplete="name" />
            <x-form-input name="email" label="Email" type="email" autocomplete="email" />
            <x-form-input name="password" label="Password" type="password" autocomplete="new-password" />
            <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button type="submit" class="inline-flex min-h-10 cursor-pointer items-center justify-center rounded-md bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">Register</button>
            </div>
        </form>
        <p class="mt-5 text-sm text-gray-600">Already have an account? <a class="rounded-sm font-medium text-blue-700 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700" href="{{ route('login') }}">Login</a></p>
    </section>
</x-layouts.app>
