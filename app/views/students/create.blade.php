@extends('layouts.master')

@section('content')

<form method="post" action="index.php?page=store">
    <p><input type="text" name="name" placeholder="Name" required></p>
    <p><input type="email" name="email" placeholder="Email" required></p>
    <p><input type="text" name="course" placeholder="Course" required></p>
    <button type="submit">Save</button>
</form>

@endsection
