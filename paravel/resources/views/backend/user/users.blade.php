@extends('layouts.admin')

@section('content')
@can('users')
    

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex">
                    <h3>Users List</h3>
                    <span class="ml-auto">total user: ({{ $total }})</span>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <table class="table table-striped">
                        <tr>
                            <th>SL</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                        @foreach ($users as $index=>$user)
                        <tr>
                            <td>{{ $index+1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            @can('user_delete')
                            <td>
                                <a href="{{ route('user.delete', $user->id) }}" class="btn btn-danger">Delete</a>
                            </td>
                            @endcan
                        </tr>
                        @endforeach
                        
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endcan
@endsection
