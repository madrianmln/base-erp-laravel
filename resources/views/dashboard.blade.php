@extends('layouts.app')

@push('styles')
<style>
/* Dashboard Card Styling */
.dashboard-card {
  border: none;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
}

.dashboard-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.dashboard-card .card-icon {
  width: 60px;
  height: 60px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  color: #fff;
  flex-shrink: 0;
}

.dashboard-card.card-sales .card-icon {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.dashboard-card.card-customers .card-icon {
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.dashboard-card.card-orders .card-icon {
  background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.dashboard-card.card-revenue .card-icon {
  background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

.dashboard-card .card-title {
  font-size: 0.875rem;
  font-weight: 500;
  color: #6c757d;
  margin-bottom: 0.5rem;
}

.dashboard-card .card-value {
  font-size: 2rem;
  font-weight: 700;
  color: #212529;
  margin-bottom: 0.25rem;
}

.dashboard-card .card-change {
  font-size: 0.75rem;
  font-weight: 500;
}

/* Chart Container */
.chart-container {
  position: relative;
  height: 300px;
  width: 100%;
}
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <ol class="breadcrumb fs-sm mb-1">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
      <li class="breadcrumb-item active" aria-current="page">Overview</li>
    </ol>
    <h4 class="main-title mb-0">Welcome back, {{ Auth::user()->name }}!</h4>
  </div>
  <div class="d-flex gap-2">
    <x-button variant="outline-secondary" icon="ri-download-line">Export</x-button>
    <x-button variant="primary" icon="ri-add-line">Add New</x-button>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <x-card class="dashboard-card card-sales" :showHeader="false">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <h6 class="card-title">Total Sales</h6>
          <h3 class="card-value">$24,780</h3>
          <span class="card-change text-success">+12.5%</span>
        </div>
        <div class="card-icon">
          <i class="ri-shopping-bag-3-fill"></i>
        </div>
      </div>
    </x-card>
  </div>
  
  <div class="col-6 col-lg-3">
    <x-card class="dashboard-card card-customers" :showHeader="false">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <h6 class="card-title">New Customers</h6>
          <h3 class="card-value">1,847</h3>
          <span class="card-change text-success">+8.2%</span>
        </div>
        <div class="card-icon">
          <i class="ri-user-add-fill"></i>
        </div>
      </div>
    </x-card>
  </div>
  
  <div class="col-6 col-lg-3">
    <x-card class="dashboard-card card-orders" :showHeader="false">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <h6 class="card-title">Total Orders</h6>
          <h3 class="card-value">3,284</h3>
          <span class="card-change text-danger">-2.4%</span>
        </div>
        <div class="card-icon">
          <i class="ri-shopping-cart-2-fill"></i>
        </div>
      </div>
    </x-card>
  </div>
  
  <div class="col-6 col-lg-3">
    <x-card class="dashboard-card card-revenue" :showHeader="false">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <h6 class="card-title">Revenue</h6>
          <h3 class="card-value">$18,650</h3>
          <span class="card-change text-success">+15.3%</span>
        </div>
        <div class="card-icon">
          <i class="ri-money-dollar-circle-fill"></i>
        </div>
      </div>
    </x-card>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <x-card title="Sales Overview" subtitle="Monthly sales performance">
      <div class="chart-container">
        <canvas id="salesChart"></canvas>
      </div>
    </x-card>
  </div>
  
  <div class="col-lg-4">
    <x-card title="Recent Activities">
      <div class="list-group list-group-flush">
        <div class="list-group-item d-flex align-items-center">
          <div class="avatar avatar-sm me-3">
            <img src="{{ asset('build/assets/img/img6.jpg') }}" alt="">
          </div>
          <div class="flex-grow-1">
            <p class="mb-1"><strong>John Doe</strong> placed a new order</p>
            <small class="text-secondary">2 minutes ago</small>
          </div>
          <x-badge variant="success">New</x-badge>
        </div>
        
        <div class="list-group-item d-flex align-items-center">
          <div class="avatar avatar-sm me-3">
            <img src="{{ asset('build/assets/img/img7.jpg') }}" alt="">
          </div>
          <div class="flex-grow-1">
            <p class="mb-1"><strong>Jane Smith</strong> updated profile</p>
            <small class="text-secondary">5 minutes ago</small>
          </div>
          <x-badge variant="info">Update</x-badge>
        </div>
        
        <div class="list-group-item d-flex align-items-center">
          <div class="avatar avatar-sm me-3">
            <img src="{{ asset('build/assets/img/img8.jpg') }}" alt="">
          </div>
          <div class="flex-grow-1">
            <p class="mb-1"><strong>Bob Johnson</strong> completed payment</p>
            <small class="text-secondary">10 minutes ago</small>
          </div>
          <x-badge variant="success">Paid</x-badge>
        </div>
      </div>
    </x-card>
  </div>
</div>

@push('scripts')
<script>
// Initialize sales chart using Chart.js
document.addEventListener('DOMContentLoaded', function() {
  const ctx = document.getElementById('salesChart').getContext('2d');
  
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
      datasets: [{
        label: 'Sales',
        data: [12000, 19000, 15000, 25000, 22000, 30000, 28000, 35000],
        borderColor: '#506fd9',
        backgroundColor: 'rgba(80, 111, 217, 0.1)',
        borderWidth: 3,
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#506fd9',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 6,
        pointHoverRadius: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: '#e2e5ec',
            drawBorder: false
          },
          ticks: {
            color: '#6e7985',
            font: {
              size: 12
            }
          }
        },
        x: {
          grid: {
            display: false
          },
          ticks: {
            color: '#6e7985',
            font: {
              size: 12
            }
          }
        }
      },
      interaction: {
        intersect: false,
        mode: 'index'
      }
    }
  });
  
  console.log('Dashboard loaded successfully!');
});
</script>
@endpush
@endsection