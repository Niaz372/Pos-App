@extends('backend.layouts.app')

@section('content')
<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>User List</h4>
            <h6>Manage your Users</h6>
        </div>
        <div class="page-btn">
            <a href="{{ route('users.create') }}" class="btn btn-added">
    <img src="{{ asset('backend/assets/img/icons/plus.svg') }}" alt="img">Add User
</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <a class="me-3" href="#"><img src="{{ asset('backend/assets/img/icons/edit.svg') }}" alt="img"></a>
                                <a href="#"><img src="{{ asset('backend/assets/img/icons/delete.svg') }}" alt="img"></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection