<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <title>Character Manager</title>
</head>

<body>
    <nav>
        <a href="/">Main Page</a> |
        <a href="{{route('characters.fulllist')}}">All Characters</a>|
        <a href="{{route('characters.showCreate')}}">Create new</a>|
        <a href="{{route('states.formView')}}">Add State</a>|
        <a href="{{route('skills.formView')}}">Add Skill</a>
    </nav>

    <hr>

    <div>
        @yield('content')
    </div>
</body>

</html>