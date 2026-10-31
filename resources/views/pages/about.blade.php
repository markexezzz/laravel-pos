@extends('layouts.app')

@section('content')
<div class="card">
    <h1>About</h1>
    <p>This application demonstrates the MVC pattern in Laravel:</p>
    <ul>
        <li><strong>Route</strong> (<code>routes/web.php</code>) decides which controller method runs.</li>
        <li><strong>Controller</strong> (<code>app/Http/Controllers</code>) prepares the data.</li>
        <li><strong>View</strong> (Blade templates in <code>resources/views</code>) renders the HTML response.</li>
    </ul>
    <p>The Customer and User Accounts pages use a static PHP array as a temporary data source until a database is connected.</p>
</div>
@endsection
