<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DoctorRequest;
use App\Http\Resources\DoctorResource;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    function index()
    {
        $doctors = Doctor::with('major')->paginate(5);
        return DoctorResource::collection($doctors);
    }

    function store(DoctorRequest $request)
    {
        $doctor = Doctor::create([...$request->all(), 'password' => Hash::make($request->password)]);
        foreach ($request->images as $image) {
            $doctor->addMedia($image)->toMediaCollection('doctor_images');
        }
        return response()->json($doctor, 201);
    }

    function deleteDoctorImage($id, Request $request)
    {
        $request->validate(['image_id' => 'required']);
        $doctor = Doctor::find($id);
        $count = $doctor->getMedia('doctor_images')->count();
        if ($count > 0) {
            $doctor->deleteMedia($request->image_id);
            return response()->json(['message' => 'Doctor image deleted successfully']);
        } else {
            return response()->json(['message' => "Doctor has no image to be removed"]);
        }
    }

    function addDoctorImage($id)
    {
        $doctor = Doctor::find($id);
        $doctor->addMultipleMediaFromRequest(['images'])->each(function ($fileAdder) {
            $fileAdder->toMediaCollection('doctor_images');
        });
        return response()->json(['message' => "Doctor images added Successfully"]);
    }

    function clearDoctorImages($id)
    {
        $doctor = Doctor::find($id);
        $count = $doctor->getMedia('doctor_images')->count();
        if ($count > 0) {
            $doctor->clearMediaCollection('doctor_images');
            return response()->json(['message' => "All doctor images cleared Successfully"]);
        } else {
            return response()->json(['message' => "Can't clear as the folder of uploaded images is already empty."]);
        }
    }

    function show($id)
    {
        try {
            $doctor = Doctor::withTrashed()->findOrFail($id);
            return new DoctorResource($doctor);
        } catch (\Exception $e) {
            return response()->json(['id' => 'Doctor Not Found'], 422);
        }
    }

    function update(DoctorRequest $request, $id)
    {
        $doctor = Doctor::find($id);
        $doctor->update($request->all());
        return new DoctorResource($doctor);
    }

    function delete($id)
    {
        Doctor::find($id)->delete();
        return response()->json(['message' => 'Doctor has been deleted']);
    }

    function forceDelete($id)
    {
        Doctor::withTrashed()->find($id)->forceDelete();
        return response()->json(['message' => 'Doctor has been deleted']);
    }

    function restore($id)
    {
        $doctor = Doctor::withTrashed()->find($id)->restore();
        return response()->json($doctor);
    }
}
