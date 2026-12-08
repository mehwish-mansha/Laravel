@vite([resources/css/app.css])

@php
    $num = 43;
    $userData = "Work...";
    $userDataEmpty = "";
@endphp

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel First App</title>

</head>
<body>

<h1>Laravel: PHP Conditions</h1>

</body>
</html>

@if($num > 20)
    <p>Value is greater than {{$num}}</p>
@else
    <p>Value is less than {{$num}}</p>
@endif


@isset($userData)
    <p>Here's the user's data {{$userData}}</p>
@endisset


@empty($userDataEmpty)
    <p>User data isn't available</p>
@endempty

