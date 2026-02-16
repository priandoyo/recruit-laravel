<!DOCTYPE html>
<html>
<head>
    <title>Recruitment Result</title>
</head>
<body>
    <h1>Recruitment Announcement</h1>

    <form method="POST" action="/check">
        @csrf
        <input type="text" name="name" placeholder="Enter your name">
        <button type="submit">Check Status</button>
    </form>

    @isset($applicant)
        @if($applicant)
            <h3>Name: {{ $applicant->name }}</h3>
            <p>University: {{ $applicant->university }}</p>
            <p>Status: {{ $applicant->status }}</p>
        @else
            <p>Name not found.</p>
        @endif
    @endisset

</body>
</html>
