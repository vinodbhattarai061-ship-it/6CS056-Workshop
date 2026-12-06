<x-layouts.app title="Register">
    <h1>Register</h1>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <x-form-input name="name" label="Name" required autofocus />

        <x-form-input name="email" label="Email" type="email" required />

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn">Register</button>
    </form>

    <p class="auth-switch">
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </p>
</x-layouts.app>
