@include('navbar')
<form action="/create/url" method="post">
    @csrf
    <label for="long_url">Enter Long Url</label>
    <input type="text" name="long_url" id="long_url">
    <button type="submit">Generate</button>
</form>

@if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
@endif