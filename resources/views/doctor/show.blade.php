@extends('adminlte::page')

@section('content')
    <table class="table">
        <thead>
            <th>ID</th>
            <th>Name</th>
            <th>City</th>
            <th>Email</th>
            <th>Image</th>
            <th>Created_At</th>
        </thead>
        <tbody>
            <tr>
                <td>{{ $doctor->id }}</td>
                <td>{{ $doctor->name }}</td>
                <td>{{ $doctor->city }}</td>
                <td>{{ $doctor->email }}</td>
                <td><img src="{{ $doctor->image }}" width="40"></td>
                <td>{{ $doctor->created_at }}</td>
            </tr>
        </tbody>
    </table>
@endsection
