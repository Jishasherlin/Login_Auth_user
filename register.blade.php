@extends('layout.app')
@section('title', 'Registration')
@section( 'content')
<div class="container">
    <form action="{{ route('register.post') }}" method="POST" class="ms-auto me-auto mt-3" style="width: 500px">
            @csrf 
     <div class="mb-3">
    <input type="text" class="form-control" name="name" placeholder="Enter the name">
  </div>
  <div class="mb-3">
            <input type="email" class="form-control" name="email" placeholder="Enter the email id">
  </div>
  <div class="mb-3">
    <input type="password" class="form-control" name="password" placeholder="Enter the Password">
  </div>
  
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>

@endsection