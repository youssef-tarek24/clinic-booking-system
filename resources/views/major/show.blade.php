@extends('adminlte::page')

@section('content')
    <table class="table">
        <thead>
            <th>ID</th>
            <th>Title</th>
            <th>Created_At</th>
        </thead>
        <tbody>
            <tr>
                <td>{{ $major->id }}</td>
                <td>{{ $major->title }}</td>
                <td>{{ $major->created_at }}</td>
            </tr>
        </tbody>
    </table>

    <table class="table">
        <thead>
            <th>ID</th>
            <th>Name</th>
            <th>City</th>
            <th>Email</th>
            <th>Image</th>
            <th>Major_Title</th>
            <th>Created_At</th>
        </thead>
        <tbody>
            @foreach ($major->doctors as $doctor)
                <tr>
                    <td>{{ $doctor->id }}</td>
                    <td>{{ $doctor->name }}</td>
                    <td>{{ $doctor->city }}</td>
                    <td>{{ $doctor->email }}</td>
                    <td><img src="{{ $doctor->image }}" width="40"></td>
                    <td>{{ $doctor->major->title }}</td>
                    <td>{{ $doctor->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
