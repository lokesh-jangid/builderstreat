@extends('layouts.seller')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="seller-stat-card">
            <div>
                <div class="fw-bold mb-1">Total Products</div>
                <div class="display-6">{{ $totalProducts }}</div>
            </div>
            <div class="seller-stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="fa-solid fa-box"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="seller-stat-card">
            <div>
                <div class="fw-bold mb-1">Total Inquiries</div>
                <div class="display-6">{{ $totalInquiries }}</div>
            </div>
            <div class="seller-stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="fa-solid fa-question-circle"></i>
            </div>
        </div>
    </div>
</div>
@endsection 