@extends('layouts.admin')
@section('content')
@can('order_access')
<div class="row">
    <div class="pb-5 col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h3>Order List</h3>
                </div>
                <div>
                    <form action="{{ route('orders') }}" method="GET" class="d-flex align-items-center">
                        <div>
                            <label for="">From</label>
                            <input type="date" class="form-control" name="startDate">
                        </div>
                        <div class="px-3">
                            <label for="">To</label>
                            <input type="date" class="form-control" name="endDate">
                        </div>
                        <div>
                            <br>
                            <button class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>SL</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Created At</th>
                        <th>Status</th>
                        <th>Action</th>
                        <th>Invoice</th>
                    </tr>
                    @forelse ($orders as $index=>$order)                        
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $order->order_id }}</td>
                        <td>{{ $order->customer_id }}</td>
                        <td>{{ $order->total }}</td>
                        <td>{{ $order->created_at->diffForHumans() }}</td>
                        <td>
                            @if ($order->status == 0)
                                <span class="badge badge-secondary">Placed</span>
                            @elseif ($order->status == 1)
                                <span class="badge badge-primary">Processing</span>
                            @elseif ($order->status == 2)
                                <span class="badge badge-info">Shipped</span>
                            @elseif ($order->status == 3)
                                <span class="badge badge-success">Delivered</span>
                            @elseif ($order->status == 4)
                                <span class="badge badge-danger">Cancel</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('change.status', $order->id) }}" method="POST">
                                @csrf
                            <div class="dropdown">
                            <button class="bg-transparent border-0 dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                Change Status
                            </button>
                            <div class="dropdown-menu">
                                <button type="submit" name="status" value="1" class="dropdown-item">Processing</button>
                                <button type="submit" name="status" value="2" class="dropdown-item">Shipped</button>
                                <button type="submit" name="status" value="3" class="dropdown-item">Delivered</button>
                                <button type="submit" name="status" value="4" class="dropdown-item">Cancel</button>
                            </div>
                            </div>
                            </form>
                        </td>
                        <td>
                            <a target="_blank" href="{{ route('invoice.print', $order->id) }}" class="btn btn-info">Print</a>
                            <a target="_blank" href="{{ route('invoice.download', $order->id) }}" class="btn btn-success">Download</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No Orders Found</td>
                    </tr>
                    @endforelse
                </table>
                <div class="my-3">
                    <button type="submit" class="btn btn-danger d-none del_btn">Delete Checked</button>
                </div>
            </div>
        </div>
        </form>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Monthly Orders</h3>
            </div>
            <div class="card-body">
                <div>
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Daily Orders</h3>
            </div>
            <div class="card-body">
                <div>
                    <canvas id="myChart2"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3>Monthly Sales</h3>
            </div>
            <div class="card-body">
                <div>
                    <canvas id="myChart3"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endcan
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    
  const ctx = document.getElementById('myChart');

  const orderData = @json($orderData)

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      datasets: [{
        label: '# of Orders',
        data: orderData,
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>

<script>
    const days = @json($days);
    const dayWiseData = @json($dayWiseData);
    const ctx2 = document.getElementById('myChart2');

  new Chart(ctx2, {
    type: 'doughnut',
    data: {
      labels: days,
      datasets: [{
        label: '# of Orders',
        data: dayWiseData,
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>

<script>
const salesData = @json($salesData);
const ctx3 = document.getElementById('myChart3');
  new Chart(ctx3, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      datasets: [{
        label: '# of Amount',
        data: salesData,
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>
</script>

 
@endsection