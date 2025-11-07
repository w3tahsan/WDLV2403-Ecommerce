@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Edit Profile</h3>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form action="{{ route('user.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" value="{{ Auth::user()->name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ Auth::user()->email }}">
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Change Password</h3>
            </div>
            <div class="card-body">
                @if (session('pass'))
                    <div class="alert alert-success">{{ session('pass') }}</div>
                @endif
                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password">
                        @error('current_password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        @if (session('current'))
                            <span class="text-danger">{{ session('current') }}</span>
                        @endif
                    </div>
                    <div class="mb-3 position-relative" >
                        <label class="form-label">New Password</label>
                        <input id="abc"  type="password" class="form-control" name="password">
                        @error('password')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        @if (session('same'))
                            <span class="text-danger">{{ session('same') }}</span>
                        @endif
                        <i id="show" class="fa-regular fa-eye-slash" style="position:absolute; top: 40px; right:5px"></i>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" name="password_confirmation">
                        @error('password_confirmation')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Change Photo</h3>
            </div>
            <div class="card-body">
                @if (session('photo'))
                    <div class="alert alert-success">{{ session('photo') }}</div>
                @endif
                <form action="{{ route('photo.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Upload Photo</label>
                        <input type="file" class="form-control" name="photo" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])">
                        @error('photo')
                            <strong class="text-danger">{{ $message }}</strong>
                        @enderror
                        <br>
                        <img src="{{ asset('uploads/users') }}/{{ Auth::user()->photo }}" id="blah" width="150" alt="">
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">Update Photo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    let show = document.querySelector('#show');
    let password = document.querySelector('#abc');
    show.onclick = function(){
        if(password.type == 'password'){
            password.type = 'text'
            show.setAttribute("class", "fa-regular fa-eye");
        }
        else{
            password.type = 'password'
            show.setAttribute("class", "fa-regular fa-eye-slash");
        }
    }
</script>
@endsection