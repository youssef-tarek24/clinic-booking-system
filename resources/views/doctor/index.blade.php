@extends('adminlte::page')

@section('content')
    <a href="{{ route('doctor.create') }}" class="btn btn-primary mt-2 mb-2">Create</a>
    <table class="table">
        <thead>
            <th>ID</th>
            <th>Name</th>
            <th>City</th>
            <th>Email</th>
            <th>Image</th>
            <th>Major_Title</th>
            <th>Created_At</th>
            <th>Delete</th>
            <th>Update</th>
            <th>Show</th>
        </thead>
        <tbody>
            @foreach ($doctors as $doctor)
                <tr>
                    <td>{{ $doctor->id }}</td>
                    <td>{{ $doctor->name }}</td>
                    <td>{{ $doctor->city }}</td>
                    <td>{{ $doctor->email }}</td>
                    <td><img src="{{ $doctor->image }}" width="40"></td>
                    <td>{{ $doctor->major?->title }}</td>
                    <td>{{ $doctor->created_at }}</td>
                    <td>
                        <form action="{{ route('doctor.destroy', $doctor->id) }}" method="post">
                            @method('DELETE')
                            @csrf
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                    <td><a href="{{ route('doctor.edit', $doctor->id) }}" class="btn btn-success">Update</a></td>
                    <td><a href="{{ route('doctor.show', $doctor->id) }}" class="btn btn-warning">Show</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $doctors->links() }}
@endsection
