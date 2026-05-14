@extends('adminlte::page')
@section('content')
    <a href="{{ route('major.create') }}" class="btn btn-primary mt-2 mb-2">Create</a>
    <table class="table">
        <thead>
            <th>ID</th>
            <th>Title</th>
            <th>Created_At</th>
            <th>Delete</th>
            <th>Update</th>
            <th>Show</th>
        </thead>
        <tbody>
            @foreach ($majors as $major)
                <tr>
                    <td>{{ $major->id }}</td>
                    <td>{{ $major->title }}</td>
                    <td>{{ $major->created_at }}</td>
                    <td>
                        <form action="{{ route('majors.delete', $major->id) }}" method="post">
                            @method('DELETE')
                            @csrf
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                    <td><a href="{{ route('major.edit', $major->id) }}" class="btn btn-success">Update</a></td>
                    <td><a href="{{ route('major.show', $major->id) }}" class="btn btn-warning">Show</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $majors->links() }}
@endsection
