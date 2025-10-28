@extends('student.layout.app')
@section('main')

<div class="container mb-5">
<h3 class="fw-semibold mb-3">Add Student</h3>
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


  <form action="{{route('student.store')}}" method="POST" enctype="multipart/form-data">

    @csrf 
  
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Full Name</label>
        <input name="name" type="text" class="form-control" placeholder="Enter full name">
        @error('name')
            <span style="color:red;">* {{$errors -> first()}}</span>
        @enderror
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" placeholder="Enter email">
         @error('email')
            <span style="color:red;">* {{$message}}</span>
        @enderror
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Phone</label>
        <input name="phone" type="text" class="form-control" placeholder="Enter phone number">
         @error('phone')
            <span style="color:red;">* {{$message}}</span>
        @enderror
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Username</label>
        <input name="user_name" type="text" class="form-control" placeholder="Enter username">
         @error('user_name')
            <span style="color:red;">* {{$message}}</span>
        @enderror
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Skill Field</label>
        <input name="skill" type="text" class="form-control" placeholder="Enter skill field">
         @error('skill')
            <span style="color:red;">* {{$message}}</span>
        @enderror
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Photo</label>
        <input class="form-control" type="file" name="photo">
      </div>
    </div>
    <div class="text-end">
      <button class="btn btn-primary">Save</button>
      <a href="{{'/student'}}" class="btn btn-secondary">Cancel</a>
    </div>
  </form>


</div>
</div>


@endsection