@include('navbar')
<br><br>
<form action="invite/store" method="post">
    @csrf
    <label for="company_name">Company name :</label>

    @if(empty($companyName))
        <input type="text" name="company_name" id="company_name">
    @else
        <input type="text" name="company_name" id="company_name" value="{{ $companyName }}" readonly>
    @endif

    <br><br>
        <label for="email">Enter email : </label>
        <input type="text" name="email" id="email">
    <br><br>
        <label for="email">Enter Password : </label>
        <input type="password" name="password" id="password">
    <br><br>
    <label for="">Select roles : </label>
    @if(auth()->user()->roles == 'super_admin')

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
    <br><br>
    <button type="submit">Send invitation</button>
</form>

@if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
@endif
