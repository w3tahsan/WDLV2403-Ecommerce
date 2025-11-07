@extends('layouts.admin')
@section('content')
@can('coupon_access')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3>Coupon List</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>Coupon</th>
                        <th>Amount</th>
                        <th>Validity</th>
                        <th>Action</th>
                    </tr>
                    @foreach ($coupons as $coupon)                        
                    <tr>
                        <td>{{ $coupon->coupon }}</td>
                        <td>{{ $coupon->amount }}</td>
                        <td>{{ $coupon->validity }}</td>
                        <td>
                            <a href="" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Add New Coupon</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('add.coupon') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="" class="form-label">Coupon</label>
                        <input type="text" class="form-control" name="coupon">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Amount (%)</label>
                        <input type="text" class="form-control" name="amount">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Validity</label>
                        <input type="date" class="form-control" name="validity">
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Add Coupon</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endcan
@endsection