@extends('student.layout.app')
@section('main')

<div class="container mb-5">
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="fw-semibold">Students</h3>
  <a href="{{route('student.create')}}" class="btn btn-primary">+ Add Student</a>
</div>
  
<div class="card">
  <div class="card-body">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Photo</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Username</th>
          <th>Skill Field</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
         @foreach( $student as $item)
        <tr>
  
          <td>1</td>
          <td><img style="width:60px; height:70px; " src="{{ asset('media/' . $item->photo) }}" alt="photo"></td>
          <td>{{$item -> name }}</td>
          <td>{{$item -> email }}</td>
          <td>{{$item -> phone }}</td>
          <td>{{$item -> user_name }}</td>
          <td>{{$item -> skill }}</td>
          <td>
            <a href="{{route('student.show', $item -> id )}}" class="btn btn-sm btn-info text-white">View</a>
            <a href="{{route('student.edit', $item -> id)}}" class="btn btn-sm btn-warning text-white">Edit</a>
            <form style=" display: inline;" action="{{route('student.destroy', $item -> id)}}" method="POST">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-danger" >Delete</button>
            </form>
            
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
</div>
@endsection
