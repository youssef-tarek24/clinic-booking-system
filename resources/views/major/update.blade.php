@extends('adminlte::page')
@section('content')
    <form action="{{ route('major.update', $major->id) }}" class="pt-2" method="POST">
        @method('put')
        @csrf
        <input type="text" class="form-control w-25" name="title">
        <button class="btn btn-primary mt-2">Save</button>
    </form>
@endsection
