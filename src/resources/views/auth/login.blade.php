<form method="POST" action="{{ route('login.submit') }}">
    @csrf

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}" required>
    @error('email')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <label>Password</label>
    <input type="password" name="password" required>
    @error('password')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <button type="submit">Login</button>
</form>
