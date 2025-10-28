@extends('student.layout.app')
@section('main')
<div class="container mb-5">
<h3 class="fw-semibold mb-3">Student Details</h3>
<div class="card p-4">
  <div class="row">
    <div class="col-md-3 text-center">
      <img style="height: 180px; width: 160px;" src="{{ asset('media/' . $singleStudent->photo) }}" alt="photo" class="rounded mb-3">
    </div>
    <div class="col-md-9">
      <p><strong>Name:</strong> {{$singleStudent -> name}}</p>
      <p><strong>Email:</strong> {{$singleStudent -> email}}</p>
      <p><strong>Phone:</strong> {{$singleStudent -> phone}}</p>
      <p><strong>Username:</strong> {{$singleStudent -> user_name}}</p>
      <p><strong>Skill Field:</strong> {{$singleStudent -> skill}}</p>
    </div>
  </div>
  <div class="text-end mt-3">
    <a href="{{route('student.index')}}" class="btn btn-secondary">Back</a>
  </div>
</div>
</div>
@endsection
