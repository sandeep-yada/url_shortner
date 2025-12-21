<h1>Url list</h1>
<br><br>

<table cellpadding="5" cellspacing="0">
    <tr>
        <th>Company Name</th>
        <th>Email</th>
        <th>Long URL</th>
        <th>Short URL</th>
    </tr>

    @foreach ($urlData as $user)
        @foreach ($user['urls'] as $userUrl)
            <tr>
                <td>{{ $user['company']['company_name'] }}</td>
                <td>{{ $user['email'] }}</td>
                <td>{{ $userUrl['long_url'] }}</td>
                <td>
                    <a href="{{ url($userUrl['short_url']) }}" target="_blank">
                        {{ url($userUrl['short_url']) }}
                    </a>
                </td>
            </tr>
        @endforeach
    @endforeach
</table>
