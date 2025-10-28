@extends('student.layout.app')
@section('main')

<div class="container mb-5">
<h3 class="fw-semibold mb-3">Edit Student</h3>
<div class="card p-4">
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>✅ </strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>⚠️ Error!</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
  <form action="{{route('student.update', $single_student -> id)}}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
      
      <div class="col-md-6 mb-3">
        <label class="form-label">Full Name</label>
        <input name="name" type="text" class="form-control" value="{{$single_student -> name}}">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" value="{{$single_student -> email}}">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Phone</label>
        <input name="phone" type="text" class="form-control" value="{{$single_student -> phone}}">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Username</label>
        <input name="user_name" type="text" class="form-control" value="{{$single_student -> user_name}}">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Skill Field</label>
        <input name="skill" type="text" class="form-control" value="{{$single_student -> skill}}">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Photo</label>

        <input name="photo" type="file" class="form-control">
        <div class="mt-2"><img style="height: 80px; width: 60px;" src="{{ asset('media/' . $single_student->photo) }}" alt="photo"></div>
      </div>
    </div>
    <div class="text-end">
      <button class="btn btn-primary">Update</button>
      <a href="{{route('student.index')}}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>

</div>
</div>


@endsection