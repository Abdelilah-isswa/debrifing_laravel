<form action="{{ route('register') }}" method="POST">
    @csrf
    <input type="text" name="firstname" placeholder="First Name" required>
    <input type="text" name="lastname" placeholder="Last Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
    
    <select name="role">
        <option value="Apprenant">Apprenant</option>
        <option value="Formateur">Formateur</option>
        <option value="Admin">Admin</option>
    </select>

    <button type="submit">Register</button>
</form>
