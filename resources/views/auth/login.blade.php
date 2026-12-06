<x-layouts.app title="Login">
    <h1>Login</h1>
    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <x-form-input name="email" label="Email" type="email" autocomplete="email" />
        <x-form-input name="password" label="Password" type="password" autocomplete="current-password" />
        <button type="submit" class="btn">Login</button>
    </form>
</x-layouts.app>
