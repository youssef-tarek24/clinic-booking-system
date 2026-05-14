@extends('adminlte::page')
@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('doctor.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" class="form-control w-50 m-2" name="name" value="{{ old('name') }}" placeholder="Name">
        <input type="text" class="form-control w-50 m-2" name="city" value="{{ old('city') }}" placeholder="City">
        <input type="email" class="form-control w-50 m-2" name="email" value="{{ old('email') }}" placeholder="Email">
        <input type="password" class="form-control w-50 m-2" name="password" placeholder="Password">
        <input type="file" class="form-control w-50 m-2" name="image" placeholder="Image">
        <select class="custom-select w-50" aria-label="Default select example" name="major_id">
            @foreach ($majors as $major)
                <option @if (old('major_id') == $major->id) selected @endif value="{{ $major->id }}">{{ $major->title }}
                </option>
            @endforeach
        </select>
        <input type="submit" class="m-2 btn btn-primary">
    </form>
@endsection
