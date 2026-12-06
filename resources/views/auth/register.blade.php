<x-layouts.app title="Register">
    <h1>Register</h1>
    <form action="{{ route('register.submit') }}" method="POST">
        @csrf
        <x-form-input name="name" label="Name" autocomplete="name" />
        <x-form-input name="email" label="Email" type="email" autocomplete="email" />
        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" />
        <x-form-input name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
        <button type="submit" class="btn">Register</button>
    </form>
</x-layouts.app>
