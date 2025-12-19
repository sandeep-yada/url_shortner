<form action="{{route('invite')}}" method="post">
    <label for="name">Company name</label>
    <input type="text" name="name" id="name">
    <br>
    <label for="email">Enter email</label>
    <input type="text" name="email" id="email">
    <br>
    @if(auth()->user()->roles == 'supar_admin')

        <select name="roles" id="roles" >
            <option value="admin" selected>Admin</option>
        </select>

    @else
        <select name="roles" id="roles" >
            <option value="">Select a Role</option>
            <option value="admin">Admin</option>
            <option value="member">Member</option>
        </select>
    @endif

    <button type="submit">Send invitation</button>
</form>
