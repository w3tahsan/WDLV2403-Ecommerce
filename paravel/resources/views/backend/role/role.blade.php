@extends('layouts.admin')
@section('content')
@can('role_access')
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3>Roles List</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>SL</th>
                            <th>Role</th>
                            <th>Permission</th>
                            <th>Action</th>
                        </tr>
                        @foreach ($roles as $sl=>$role)
                        <tr>
                            <td>{{ $sl+1 }}</td>
                            <td>{{ $role->name }}</td>
                            <td class="text-wrap">
                                @foreach ($role->getPermissionNames() as $permission)
                                    <span class="my-2 badge badge-primary">{{ $permission }}</span>
                                @endforeach
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
            <div class="mt-3 card">
                <div class="card-header">
                    <h3>User List</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>SL</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                        @foreach ($users as $sl=>$user)
                        <tr>
                            <td>{{ $sl+1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td class="text-wrap">
                                @forelse ($user->getRoleNames() as $role)
                                    <span class="my-2 badge badge-primary">{{ $role }}</span>
                                @empty
                                    <span class="my-2 badge badge-light">Not Assigned</span>
                                @endforelse
                            </td>
                            <td><a href="{{ route('remove.role', $user->id) }}" class="btn btn-danger">Remove Role</a></td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3>Add Permission</h3>
                </div>
                <div class="card-body">
                    @if (session('permission'))
                        <div class="alert alert-success">{{ session('permission') }}</div>
                    @endif
                    <form action="{{ route('create.permission') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Permission Name</label>
                            <input type="text" name="permission_name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Add Permission</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="my-3 card">
                <div class="card-header">
                    <h3>Add Role</h3>
                </div>
                <div class="card-body">
                    @if (session('role'))
                        <div class="alert alert-success">{{ session('role') }}</div>
                    @endif
                    <form action="{{ route('create.role') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Role Name</label>
                            <input type="text" name="role_name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <h5>Select Permissions</h5>
                            @foreach ($permissions as $permission)
                            <div class="form-check form-check-inline">
                                <input name="permission[]" class="form-check-input" type="checkbox" id="permission{{ $permission->id }}" value="{{ $permission->name }}">
                                <label class="ml-0 form-check-label" for="permission{{ $permission->id }}">{{ $permission->name }}</label>
                            </div>
                            @endforeach
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Add Role</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="my-3 card">
                <div class="card-header">
                    <h3>Assign Role</h3>
                </div>
                <div class="card-body">
                    @if (session('role'))
                        <div class="alert alert-success">{{ session('role') }}</div>
                    @endif
                    <form action="{{ route('assign.role') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <select name="role" id="">
                                <option value="">Select Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name  }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <select name="user_id" id="">
                                <option value="">Select User</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name  }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Add Role</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endcan
@endsection
